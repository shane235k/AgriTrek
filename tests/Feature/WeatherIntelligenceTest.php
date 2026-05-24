<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WeatherAlert;
use App\Models\WeatherLog;
use App\Services\WeatherService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WeatherIntelligenceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'requires_2fa' => false,
        ]);
    }

    private function farmer(): User
    {
        return User::factory()->create([
            'role' => 'farmer',
            'requires_2fa' => false,
        ]);
    }

    public function test_guest_is_redirected_from_weather_dashboard(): void
    {
        $this->get(route('admin.weather.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_access_weather_dashboard(): void
    {
        $this->actingAs($this->admin())
            ->get(route('admin.weather.dashboard'))
            ->assertOk();
    }

    public function test_farmer_can_access_weather_dashboard(): void
    {
        $this->actingAs($this->farmer())
            ->get(route('admin.weather.dashboard'))
            ->assertOk();
    }

    public function test_weather_subpages_load_for_admin(): void
    {
        $user = $this->admin();

        $routes = [
            'admin.weather.districts',
            'admin.weather.analytics',
            'admin.weather.alerts',
            'admin.weather.history',
            'admin.weather.map',
        ];

        foreach ($routes as $route) {
            $this->actingAs($user)->get(route($route))->assertOk();
        }
    }

    public function test_weather_api_endpoints_return_json(): void
    {
        WeatherLog::create([
            'district' => 'Pune',
            'latitude' => 18.52,
            'longitude' => 73.85,
            'temperature' => 28,
            'humidity' => 65,
            'rainfall' => 2,
            'rain_probability' => 40,
            'uv_index' => 5,
            'wind_speed' => 12,
            'pressure' => 1013,
            'weather_condition' => 'Clear',
            'risk_level' => 'low',
            'crop_risk_score' => 15,
            'recorded_at' => now(),
        ]);

        $user = $this->admin();

        $this->actingAs($user)
            ->getJson(route('admin.weather.api.chart-data'))
            ->assertOk()
            ->assertJsonStructure(['chart']);

        $this->actingAs($user)
            ->getJson(route('admin.weather.api.map-overlay'))
            ->assertOk()
            ->assertJsonIsArray();

        $this->actingAs($user)
            ->getJson(route('admin.weather.api.widget'))
            ->assertOk()
            ->assertJsonStructure(['district', 'temperature']);
    }

    public function test_weather_sync_command_runs(): void
    {
        $this->artisan('weather:sync', ['--force' => true])
            ->assertExitCode(0);

        $this->assertGreaterThan(0, WeatherLog::count());
    }

    public function test_weather_service_stores_log_and_insights(): void
    {
        $service = app(WeatherService::class);
        $log = $service->syncDistrict('Pune', true);

        $this->assertInstanceOf(WeatherLog::class, $log);
        $this->assertEquals('Pune', $log->district);
        $this->assertNotNull($log->forecast_data);
        $this->assertIsArray($log->ai_insights);
    }

    public function test_admin_can_resolve_weather_alert(): void
    {
        $alert = WeatherAlert::create([
            'alert_type' => 'heavy_rain',
            'severity' => 'high',
            'district' => 'Pune',
            'alert_message' => 'Test alert',
            'alert_status' => 'active',
        ]);

        $this->actingAs($this->admin())
            ->post(route('admin.weather.alerts.resolve', $alert->id))
            ->assertRedirect();

        $this->assertEquals('resolved', $alert->fresh()->alert_status);
    }

    public function test_admin_login_reaches_dashboard(): void
    {
        $user = $this->admin();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.dashboard', absolute: false));
    }
}
