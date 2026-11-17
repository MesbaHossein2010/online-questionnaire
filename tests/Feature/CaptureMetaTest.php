<?php

namespace Tests\Feature;

use App\Models\Fmu;
use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class CaptureMetaTest extends TestCase
{
    use RefreshDatabase;
    private Fmu $fmu;
    private \App\Models\Form $form;

    protected function setUp(): void
    {
        parent::setUp();

        $suffix = Str::random(6);
        $this->fmu = Fmu::factory()->create([
            'email' => 'meta-' . $suffix . '@test.com',
            'password' => Hash::make('password'),
        ]);
        $this->form = $this->fmu->forms()->create([
            'title' => 'Meta Form',
            'unique_link' => 'form-' . $this->fmu->id . '-meta-' . Str::random(8),
            'is_active' => true,
        ]);
    }

    /**
     * UI (public-form.js) sends a flat JSON body. Before the fix, the
     * controller only read $validated['meta'] (nested), so metadata was
     * always null — "fields left empty by the back".
     */
    public function test_capture_meta_stores_flat_payload(): void
    {
        $resp = $this->postJson(route('forms.capture-meta', ['unique_link' => $this->form->unique_link]), [
            'referrer' => 'https://example.com',
            'ua'       => 'Mozilla/5.0 TestAgent',
            'lang'     => 'fa',
            'screen_w' => 1920,
            'screen_h' => 1080,
        ]);
        $resp->assertOk();

        $submission = $this->form->submissions()->latest('id')->first();
        $this->assertNotNull($submission, 'capture-meta must create a submission record');
        $this->assertNotNull($submission->meta, 'meta must be persisted, not null');
        $this->assertSame('https://example.com', $submission->meta['referrer']);
        $this->assertSame('Mozilla/5.0 TestAgent', $submission->meta['ua']);
        $this->assertSame('fa', $submission->meta['lang']);
    }

    public function test_capture_meta_stores_nested_meta_object(): void
    {
        $resp = $this->postJson('/forms/' . $this->form->unique_link . '/capture-meta', [
            'meta' => ['lang' => 'en', 'screen_w' => 800],
        ]);
        $resp->assertOk();

        $submission = $this->form->submissions()->latest('id')->first();
        $this->assertIsArray($submission->meta, 'nested meta object must be stored');
        $this->assertSame('en', $submission->meta['lang']);
    }
}
