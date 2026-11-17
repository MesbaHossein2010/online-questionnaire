<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Form;
use App\Models\Fmu;
use App\Models\Question;
use App\Models\Submission;
use App\Policies\AnalyticsPolicy;
use App\Policies\FormPolicy;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    /**
     * Dashboard: Analytics overview (all forms for this FMU).
     */
    public function index()
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        if (!app(AnalyticsPolicy::class)->viewAny($fmu)) {
            abort(403);
        }

        $forms = $fmu->forms()->withCount('submissions')->get();
        $formSubmissions = $forms->map(fn($f) => $f->submissions_count)->values();
        $formLabels = $forms->pluck('title')->values();
        $totalSubmissions = $fmu->forms()->withCount('submissions')->sum('submissions_count');
        $totalAnswers = Answer::whereIn(
            'submission_id',
            Submission::whereIn('form_id', $fmu->forms()->pluck('id'))->pluck('id')
        )->count();
        $activeForms = $fmu->forms()->where('is_active', true)->count();
        $inactiveForms = $fmu->forms()->where('is_active', false)->count();
        $completionRate = $totalSubmissions > 0 ? round(($totalAnswers / max($totalSubmissions, 1)) * 100, 1) : 0;
        // UI expects parallel { labels: [...], data: [...] } for Chart.js datasets.
        $chartByForm = collect([
            'labels' => $forms->pluck('title')->values()->all(),
            'data'   => $forms->map(fn($f) => (int)$f->submissions_count)->values()->all(),
        ]);
        // Real star distribution across all of this FMU's star answers (1..5).
        $starQuestionIds = Question::whereIn('form_id', $fmu->forms()->pluck('id'))
            ->where('type', 'star')
            ->pluck('id');
        $starDist = [0, 0, 0, 0, 0];
        if ($starQuestionIds->isNotEmpty()) {
            $starValues = Answer::whereIn('question_id', $starQuestionIds)
                ->whereIn('submission_id', Submission::whereIn('form_id', $fmu->forms()->pluck('id'))->pluck('id'))
                ->get()
                ->map(fn($a) => is_array($a->answer_value) ? ($a->answer_value[0] ?? null) : $a->answer_value)
                ->filter(fn($v) => is_numeric($v));
            foreach ($starValues as $v) {
                $i = (int)$v - 1;
                if ($i >= 0 && $i < 5) $starDist[$i]++;
            }
        }
        $starDistribution = collect([
            'labels' => ['1', '2', '3', '4', '5'],
            'data'   => $starDist,
        ]);

        return view('analytics.index', [
            'forms' => $forms,
            'formSubmissions' => $formSubmissions,
            'formLabels' => $formLabels,
            'totalSubmissions' => $totalSubmissions,
            'totalAnswers' => $totalAnswers,
            'activeForms' => $activeForms,
            'inactiveForms' => $inactiveForms,
            'fmu' => $fmu,
            'chartByForm' => $chartByForm,
            'starDistribution' => $starDistribution,
            'completionRate' => $completionRate,
        ]);
    }

    /**
     * Dashboard: Analytics for a specific form.
     * Scoped to FMU's own forms.
     */
    public function show(string $id)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($id);
        if (!app(FormPolicy::class)->view($fmu, $form)) {
            abort(403);
        }

        $form->load('questions');

        $submissions = $form->submissions()->with('answers.question')->get();
        $completedCount = $submissions->where('completed', 'yes')->count();
        $lastSubmission = $submissions->sortByDesc('submitted_at')->first();

        // Calculate overall stats
        $starQuestions = $form->questions()->where('type', 'star')->pluck('id');
        $starAnswers = Answer::whereIn('question_id', $starQuestions)
            ->whereIn('submission_id', $submissions->pluck('id'))
            ->get()
            ->map(fn($a) => is_array($a->answer_value) ? ($a->answer_value[0] ?? null) : $a->answer_value)
            ->filter(fn($v) => is_numeric($v));
        $avgRating = $starAnswers->count() ? round($starAnswers->avg(), 2) : '-';

        $stats = [
            'total' => $submissions->count(),
            'avg_rating' => $avgRating,
            'last_submitted' => $lastSubmission?->submitted_at?->format('Y-m-d H:i'),
        ];

        // Per-question stats for view
        $questionStats = [];
        foreach ($form->questions as $question) {
            $answers = $submissions->pluck('answers')
                ->flatten()
                ->filter(fn($a) => $a->question_id == $question->id)
                ->map(fn($a) => $a->answer_value);

            $totalAnswers = $answers->count();

            $qData = [
                'order' => $question->order,
                'text' => $question->text,
                'type' => $question->type,
                'total' => $totalAnswers,
                'distribution' => [0, 0, 0, 0, 0],
            ];

            if ($question->type === 'radio' || $question->type === 'select') {
                $counts = $answers->map(fn($v) => is_array($v) ? ($v[0] ?? null) : $v)->countBy();
                $qData['answers'] = $counts->toArray();
            } elseif ($question->type === 'checkbox') {
                $counts = $answers->flatMap(fn($v) => is_array($v) ? $v : [$v])->countBy();
                $qData['answers'] = $counts->toArray();
            } elseif ($question->type === 'star') {
                $numeric = $answers->filter(fn($v) => is_numeric($v));
                $qData['avg_rating'] = $numeric->count() ? round($numeric->avg(), 2) : '-';
                $dist = [0, 0, 0, 0, 0];
                foreach ($numeric as $v) {
                    $idx = (int)$v - 1;
                    if ($idx >= 0 && $idx < 5) $dist[$idx]++;
                }
                $qData['distribution'] = $dist;
            } elseif ($question->type === 'number') {
                $numeric = $answers->filter(fn($v) => is_numeric($v));
                $qData['avg'] = $numeric->count() ? round($numeric->avg(), 2) : '-';
                $qData['min'] = $numeric->count() ? $numeric->min() : '-';
                $qData['max'] = $numeric->count() ? $numeric->max() : '-';
            } elseif ($question->type === 'priority_rearrange') {
                $qData['answers'] = [];
            } else {
                // text, textarea, date, time, email
                $counts = $answers->map(fn($v) => is_array($v) ? ($v[0] ?? null) : $v)->countBy();
                $qData['answers'] = $counts->toArray();
            }

            $questionStats[] = $qData;
        }

        $timeDist = $submissions
            ->groupBy(fn($s) => $s->submitted_at->format('Y-m-d'))
            ->map(fn($group) => $group->count())
            ->sortKeys()
            ->values()
            ->all();

        $dayLabels = collect(range(29, 0))
            ->map(fn($d) => now()->subDays($d)->format('Y-m-d'))
            ->values()
            ->all();

        $questionStatsJson = collect($questionStats)->values()->all();

        return view('analytics.show', [
            'form' => $form,
            'stats' => $stats,
            'completedCount' => $completedCount,
            'questionStats' => $questionStats,
            'questionStatsJson' => $questionStatsJson,
            'timeDist' => $timeDist,
            'dayLabels' => $dayLabels,
            'fmu' => $fmu,
        ]);
    }

    /**
     * Dashboard: Export form submissions as CSV.
     * Scoped to FMU's own forms.
     */
    public function export(string $id, Request $request)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($id);
        if (!app(AnalyticsPolicy::class)->export($fmu, $form)) {
            abort(403);
        }

        $questions = $form->questions()->get();
        $submissions = $form->submissions()->with('answers')->get();

        $headers = ['ID', 'Submitted At', 'Completed'];
        foreach ($questions as $q) {
            $headers[] = $q->text;
        }

        $suffix = bin2hex(random_bytes(8));
        $dir = storage_path('app/private');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $filePath = $dir . '/form-' . $id . '-' . $suffix . '.csv';

        $csvFileSent = false;
        try {
            $csv = fopen($filePath, 'w');
            if ($csv === false) {
                throw new \RuntimeException("Could not open CSV file for writing: {$filePath}");
            }
            fputcsv($csv, $headers);

            foreach ($submissions as $sub) {
                $row = [
                    $sub->id,
                    $sub->submitted_at->toDateTimeString(),
                    $sub->completed,
                ];

                $answerMap = $sub->answers->keyBy('question_id');
                foreach ($questions as $q) {
                    $val = $answerMap->get($q->id)?->answer_value ?? '';
                    $row[] = is_array($val)
                        ? json_encode($val, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
                        : (string)$val;
                }
                fputcsv($csv, $row);
            }
            fclose($csv);

            $response = response()->download($filePath, 'form-' . $id . '-submissions.csv')->deleteFileAfterSend();
            $csvFileSent = true;
            return $response;
        } finally {
            // Guarantee cleanup on failure; on success deleteFileAfterSend() handles it
            if (!$csvFileSent && file_exists($filePath)) {
                @unlink($filePath);
            }
        }
    }
}