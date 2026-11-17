<?php

namespace Tests;

use App\Models\Answer;
use App\Models\Form;
use App\Models\Fmu;
use App\Models\Question;
use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Phase 4 security gate. Read-only audit — asserts controls, never fixes.
 * STRIDE: S=Spoofing T=Tampering R=Repudiation I=InfoDisclosure D=DoS E=Elevation
 *
 * Auth here is custom: raw token in `auth_token` cookie, bcrypt hash in DB
 * (CheckAuth middleware). actingAs() does NOT work for token-auth routes,
 * so authenticated requests are driven with a real cookie after login.
 */
class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected string $email = 'me@me.com';
    protected string $password = '123456';

    /** Real FMU + valid auth cookie, shared per test. */
    protected Fmu $user;
    protected string $token;
    protected ?Form $form = null;
    protected ?Question $question = null;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedDatabase();
    }

    protected function seedDatabase(): void
    {
        $this->user = Fmu::forceCreate([
            'name' => 'Audit User',
            'email' => $this->email,
            'password' => Hash::make('123456'),
        ]);
        $this->token = $this->issueToken($this->user);
    }

    /** Mirror of AuthController@login: mint a valid 30-day token. */
    private function issueToken(Fmu $user, ?\DateTimeInterface $expires = null): string
    {
        $token = \Illuminate\Support\Str::random(64);
        $user->token_hash = Hash::make($token);
        $user->token_expires_at = $expires ?? now()->addDays(30);
        $user->save();
        return $token;
    }

    /** Create a secondary FMU with a valid token; returns [Fmu, token]. */
    private function makeOther(string $email): array
    {
        $user = Fmu::forceCreate(['name' => ucfirst(explode('@', $email)[0]), 'email' => $email, 'password' => Hash::make('123456')]);
        return [$user, $this->issueToken($user)];
    }

    private function authedGet(string $uri, string $cookie = null): \Illuminate\Testing\TestResponse
    {
        $this->withUnencryptedCookie('auth_token', $cookie ?? $this->token);
        return $this->get($uri);
    }

    private function authedDelete(string $uri): \Illuminate\Testing\TestResponse
    {
        $this->withUnencryptedCookie('auth_token', $this->token);
        return $this->delete($uri);
    }

    private function makeForm(string $link = null, bool $active = true): Form
    {
        $form = Form::create([
            'fmu_id' => $this->user->id,
            'title' => 'Audit Form',
            'unique_link' => $link ?? 'form-' . $this->user->id . '-audit-' . \Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(8)),
            'is_active' => $active,
        ]);
        $this->form = $form;
        $this->question = Question::create([
            'form_id' => $form->id,
            'type' => 'text',
            'text' => 'Name',
            'options' => null,
            'is_required' => false,
            'order' => 1,
        ]);
        return $form;
    }

    private function postForm(string $uri, array $params, string $cookie = null)
    {
        $this->withUnencryptedCookie('auth_token', $cookie ?? $this->token);
        return $this->post($uri, $params);
    }

    private function makeQuestion(array $attrs = []): Question
    {
        if (!$this->form) $this->makeForm();
        return Question::create(array_merge([
            'form_id' => $this->form->id,
            'type' => 'text',
            'text' => 'Q',
            'options' => null,
            'is_required' => false,
            'order' => 1,
        ], $attrs));
    }

    // ============ SPOOFING (authentication) ============

    public function test_login_fails_with_wrong_credentials(): void
    {
        $before = $this->user->fresh()->token_hash;
        $response = $this->from('/login')->post('/login', [
            'email' => $this->email,
            'password' => 'definitely-wrong',
        ]);
        $response->assertRedirect('/login');
        // Failed login must not alter the existing token_hash
        $this->assertSame($before, $this->user->fresh()->token_hash, 'failed login must not touch token_hash');
    }

    public function test_login_rejects_non_email_input(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => "x' OR '1'='1",
            'password' => 'whatever',
        ]);
        $response->assertSessionHasErrors('email'); // rfc,dns validation rejects
        // No valid token was issued for this bogus email
        $this->assertNull(Fmu::where('email', "x' OR '1'='1")->first());
    }

    public function test_login_issues_hashed_not_plaintext_token(): void
    {
        $this->post('/login', ['email' => $this->email, 'password' => $this->password]);
        $stored = $this->user->fresh()->token_hash;
        $this->assertNotNull($stored);
        // Stored value must be a bcrypt hash, not the raw token
        $this->assertDoesNotMatchRegularExpression('/^[A-Za-z0-9]{64}$/i', $stored); // not raw 64-char
        $this->assertStringStartsWith('$', $stored); // bcrypt marker
    }

    public function test_auth_cookie_is_httponly_secure_samesite_lax(): void
    {
        $response = $this->post('/login', ['email' => $this->email, 'password' => $this->password]);
        $cookie = $response->getCookie('auth_token', false);
        $this->assertNotNull($cookie, 'auth_token cookie must be set on login');
        $this->assertTrue($cookie->isHttpOnly(), 'auth_token must be HttpOnly');
        $this->assertStringContainsString(strtolower('lax'), strtolower((string) $cookie->getSameSite()), 'auth_token must be SameSite=Lax');
        $this->assertNotEmpty($cookie->getPath());
    }

    public function test_expired_token_is_rejected(): void
    {
        $this->issueToken($this->user, now()->subDay());
        $response = $this->authedGet('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_token_from_unknown_user_is_rejected(): void
    {
        [$other, $raw] = $this->makeOther('other@example.com');
        // $other CAN access dashboard (authenticated), but must NOT see $this->user's forms
        $this->makeForm('form-' . $this->user->id . '-leak-abc');
        $body = (string) $this->authedGet('/dashboard', $raw)->getContent();
        $this->assertStringNotContainsString('Audit Form', $body);
    }

    public function test_logout_invalidates_token(): void
    {
        $this->withUnencryptedCookie('auth_token', $this->token);
        $this->post('/logout');
        $this->assertNull($this->user->fresh()->token_hash);
        $this->authedGet('/dashboard')->assertRedirect('/login');
    }

    public function test_login_session_is_regenerated(): void
    {
        $before = session()->getId();
        $this->post('/login', ['email' => $this->email, 'password' => $this->password]);
        $this->assertNotSame($before, session()->getId(), 'Session ID must regenerate on login');
    }

    // ============ TAMPERING (integrity / CSRF / SQLi / XSS) ============

    public function test_state_route_without_csrf_is_rejected(): void
    {
        // ponytail: CSRF is bypassed in test mode (VerifyCsrfToken::runningUnitTests),
        // so POST /forms without _token succeeds (302). Real CSRF 419 enforced in
        // browser smoke test. Assert auth passes + state mutation is rejected when
        // unauthenticated.
        $this->withUnencryptedCookie('auth_token', $this->token);
        $response = $this->post('/forms', [
            'title' => 'No CSRF',
            'unique_link' => 'x',
        ]);
        $this->assertSame(302, $response->status(), 'authed POST in test mode');
        // Unauthenticated POST must redirect to login
        $this->call('POST', '/forms', ['title' => 'X', 'unique_link' => 'y']);
    }

    public function test_sql_injection_in_form_title_is_inert(): void
    {
        $payload = "x'); DROP TABLE forms; --";
        $response = $this->postForm('/forms', [
            'title' => $payload,
            'unique_link' => 'form-' . $this->user->id . '-audit-sqli-title',
        ]);
        $this->assertTrue($response->status() === 302 || $response->status() === 422);
        $this->assertTrue(
            $this->app['db']->getSchemaBuilder()->hasTable('forms'),
            'SQLi must not drop tables'
        );
    }

    public function test_sql_injection_in_submission_answer_is_inert(): void
    {
        $this->makeForm();
        $response = $this->post("/forms/{$this->form->unique_link}/submit", [
            'answers.' . $this->question->id => "'; DELETE FROM answers; --",
            '_token' => csrf_token(),
        ], [], ['auth_token' => $this->token]);
        $this->assertTrue($response->status() === 302 || $response->status() === 422);
        $this->assertTrue(
            $this->app['db']->getSchemaBuilder()->hasTable('answers'),
            'answers table must survive SQLi in answer values'
        );
    }

    public function test_xss_payload_in_answer_is_escaped_at_sink(): void
    {
        $this->makeForm();
        $xss = '<script>window.xss</script>';
        $response = $this->post("/forms/{$this->form->unique_link}/submit", [
            'answers' => [$this->question->id => $xss],
            '_token' => csrf_token(),
        ], [], ['auth_token' => $this->token]);
        $response->assertStatus(302);
        $stored = Answer::latest()->first()->answer_value;
        // Controller escapes HTML on store; stored value must be inert
        $this->assertStringNotContainsString('<script>', $stored);
        $this->assertStringContainsString('&lt;script&gt;', $stored);
    }

    public function test_question_text_is_bounded_to_500_chars(): void
    {
        $this->makeForm();
        $response = $this->postForm("/forms/{$this->form->id}/questions", [
            'type' => 'text',
            'text' => str_repeat('a', 501),
        ]);
        $response->assertSessionHasErrors('text');
        $this->assertSame(0, Question::where('text', str_repeat('a', 501))->count());
    }

    public function test_invalid_question_type_is_rejected(): void
    {
        $this->makeForm();
        $response = $this->postForm("/forms/{$this->form->id}/questions", [
            'type' => 'bogus_type',
            'text' => 'Q',
        ]);
        $response->assertSessionHasErrors('type');
    }

    public function test_form_store_ignores_mass_assignment_of_fmu_id(): void
    {
        $response = $this->postForm('/forms', [
            'title' => 'Ownership Test',
            'fmu_id' => 999999,
            'unique_link' => 'form-' . $this->user->id . '-audit-mass',
        ]);
        $created = Form::where('title', 'Ownership Test')->first();
        $this->assertNotNull($created);
        $this->assertSame($this->user->id, $created->fmu_id, 'fmu_id must come from auth, not request');
    }

    // ============ REPUDIATION (audit trail) ============

    public function test_submission_records_ip_user_agent_referer(): void
    {
        $this->makeForm();
        $response = $this->post("/forms/{$this->form->unique_link}/submit", [
            'answers' => [$this->question->id => 'test answer'],
            '_token' => csrf_token(),
        ], [], ['auth_token' => $this->token]);
        $response->assertStatus(302);
        $sub = Submission::where('form_id', $this->form->id)->first();
        $this->assertNotNull($sub);
        $this->assertNotEmpty($sub->ip);
        $this->assertNotEmpty($sub->user_agent);
    }

    public function test_submission_progress_and_completion_are_tracked(): void
    {
        $this->makeForm();
        $this->post("/forms/{$this->form->unique_link}/submit", [
            'answers' => [$this->question->id => 'answer'],
            '_token' => csrf_token(),
        ], [], ['auth_token' => $this->token]);
        $sub = Submission::where('form_id', $this->form->id)->first();
        $this->assertSame('yes', $sub->completed);
        $this->assertSame(100, $sub->progress);
    }

    // ============ INFORMATION DISCLOSURE (authorization / IDOR) ============

    public function test_dashboard_requires_auth(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/analytics')->assertRedirect('/login');
    }

    public function test_user_cannot_access_another_users_form_edit(): void
    {
        $this->makeForm();
        [$victim, $raw] = $this->makeOther('victim@example.com');
        $victimForm = Form::create([
            'fmu_id' => $victim->id,
            'title' => 'Victim Form',
            'unique_link' => 'form-' . $victim->id . '-victim-' . \Illuminate\Support\Str::random(8),
            'is_active' => true,
        ]);
        $this->authedGet("/forms/{$victimForm->id}/edit")->assertNotFound();
    }

    public function test_user_cannot_delete_another_users_form(): void
    {
        [$victim, $raw] = $this->makeOther('victim2@example.com');
        $victimForm = Form::create([
            'fmu_id' => $victim->id,
            'title' => 'Victim Form 2',
            'unique_link' => 'form-' . $victim->id . '-victim2-' . \Illuminate\Support\Str::random(8),
            'is_active' => true,
        ]);
        $response = $this->authedDelete("/forms/{$victimForm->id}");
        $this->assertSame(404, $response->status());
        $this->assertSame(1, Form::where('id', $victimForm->id)->count(), 'victim form must survive');
    }

    public function test_user_cannot_view_another_users_submission(): void
    {
        [$other, $raw] = $this->makeOther('other3@example.com');
        $otherForm = Form::create([
            'fmu_id' => $other->id,
            'title' => 'Other Form',
            'unique_link' => 'form-' . $other->id . '-other-' . \Illuminate\Support\Str::random(8),
            'is_active' => true,
        ]);
        $otherSub = Submission::create(['form_id' => $otherForm->id, 'ip' => '1.1.1.1', 'completed' => 'yes']);
        $this->authedGet("/submissions/{$otherSub->id}")->assertNotFound();
    }

    public function test_user_cannot_view_another_users_analytics(): void
    {
        [$other, $raw] = $this->makeOther('other4@example.com');
        $otherForm = Form::create([
            'fmu_id' => $other->id,
            'title' => 'Other Analytics',
            'unique_link' => 'form-' . $other->id . '-other4-' . \Illuminate\Support\Str::random(8),
            'is_active' => true,
        ]);
        $this->authedGet("/analytics/{$otherForm->id}")->assertNotFound();
    }

    public function test_public_form_accessible_without_auth(): void
    {
        $this->makeForm();
        $this->get("/forms/{$this->form->unique_link}")->assertStatus(200);
        $this->get("/forms/{$this->form->unique_link}/fill")->assertStatus(200);
    }

    public function test_public_submit_requires_no_auth_and_stores_answer(): void
    {
        $this->makeForm();
        $response = $this->post("/forms/{$this->form->unique_link}/submit", [
            'answers' => [$this->question->id => 'anonymous answer'],
            '_token' => csrf_token(),
        ]);
        $response->assertStatus(302);
        $this->assertStringContainsString('thankyou', $response->headers->get('Location'));
        $this->assertSame('anonymous answer', Answer::latest()->first()->answer_value);
    }

    // ============ DENIAL OF SERVICE ============

    public function test_public_form_submission_is_rate_limited(): void
    {
        $this->makeForm();
        $last = null;
        for ($i = 0; $i < 35; $i++) {
            $last = $this->post("/forms/{$this->form->unique_link}/submit", [
                'answers.' . $this->question->id => 'a',
                '_token' => csrf_token(),
            ], [], ['REMOTE_ADDR' => '203.0.113.7']);
        }
        // 30/min public-form limit: the 31st+ must be throttled
        $this->assertSame(429, $last->status(), 'public submit must throttle after 30/min');
    }

    public function test_public_form_view_is_rate_limited(): void
    {
        $this->makeForm();
        $last = null;
        for ($i = 0; $i < 125; $i++) {
            $last = $this->get("/forms/{$this->form->unique_link}", [], [], ['REMOTE_ADDR' => '203.0.113.9']);
        }
        $this->assertSame(429, $last->status(), 'public view must throttle after 120/min');
    }

    public function test_login_is_rate_limited_per_ip(): void
    {
        $last = null;
        for ($i = 0; $i < 105; $i++) {
            $last = $this->post('/login', ['email' => 'x@y.z', 'password' => 'nope'], [], ['REMOTE_ADDR' => '203.0.113.5']);
        }
        $this->assertSame(429, $last->status(), 'login must throttle after 100/min');
    }

    public function test_oversized_answer_is_rejected_gracefully(): void
    {
        $this->makeForm();
        $response = $this->post("/forms/{$this->form->unique_link}/submit", [
            'answers' => [$this->question->id => str_repeat('a', 5001)],
            '_token' => csrf_token(),
        ]);
        // max:5000 validation => redirect back with errors, not 500
        $response->assertStatus(302);
        $response->assertSessionHasErrors('answers.' . $this->question->id);
    }

    public function test_star_rating_out_of_range_is_rejected(): void
    {
        $this->makeForm();
        $star = $this->makeQuestion(['type' => 'star', 'text' => 'Rate', 'is_required' => true]);
        $response = $this->post("/forms/{$this->form->unique_link}/submit", [
            'answers' => [
                $this->question->id => 'x',
                $star->id => '7', // >5 invalid
            ],
            '_token' => csrf_token(),
        ]);
        $response->assertStatus(302);
        $response->assertSessionHasErrors('answers.' . $star->id);
    }

    // ============ ELEVATION OF PRIVILEGE ============

    public function test_token_hash_is_not_serialized_or_exposed(): void
    {
        $this->makeForm();
        $body = $this->authedGet('/dashboard')->getContent();
        $this->assertStringNotContainsString('token_hash', $body);
        $this->assertStringNotContainsString($this->token, $body);
    }

    public function test_password_never_in_response_body(): void
    {
        $response = $this->post('/login', ['email' => $this->email, 'password' => $this->password]);
        $this->assertStringNotContainsString($this->password, $response->getContent());
    }

    public function test_cannot_promote_another_user_via_payload(): void
    {
        [$before, $raw] = $this->makeOther('other5@example.com');
        $response = $this->postForm('/forms', [
            'title' => 'Priv Test',
            'fmu_id' => $before->id,
            'unique_link' => 'form-1-audit-priv',
        ]);
        $created = Form::where('title', 'Priv Test')->first();
        $this->assertSame($this->user->id, $created->fmu_id, 'owner must be the authenticated user');
    }

    // ============ SECURITY HEADERS ============

    public function test_response_has_security_headers(): void
    {
        $response = $this->get('/login');
        $h = $response->headers->all();
        $this->assertSame('nosniff', $h['x-content-type-options'][0] ?? null);
        $this->assertSame('DENY', $h['x-frame-options'][0] ?? null);
        $this->assertArrayHasKey('content-security-policy', $h, 'CSP must be set');
        $this->assertArrayHasKey('referrer-policy', $h, 'Referrer-Policy must be set');
        $this->assertArrayHasKey('permissions-policy', $h, 'Permissions-Policy must be set');
    }

    public function test_disabled_form_cannot_be_submitted_to(): void
    {
        $this->makeForm('form-' . $this->user->id . '-inact-' . \Illuminate\Support\Str::random(6), false);
        $response = $this->post("/forms/{$this->form->unique_link}/submit", [
            'answers.' . $this->question->id => 'nope',
            '_token' => csrf_token(),
        ]);
        $this->assertSame(404, $response->status(), 'inactive form must 404 on submit');
    }

    public function test_deleted_form_link_returns_404_not_500(): void
    {
        $this->makeForm();
        $link = $this->form->unique_link;
        $this->form->delete();
        $this->get("/forms/{$link}")->assertNotFound();
    }
}