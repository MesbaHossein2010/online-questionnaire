<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Form;
use App\Models\Question;
use App\Models\Submission;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    /**
     * Public: Show form intro page.
     */
    public function publicShow(string $uniqueLink)
    {
        $form = Form::where('unique_link', $uniqueLink)
            ->where('is_active', true)
            ->firstOrFail();

        $form->load('questions');

        return view('submissions.intro', compact('form'));
    }

    /**
     * Public: Show fill form page.
     */
    public function publicFill(string $uniqueLink)
    {
        $form = Form::where('unique_link', $uniqueLink)
            ->where('is_active', true)
            ->firstOrFail();

        $form->load('questions');

        return view('submissions.fill', compact('form'));
    }

    /**
     * Public: Capture metadata when form is opened (AJAX).
     * Called on page load to track abandonment/progress.
     */
    public function captureMeta(Request $request, string $uniqueLink)
    {
        $form = Form::where('unique_link', $uniqueLink)
            ->where('is_active', true)
            ->firstOrFail();

        // UI (public-form.js) sends a flat JSON body: { referrer, ua, lang, screen_w, screen_h }.
        // Accept that flat shape and normalize it into a meta array. Also allow a nested
        // `meta` object for clients that wrap it, so both paths persist metadata.
        $meta = $request->input('meta');
        if (!is_array($meta)) {
            $meta = collect([
                'referrer' => $request->input('referrer'),
                'ua'       => $request->input('ua'),
                'lang'     => $request->input('lang'),
                'screen_w' => $request->input('screen_w'),
                'screen_h' => $request->input('screen_h'),
            ])->filter()->all();
        }

        // Create or update a submission record with metadata
        // We'll create a minimal submission record with meta only
        $submission = Submission::create([
            'form_id' => $form->id,
            'submitted_at' => now(),
            'ip' => $this->sanitizeIp($request->ip()),
            'user_agent' => $this->sanitizeUserAgent($request->userAgent()),
            'referer' => $this->sanitizeReferer($request->header('referer')),
            'meta' => $meta ?: null,
            'completed' => 'no',
            'progress' => 0,
        ]);

        return response()->json([
            'success' => true,
            'submission_id' => $submission->id,
        ]);
    }

    /**
     * Public: Handle form submission.
     * Rate limited via 'throttle:public-form' middleware on route.
     * CSRF protected via @csrf in fill.blade.php.
     */
    public function publicSubmit(Request $request, string $uniqueLink)
    {
        $form = Form::where('unique_link', $uniqueLink)
            ->where('is_active', true)
            ->firstOrFail();

        $questions = $form->questions()->get()->toArray();
        $totalQuestions = count($questions);

        // Build validation rules dynamically based on question types
        $rules = $this->buildValidationRules($questions);

        $validated = $request->validate($rules);

        DB::transaction(function () use ($form, $questions, $totalQuestions, $validated, $request) {
            $answeredCount = 0;
            $requiredAnswered = 0;
            $totalRequired = 0;

            foreach ($questions as $question) {
                if ($question['is_required']) {
                    $totalRequired++;
                }
            }

            $submission = Submission::create([
                'form_id' => $form->id,
                'submitted_at' => now(),
                'ip' => $this->sanitizeIp($request->ip()),
                'user_agent' => $this->sanitizeUserAgent($request->userAgent()),
                'referer' => $this->sanitizeReferer($request->header('referer')),
                'meta' => $request->input('_meta'),
            ]);

            $allAnswered = true;
            foreach ($questions as $question) {
                $fieldName = 'answers.' . $question['id'];

                if (!data_get($validated, $fieldName)) {
                    if ($question['is_required']) {
                        $allAnswered = false;
                    }
                    continue;
                }

                $value = data_get($validated, $fieldName);
                $answeredCount++;
                if ($question['is_required']) {
                    $requiredAnswered++;
                }

                $sanitizedValue = $this->sanitizeAnswer($value, $question['type']);

                Answer::create([
                    'submission_id' => $submission->id,
                    'question_id' => $question['id'],
                    'answer_value' => $sanitizedValue,
                ]);
            }

            // Calculate progress percentage
            $progress = $totalQuestions > 0
                ? (int) round(($answeredCount / $totalQuestions) * 100)
                : 0;

            $submission->update([
                'completed' => $allAnswered ? 'yes' : 'no',
                'progress' => $progress,
            ]);
        });

        return redirect()->route('forms.thankyou', ['unique_link' => $uniqueLink]);
    }

    /**
     * Public: Thank you page after submission.
     */
    public function thankyou(string $uniqueLink)
    {
        $form = Form::where('unique_link', $uniqueLink)->firstOrFail();
        return view('submissions.thankyou', compact('form'));
    }

    /**
     * Dashboard: List submissions for a form (authenticated).
     */
    public function index(string $formId)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($formId);

        $submissions = $form->submissions()
            ->withCount('answers')
            ->latest()
            ->paginate(20);

        return view('dashboard.submissions.index', compact('form', 'submissions'));
    }

    /**
     * Dashboard: View single submission with answers.
     */
    public function show(string $submissionId)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $submission = Submission::whereHas('form', function ($q) use ($fmu) {
            $q->where('fmu_id', $fmu->id);
        })->with('answers.question')->findOrFail($submissionId);

        return view('dashboard.submissions.show', compact('submission'));
    }

    /**
     * Dashboard: Delete submission.
     */
    public function destroy(string $submissionId)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $submission = Submission::whereHas('form', function ($q) use ($fmu) {
            $q->where('fmu_id', $fmu->id);
        })->findOrFail($submissionId);

        $submission->delete();

        return back()->with('success', 'پاسخ حذف شد');
    }

    /**
     * Build validation rules for all questions in the form.
     * Each question type gets appropriate validation.
     */
    private function buildValidationRules(array $questions): array
    {
        $rules = [];

        foreach ($questions as $q) {
            $field = 'answers.' . $q['id'];

            if ($q['is_required']) {
                $rules[$field] = 'required';
            } else {
                $rules[$field] = 'nullable';
            }

            // Type-specific validation
            switch ($q['type']) {
                case 'email':
                    $rules[$field] .= '|email|max:191';
                    break;
                case 'number':
                    $rules[$field] .= '|numeric';
                    break;
                case 'date':
                    $rules[$field] .= '|date';
                    break;
                case 'time':
                    $rules[$field] .= '|date_format:H:i';
                    break;
                case 'text':
                case 'textarea':
                    $rules[$field] .= '|string|max:5000';
                    break;
                case 'radio':
                case 'select':
                    $options = $q['options'] ?? [];
                    if ($options) {
                        $rules[$field] .= '|in:' . implode(',', array_map('strval', $options));
                    }
                    break;
                case 'checkbox':
                case 'priority_rearrange':
                    $rules[$field] .= '|array';
                    break;
                case 'star':
                    $rules[$field] .= '|integer|min:1|max:5';
                    break;
            }
        }

        return $rules;
    }

    /**
     * Sanitize IP address — trim to max 45 chars (IPv6 max).
     */
    private function sanitizeIp(?string $ip): ?string
    {
        if (!$ip) return null;
        return Str::limit($ip, 45, '');
    }

    /**
     * Sanitize User-Agent — trim to 500 chars.
     */
    private function sanitizeUserAgent(?string $ua): ?string
    {
        if (!$ua) return null;
        return Str::limit($ua, 500, '');
    }

    /**
     * Sanitize Referer — validate URL, trim to 2048.
     */
    private function sanitizeReferer(?string $referer): ?string
    {
        if (!$referer) return null;
        $referer = Str::limit($referer, 2048, '');
        return filter_var($referer, FILTER_VALIDATE_URL) ? $referer : null;
    }

    /**
     * Sanitize answer value based on question type.
     * Prevents XSS and ensures data integrity.
     */
    private function sanitizeAnswer(mixed $value, string $type): mixed
    {
        if ($value === null) return null;

        return match ($type) {
            'text', 'textarea', 'email' => is_string($value)
                ? Str::limit($this->escapeHtml($value), 5000, '')
                : '',

            'number', 'star' => is_numeric($value) ? (float)$value : null,

            'date', 'time' => is_string($value) ? $this->validateDateTime($value, $type) : null,

            'radio', 'select' => is_string($value) ? $this->escapeHtml($value) : null,

            'checkbox', 'priority_rearrange' => is_array($value)
                ? array_map(fn ($v) => is_string($v) ? $this->escapeHtml($v) : '', $value)
                : [],

            default => is_string($value) ? $this->escapeHtml($value) : null,
        };
    }

    /**
     * Escape HTML special characters to prevent XSS.
     */
    private function escapeHtml(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate date/time string format.
     */
    private function validateDateTime(string $value, string $type): ?string
    {
        $format = $type === 'date' ? 'Y-m-d' : 'H:i';
        $dt = DateTime::createFromFormat($format, $value);
        return ($dt && $dt->format($format) === $value) ? $value : null;
    }
}