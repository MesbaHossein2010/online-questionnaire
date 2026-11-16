<?php

namespace Tests\Feature;

use App\Models\Form;
use Tests\TestCase;

class PublicFillTest extends TestCase
{
    /**
     * Regression: public fill page 500s after array-cast migration of
     * Question.options. json_decode() on an already-decoded array throws;
     * null->answer in @checked throws when no answer recorded yet.
     */
    public function test_public_fill_page_renders(): void
    {
        $fmu = \App\Models\Fmu::first();
        $form = Form::where('fmu_id', $fmu->id)->with('questions')->first();
        $this->assertNotNull($form, 'Need a form with a unique_link to test.');

        $resp = $this->get('/forms/' . $form->unique_link . '/fill');
        $resp->assertOk();
        $resp->assertSee('question-slide');
    }

    public function test_public_fill_does_not_thrownullanswer(): void
    {
        $fmu = \App\Models\Fmu::first();
        $form = Form::where('fmu_id', $fmu->id)->with('questions')->first();
        $resp = $this->get('/forms/' . $form->unique_link . '/fill');
        $resp->assertOk();
        // No PHP error markers in the rendered HTML.
        $resp->assertDontSee('Undefined variable', false);
        $resp->assertDontSee('Attempt to read property', false);
    }
}
