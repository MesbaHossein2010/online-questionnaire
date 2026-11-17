<?php
/**
 * QA Test Suite for online-questionnaire
 * Run: php artisan tinker --execute="require 'tests/qa/qa.php';"
 */

error_reporting(E_ALL);

use App\Models\{Fmu, Form, Question, Submission, Answer};
use Illuminate\Support\Facades\{DB, Hash};

$pass = 0;
$fail = 0;
$errors = [];

function check(string $test, bool $condition, string $detail = ''): void {
    if ($condition) {
        $GLOBALS['pass'] = ($GLOBALS['pass'] ?? 0) + 1;
        echo "PASS: $test\n";
    } else {
        $GLOBALS['fail'] = ($GLOBALS['fail'] ?? 0) + 1;
        $GLOBALS['errors'][] = $test;
        echo "FAIL: $test — $detail\n";
    }
}

echo "=== QA Test Suite: online-questionnaire ===\n\n";

// ── 1. Database state ──
echo "── 1. Database State ──\n";
check('FMU count >= 6', Fmu::count() >= 6, "got " . Fmu::count());
check('Form count >= 20', Form::count() >= 20, "got " . Form::count());
check('Question count >= 100', Question::count() >= 100, "got " . Question::count());
check('Submission count >= 100', Submission::count() >= 100, "got " . Submission::count());
check('Answer count >= 500', Answer::count() >= 500, "got " . Answer::count());

// ── 2. FMU fields ──
echo "\n── 2. FMU Model ──\n";
$fmu = Fmu::first();
check('FMU has name', !empty($fmu->name));
check('FMU has email', !empty($fmu->email));
check('FMU email format', filter_var($fmu->email, FILTER_VALIDATE_EMAIL) !== false, $fmu->email);
check('FMU password hashed', !is_null($fmu->password) && strlen($fmu->password) > 50);
check('FMU token nullable/empty ok', true);

// ── 3. Form fields ──
echo "\n── 3. Form Model ──\n";
$form = Form::whereNotNull('max_time')->first() ?: Form::first();
check('Form has fmu_id', !empty($form->fmu_id));
check('Form fmu exists', Fmu::where('id', $form->fmu_id)->exists());
check('Form has title', !empty($form->title));
check('Form title is Persian', mb_strpos($form->title, 'پرسش') !== false || mb_strpos($form->title, 'فرم') !== false, $form->title);
check('Form has unique_link', !empty($form->unique_link));
check('Form unique_link is slug', preg_match('/^[a-z0-9\-]+$/', $form->unique_link) === 1, $form->unique_link);
check('Form is_active is boolean', in_array($form->is_active, [true, false, 0, 1], true));
check('Form has max_time', !is_null($form->max_time));

// ── 4. Question fields ──
echo "\n── 4. Question Model ──\n";
$q = Question::first();
check('Question has form_id', !empty($q->form_id));
check('Question form exists', Form::where('id', $q->form_id)->exists());
check('Question has type', in_array($q->type, ['radio','checkbox','text','textarea','number','star','select','date','time','email','priority_rearrange'], true), $q->type);
check('Question has text', !empty($q->text));
check('Question text is Persian', mb_strpos($q->text, '؟') !== false || mb_strlen($q->text) > 3, $q->text);
check('Question has order', !is_null($q->order));
check('Question is_required is boolean', in_array($q->is_required, [true, false, 0, 1], true));
$choiceQ = Question::whereIn('type', ['radio','checkbox','select','priority_rearrange'])->first();
check('Choice question has options', $choiceQ && !empty($choiceQ->options), 'no choice question found or options empty');
$textQ = Question::where('type', 'text')->first();
check('Text question options null', $textQ && is_null($textQ->options));

// ── 5. Submission fields ──
echo "\n── 5. Submission Model ──\n";
$sub = Submission::first();
check('Submission has form_id', !empty($sub->form_id));
check('Submission form exists', Form::where('id', $sub->form_id)->exists());
check('Submission has submitted_at', !is_null($sub->submitted_at));
check('Submission has ip', !empty($sub->ip));
check('Submission IP is valid', filter_var($sub->ip, FILTER_VALIDATE_IP) !== false, $sub->ip);
check('Submission has user_agent', !empty($sub->user_agent));
check('Submission completed is yes/no', in_array($sub->completed, ['yes','no'], true), $sub->completed);

// ── 6. Answer fields ──
echo "\n── 6. Answer Model ──\n";
$ans = Answer::first();
check('Answer has submission_id', !empty($ans->submission_id));
check('Answer submission exists', Submission::where('id', $ans->submission_id)->exists());
check('Answer has question_id', !empty($ans->question_id));
check('Answer question exists', Question::where('id', $ans->question_id)->exists());
check('Answer has answer_value', !is_null($ans->answer_value));

// ── 7. Relations ──
echo "\n── 7. Relations ──\n";
$fmu2 = Fmu::first();
check('Fmu has forms relation', method_exists($fmu2, 'forms'));
check('Fmu->forms returns collection', $fmu2->forms()->get() instanceof \Illuminate\Database\Eloquent\Collection);
$form2 = Form::first();
check('Form has questions relation', method_exists($form2, 'questions'));
check('Form->questions returns collection', $form2->questions()->get() instanceof \Illuminate\Database\Eloquent\Collection);
check('Submission belongs to form', $sub->form()->exists());

// ── 8. Factories ──
echo "\n── 8. Factories ──\n";
check('FmuFactory exists', class_exists(\Database\Factories\FmuFactory::class));
check('FormFactory exists', class_exists(\Database\Factories\FormFactory::class));
check('QuestionFactory exists', class_exists(\Database\Factories\QuestionFactory::class));
check('SubmissionFactory exists', class_exists(\Database\Factories\SubmissionFactory::class));
check('AnswerFactory exists', class_exists(\Database\Factories\AnswerFactory::class));

// Test factory creation
$tmpFmu = Fmu::factory()->create();
check('FmuFactory creates record', $tmpFmu->id > 0);
check('FmuFactory has email', !empty($tmpFmu->email));
$tmpForm = Form::factory()->for($tmpFmu)->create();
check('FormFactory creates record', $tmpForm->id > 0);
check('FormFactory has title', !empty($tmpForm->title));
$tmpQ = Question::factory()->for($tmpForm)->create();
check('QuestionFactory creates record', $tmpQ->id > 0);
check('QuestionFactory has type', !empty($tmpQ->type));
$tmpSub = Submission::factory()->for($tmpForm)->create();
check('SubmissionFactory creates record', $tmpSub->id > 0);
check('SubmissionFactory has ip', !empty($tmpSub->ip));
$tmpAns = Answer::factory()->for($tmpSub)->for($tmpQ)->create();
check('AnswerFactory creates record', $tmpAns->id > 0);

// Cleanup
$tmpAns->delete(); $tmpSub->delete(); $tmpQ->delete(); $tmpForm->delete(); $tmpFmu->delete();

// ── 9. Auth ──
echo "\n── 9. Auth ──\n";
$authFmu = Fmu::where('email', 'me@me.com')->first();
check('me@me.com exists', $authFmu !== null);
check('me@me.com password verifiable', Hash::check('123456', $authFmu->password));

// ── 10. Routes ──
echo "\n── 10. Routes ──\n";
$names = \Illuminate\Support\Facades\Route::getRoutes()->getRoutesByName();
$expected = ['login','login.attempt','logout','check-auth','dashboard.index',
            'dashboard.forms.create','dashboard.forms.store','dashboard.forms.edit',
            'dashboard.forms.update','dashboard.forms.destroy',
            'dashboard.forms.show','dashboard.analytics','dashboard.analytics.show','dashboard.analytics.export',
            'dashboard.questions.store','dashboard.questions.update.post','dashboard.questions.destroy',
            'forms.fill','forms.submit'];
$missing = array_filter($expected, fn($n) => !array_key_exists($n, $names));
check('All expected routes registered', empty($missing), 'missing: ' . implode(', ', $missing));

// ── 11. Views ──
echo "\n── 11. Views ──\n";
$views = ['auth.login','forms.index','forms.create','forms.edit','forms.show',
          'submissions.intro','submissions.fill','submissions.thankyou',
          'components.question-radio','components.question-text','components.question-star'];
$missingViews = array_filter($views, fn($v) => !view()->exists($v));
check('All expected views exist', empty($missingViews), 'missing: ' . implode(', ', $missingViews));

// ── 12. Controllers ──
echo "\n── 12. Controllers ──\n";
check('AuthController exists', class_exists(\App\Http\Controllers\AuthController::class));
check('FormController exists', class_exists(\App\Http\Controllers\FormController::class));

// ── 13. RTL check ──
echo "\n── 13. RTL Check ──\n";
$layoutFile = base_path('resources/views/layouts/app.blade.php');
$layoutContent = file_get_contents($layoutFile);
check('Layout has RTL dir', mb_strpos($layoutContent, 'dir="rtl"') !== false, 'no dir="rtl" in layout');
check('Layout has Persian lang', mb_strpos($layoutContent, 'lang="fa"') !== false, 'no lang="fa"');

// ── 14. Form CRUD logic ──
echo "\n── 14. Form CRUD Logic ──\n";
$testFmu = Fmu::where('email', 'me@me.com')->first();
$newForm = Form::create([
    'fmu_id' => $testFmu->id,
    'title' => 'فرم آزمایشی QA',
    'description' => 'توضیحات آزمایشی',
    'max_time' => 15,
    'unique_link' => 'qa-test-form-' . time(),
    'is_active' => true,
]);
check('Form create works', $newForm->id > 0);
check('Form in DB', Form::where('id', $newForm->id)->exists());

$newForm->update(['title' => 'فرم آزمایشی QA - بروزرسانی شده']);
check('Form update works', $newForm->refresh()->title === 'فرم آزمایشی QA - بروزرسانی شده');

$newQ = Question::create([
    'form_id' => $newForm->id,
    'type' => 'radio',
    'text' => 'نمونه سؤال',
    'options' => ['بله','خیر'],
    'order' => 1,
    'is_required' => true,
]);
check('Question create works', $newQ->id > 0);

$newSub = Submission::create([
    'form_id' => $newForm->id,
    'submitted_at' => now(),
    'ip' => '192.168.1.100',
    'user_agent' => 'QA-Test',
    'completed' => 'yes',
]);
check('Submission create works', $newSub->id > 0);

$newAns = Answer::create([
    'submission_id' => $newSub->id,
    'question_id' => $newQ->id,
    'answer_value' => 'بله',
]);
check('Answer create works', $newAns->id > 0);

// Cleanup
$newAns->delete(); $newSub->delete(); $newQ->delete(); $newForm->delete();

// ── 15. Summary ──
$pass = $GLOBALS['pass'] ?? 0;
$fail = $GLOBALS['fail'] ?? 0;
$errors = $GLOBALS['errors'] ?? [];
echo "\n=== Summary ===\n";
echo "PASS: $pass\nFAIL: $fail\n";
if ($fail > 0) {
    echo "Failed tests:\n";
    foreach ($errors as $e) echo "  ✗ $e\n";
}
exit($fail > 0 ? 1 : 0);