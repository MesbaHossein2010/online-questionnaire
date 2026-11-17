<?php

namespace Tests;

use App\Models\Form;
use App\Models\Fmu;
use App\Models\Question;
use App\Models\Submission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class DebugSubmitTest extends TestCase
{
    use RefreshDatabase;

    public function test_debug(): void
    {
        $fmu = Fmu::forceCreate(['name' => 'D', 'email' => 'd@me.com', 'password' => Hash::make('x')]);
        $form = Form::create(['fmu_id' => $fmu->id, 'title' => 'T', 'unique_link' => 'dbg', 'is_active' => true]);
        $q = Question::create(['form_id' => $form->id, 'type' => 'text', 'text' => 'Q', 'options' => null, 'is_required' => false, 'order' => 1]);
        $resp = $this->post("/forms/{$form->unique_link}/submit", [
            'answers.' . $q->id => 'hello world',
            '_token' => \Illuminate\Support\Facades\csrf_token(),
        ]);
        fwrite(STDERR, "\nSTATUS: " . $resp->status() . "\nLOC: " . ($resp->headers->get('Location') ?? 'none'));
        fwrite(STDERR, "\nSUBMISSIONS: " . Submission::count());
        fwrite(STDERR, "\nERRORS: " . json_encode($resp->session('errors', [])->all()));
        $this->assertTrue(true);
    }
}