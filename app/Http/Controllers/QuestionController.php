<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    /**
     * Validate question type against allowed values from Question model.
     */
    private function questionTypeRule()
    {
        return Rule::in(Question::VALID_TYPES);
    }

    /**
     * Validate options array: max 50 items, each max 255 chars.
     */
    private function optionsRule()
    {
        return [
            'options' => 'nullable|array|max:50',
            'options.*' => 'string|max:255',
        ];
    }

    public function store(Request $request, int $formId)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $form = $fmu->forms()->findOrFail($formId);

        $validated = $request->validate($this->optionsRule() + [
            'type' => ['required', $this->questionTypeRule()],
            'text' => 'required|string|max:500',
            'is_required' => 'nullable|boolean',
        ]);

        $question = $form->questions()->create([
            'type' => $validated['type'],
            'text' => $validated['text'],
            'options' => $validated['options'] ?? null,
            'is_required' => (bool)($validated['is_required'] ?? false),
            'order' => ($form->questions()->max('order') ?? 0) + 1,
        ]);

        return response()->json(['success' => true]);
    }

    public function update(Request $request, int $questionId)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $question = Question::where('id', $questionId)
            ->whereIn('form_id', $fmu->forms()->select('id')->pluck('id')->toArray())
            ->firstOrFail();

        $validated = $request->validate($this->optionsRule() + [
            'type' => ['required', $this->questionTypeRule()],
            'text' => 'required|string|max:500',
            'is_required' => 'nullable|boolean',
        ]);

        $question->update([
            'type' => $validated['type'],
            'text' => $validated['text'],
            'options' => $validated['options'] ?? null,
            'is_required' => (bool)($validated['is_required'] ?? false),
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy(int $questionId)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $question = Question::where('id', $questionId)
            ->whereIn('form_id', $fmu->forms()->select('id')->pluck('id')->toArray())
            ->firstOrFail();

        $question->delete();

        return back()->with('success', 'سوال حذف شد');
    }

    public function duplicate(Request $request, int $questionId)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $question = Question::where('id', $questionId)
            ->whereIn('form_id', $fmu->forms()->select('id')->pluck('id')->toArray())
            ->firstOrFail();

        $question->duplicate(
            $request->integer('position', $question->order)
        );

        return back()->with('success', 'سوال کپی شد');
    }

    public function move(Request $request, int $questionId)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $question = Question::where('id', $questionId)
            ->whereIn('form_id', $fmu->forms()->select('id')->pluck('id')->toArray())
            ->firstOrFail();

        $question->moveTo($request->integer('position', $question->order));

        return back()->with('success', 'ترتیب سوال‌ها به‌روزرسانی شد');
    }

    /**
     * AJAX endpoint: get question data for a specific question.
     */
    public function getQuestionData(int $questionId)
    {
        $fmu = GetUserInfo();
        if (!$fmu) abort(403);

        $question = Question::where('id', $questionId)
            ->whereIn('form_id', $fmu->forms()->select('id')->pluck('id')->toArray())
            ->firstOrFail();

        return response()->json([
            'id' => $question->id,
            'type' => $question->type,
            'text' => $question->text,
            'options' => $question->options,
            'is_required' => $question->is_required,
        ]);
    }
}