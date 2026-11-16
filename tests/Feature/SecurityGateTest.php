<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Form;
use App\Models\Fmu;
use App\Models\Question;
use App\Models\Submission;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityGateTest extends TestCase
{
    private Fmu $fmuA;
    private Fmu $fmuB;
    private string $tokenA;
    private string $tokenB;
    private Form $formA;

    protected function setUp(): void
    {
        parent::setUp();

        // Create two FMU users (unique emails per test)
        $suffix = Str::random(6);
        $this->fmuA = Fmu::factory()->create([
            'email' => 'a-' . $suffix . '@test.com',
            'password' => Hash::make('password-a'),
        ]);
        $this->fmuB = Fmu::factory()->create([
            'email' => 'b-' . $suffix . '@test.com',
            'password' => Hash::make('password-b'),
        ]);

        // Set up auth tokens for both users
        $this->tokenA = 'tok-a-' . bin2hex(random_bytes(16));
        $this->fmuA->token_hash = Hash::make($this->tokenA);
        $this->fmuA->token_expires_at = now()->addDays(1);
        $this->fmuA->save();

        $this->tokenB = 'tok-b-' . bin2hex(random_bytes(16));
        $this->fmuB->token_hash = Hash::make($this->tokenB);
        $this->fmuB->token_expires_at = now()->addDays(1);
        $this->fmuB->save();

        // Create a form owned by FMU A
        $this->formA = $this->fmuA->forms()->create([
            'title' => 'FMU A Form',
            'unique_link' => 'form-' . $this->fmuA->id . '-fmua-test-' . Str::random(8),
            'is_active' => true,
        ]);
    }

    private function authedAs(string $token, string $url, string $method = 'GET'): \Illuminate\Testing\TestResponse
    {
        return $this->call($method, $url, [], ['auth_token' => $token]);
    }

    // ─── IDOR / Authorization ──────────────────────────────────────────

    public function test_fmu_b_cannot_access_fmu_a_form(): void
    {
        $resp = $this->authedAs($this->tokenB, '/forms/' . $this->formA->id);
        $resp->assertStatus(404);
    }

    public function test_fmu_b_cannot_view_fmu_a_analytics(): void
    {
        $resp = $this->authedAs($this->tokenB, '/analytics/' . $this->formA->id);
        $resp->assertStatus(404);
    }

    public function test_guest_cannot_access_any_form(): void
    {
        $resp = $this->get('/forms/' . $this->formA->id);
        // Should redirect to login
        $resp->assertRedirect('/login');
    }

    public function test_fmu_b_cannot_destroy_fmu_a_form(): void
    {
        $resp = $this->authedAs($this->tokenB, '/forms/' . $this->formA->id, 'DELETE');
        $resp->assertStatus(404);
        $this->assertDatabaseHas('forms', ['id' => $this->formA->id]);
    }

    public function test_fmu_a_can_access_own_form(): void
    {
        $resp = $this->authedAs($this->tokenA, '/forms/' . $this->formA->id);
        $resp->assertOk();
    }

    public function test_fmu_a_can_view_own_analytics(): void
    {
        $resp = $this->authedAs($this->tokenA, '/analytics/' . $this->formA->id);
        $resp->assertOk();
    }

    // ─── XSS in Analytics JSON ─────────────────────────────────────────

    public function test_xss_payload_in_text_answer_is_escaped_in_analytics(): void
    {
        // Create a text question on FMU A's form
        $question = $this->formA->questions()->create([
            'type' => 'text',
            'text' => 'Name',
            'order' => 1,
            'is_required' => false,
        ]);

        // Create a submission with an XSS payload in the answer
        $submission = $this->formA->submissions()->create([
            'submitted_at' => now(),
            'ip' => '127.0.0.1',
            'user_agent' => 'test',
            'completed' => 'yes',
        ]);
        $submission->answers()->create([
            'question_id' => $question->id,
            'answer_value' => '<img src=x onerror=alert(1)>',
        ]);

        // FMU A views their own analytics
        $resp = $this->authedAs($this->tokenA, '/analytics/' . $this->formA->id);
        $resp->assertOk();

        $body = $resp->getContent();
        // The raw XSS payload must NOT appear unescaped in the response
        $this->assertStringNotContainsString(
            '<img src=x onerror=alert(1)>',
            $body,
            'Raw XSS payload found unescaped in analytics page'
        );
    }

    // ─── Mass-Assignment ──────────────────────────────────────────────

    public function test_fmu_cannot_mass_assign_fmu_id_on_form_create(): void
    {
        // FMU B tries to create a form but spoofs fmu_id to FMU A
        $resp = $this->post('/forms', [
            '_token' => csrf_token(),
            'title' => 'Spoofed Form',
            'fmu_id' => $this->fmuA->id,
        ], ['auth_token' => $this->tokenB]);

        // The controller sets fmu_id explicitly from the auth user — spoofed value ignored
        // If form was created, it must be under FMU B, not FMU A
        $created = \App\Models\Form::where('title', 'Spoofed Form')->first();
        if ($created) {
            $this->assertSame($this->fmuB->id, $created->fmu_id);
        } else {
            // Form creation failed entirely — still no form owned by FMU A with this title
            $this->assertDatabaseMissing('forms', [
                'title' => 'Spoofed Form',
                'fmu_id' => $this->fmuA->id,
            ]);
        }
    }

    public function test_fmu_cannot_mass_assign_form_id_on_question_create(): void
    {
        // FMU B tries to create a question on FMU A's form
        $resp = $this->authedAs($this->tokenB, '/forms/' . $this->formA->id . '/questions', 'POST');
        // Should be 404 because FMU B can't access FMU A's form
        $resp->assertStatus(404);
        $this->assertDatabaseMissing('questions', [
            'text' => 'Spoofed Q',
            'form_id' => $this->formA->id,
        ]);
    }
}
