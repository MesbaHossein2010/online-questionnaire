<?php

namespace Tests\Feature;

use App\Models\Fmu;
use App\Models\Form;
use App\Models\Question;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicFillTest extends TestCase
{
    use RefreshDatabase;

    private Form $form;

    protected function setUp(): void
    {
        parent::setUp();
        $fmu = Fmu::factory()->create([
            'email' => 'fill-' . Str::random(6) . '@test.com',
            'password' => Hash::make('password'),
        ]);
        $this->form = $fmu->forms()->create([
            'title' => 'Fill Test',
            'unique_link' => 'form-' . $fmu->id . '-' . Str::random(8),
            'is_active' => true,
        ]);
        $this->form->questions()->create([
            'type' => 'radio',
            'text' => 'Pick one',
            'options' => ['A', 'B'],
            'order' => 1,
            'is_required' => true,
        ]);
    }
    /**
     * Regression: public fill page 500s after array-cast migration of
     * Question.options. json_decode() on an already-decoded array throws;
     * null->answer in @checked throws when no answer recorded yet.
     */
    public function test_public_fill_page_renders(): void
    {
        $resp = $this->get('/forms/' . $this->form->unique_link . '/fill');
        $resp->assertOk();
        $resp->assertSee('question-slide');
    }

    public function test_public_fill_does_not_thrownullanswer(): void
    {
        $resp = $this->get('/forms/' . $this->form->unique_link . '/fill');
        $resp->assertOk();
        // No PHP error markers in the rendered HTML.
        $resp->assertDontSee('Undefined variable', false);
        $resp->assertDontSee('Attempt to read property', false);
    }
}
