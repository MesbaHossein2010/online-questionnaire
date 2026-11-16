<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Fmu;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FormController extends Controller
{
    public function index()
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $forms = $fmu->forms()->withCount('submissions')->latest()->paginate(20);

        return view('forms.index', [
            'forms' => $forms,
            'userName' => $fmu->name,
        ]);
    }

    public function create()
    {
        return view('forms.create');
    }

    public function store(Request $request)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'max_time' => 'nullable|integer|min:1|max:480',
        ]);

        $form = $fmu->forms()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'max_time' => $validated['max_time'] ?? null,
            'unique_link' => 'form-' . $fmu->id . '-' . Str::lower(Str::slug($validated['title'])) . '-' . Str::random(16),
            'is_active' => true,
        ]);

        return redirect()->route('dashboard.forms.edit', ['id' => $form->id])
            ->with('success', 'فرم با موفقیت ایجاد شد');
    }

    public function show(string $id)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($id);

        $form->load('questions', 'submissions.answers.question');

        return view('forms.show', compact('form'));
    }

    public function edit(string $id)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($id);

        $form->load('questions');

        return view('forms.edit', compact('form'));
    }

    public function update(Request $request, string $id)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'max_time' => 'nullable|integer|min:1|max:480',
            'is_active' => 'nullable|boolean',
        ]);

        $form->update($validated);

        return redirect()->route('dashboard.forms.edit', ['id' => $id])
            ->with('success', 'فرم با موفقیت به‌روزرسانی شد');
    }

    public function destroy(string $id)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($id);

        $form->delete();

        return redirect()->route('dashboard.index')->with('success', 'فرم حذف شد');
    }

    /**
     * Public: show form by unique link (no auth required).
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
     * Dashboard: Toggle form active/inactive.
     */
    public function toggle(string $id)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($id);
        $form->update(['is_active' => !$form->is_active]);

        return back()->with('success', $form->is_active ? 'فرم فعال شد' : 'فرم غیرفعال شد');
    }

    /**
     * Dashboard: Export submissions as CSV for a specific form.
     */
    public function exportCsv(string $id)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($id);
        $questions = $form->questions()->get();
        $submissions = $form->submissions()->with('answers')->latest()->get();

        return response()->stream(function () use ($questions, $submissions) {
            $csv = fopen('php://output', 'w');
            // UTF-8 BOM for Excel
            fwrite($csv, "\xEF\xBB\xBF");

            // Header row
            $headers = ['id', 'form_id', 'submitted_at', 'ip', 'user_agent', 'referer', 'completed', 'progress', 'meta'];
            foreach ($questions as $q) {
                $headers[] = "Q{$q->id} — {$q->title}";
            }
            fputcsv($csv, $headers);

            // Data rows
            foreach ($submissions as $sub) {
                $row = [
                    $sub->id,
                    $sub->form_id,
                    $sub->submitted_at?->toDateTimeString(),
                    $sub->ip,
                    $sub->user_agent,
                    $sub->referer,
                    $sub->completed,
                    $sub->progress ?? 0,
                    $sub->meta ? json_encode($sub->meta, JSON_UNESCAPED_UNICODE) : '',
                ];

                foreach ($questions as $q) {
                    $ans = $sub->answers->firstWhere('question_id', $q->id);
                    $val = $ans ? $ans->answer_value : '';
                    $row[] = is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : ($val ?? '');
                }

                fputcsv($csv, $row);
            }

            fclose($csv);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $form->unique_link . '_submissions.csv"',
        ]);
    }
}