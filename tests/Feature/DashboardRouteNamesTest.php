<?php
namespace Tests\Feature;

use App\Models\Fmu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DashboardRouteNamesTest extends TestCase
{
    use RefreshDatabase;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        $fmu = Fmu::factory()->create([
            'email' => 'me@me.com',
            'password' => Hash::make('SecurePass123!'),
        ]);
        $fmu->forms()->create([
            'title' => 'Test Form',
            'unique_link' => 'form-' . $fmu->id . '-test',
            'is_active' => true,
        ]);
        $this->token = 'test-' . bin2hex(random_bytes(16));
        $fmu->token_hash = Hash::make($this->token);
        $fmu->token_expires_at = now()->addDays(1);
        $fmu->save();
    }

    private function authGet(string $url): \Illuminate\Testing\TestResponse
    {
        return $this->call('GET', $url, [], ['auth_token' => $this->token]);
    }

    public function test_forms_index_resolves_route_names(): void
    {
        $this->authGet('/forms')->assertOk();
    }

    public function test_forms_create_resolves_route_names(): void
    {
        $this->authGet('/forms/create')->assertOk();
    }

    public function test_dashboard_index_resolves_route_names(): void
    {
        $this->authGet('/dashboard')->assertOk();
    }

    public function test_analytics_index_resolves_route_names(): void
    {
        $this->authGet('/analytics')->assertOk();
    }

    public function test_analytics_show_resolves_route_names(): void
    {
        $this->authGet('/analytics/1')->assertOk();
    }

    public function test_forms_show_resolves_route_names(): void
    {
        $this->authGet('/forms/1')->assertOk();
    }

    public function test_forms_edit_resolves_route_names(): void
    {
        $this->authGet('/forms/1/edit')->assertOk();
    }

    public function test_submissions_index_resolves_route_names(): void
    {
        $this->authGet('/forms/1/submissions')->assertOk();
    }
}
