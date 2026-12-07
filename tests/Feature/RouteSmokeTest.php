<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RouteSmokeTest extends TestCase
{
    use RefreshDatabase;
    public function test_all_admin_routes_return_ok(): void
    {
        $admin = User::where('role', 'admin')->first() ?? User::factory()->create(['role' => 'admin']);

        $routes = [
            'dashboard',
            'master.users.index',
            'master.users.create',
            'master.departments.index',
            'master.categories.index',
            'master.units.index',
            'master.locations.index',
            'master.suppliers.index',
            'stock.items.index',
            'stock.items.create',
            'stock.inbounds.index',
            'stock.inbounds.create',
            'stock.outbounds.index',
            'stock.outbounds.create',
            'stock.requests.index',
            'stock.requests.create',
            'stock.requests.verification',
            'stock.card',
            'assets.index',
            'assets.create',
            'assets.qr-print',
            'assets.scanner',
            'assets.loans.index',
            'assets.loans.create',
            'assets.transfers.index',
            'assets.transfers.create',
            'assets.handovers.index',
            'maintenance.damage-reports.index',
            'maintenance.damage-reports.create',
            'maintenance.tickets.index',
            'maintenance.disposals.index',
            'maintenance.disposals.create',
            'audit.stock-opnames.index',
            'audit.stock-opnames.create',
            'audit.logs.index',
            'reports.index',
            'notifications.index',
            'profile.edit',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($admin)->get(route($route));
            $this->assertEquals(200, $response->getStatusCode(), "Route {$route} failed with status {$response->getStatusCode()}");
        }
    }

    public function test_staff_routes_return_ok(): void
    {
        $staff = User::where('role', 'staff')->first() ?? User::factory()->create(['role' => 'staff']);

        $routes = [
            'dashboard',
            'stock.items.index',
            'stock.requests.index',
            'stock.requests.create',
            'assets.index',
            'assets.loans.index',
            'assets.loans.create',
            'maintenance.damage-reports.index',
            'maintenance.damage-reports.create',
            'notifications.index',
            'profile.edit',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($staff)->get(route($route));
            $response->assertStatus(200);
        }
    }

    public function test_technician_routes_return_ok(): void
    {
        $technician = User::where('role', 'technician')->first() ?? User::factory()->create(['role' => 'technician']);

        $routes = [
            'dashboard',
            'assets.index',
            'maintenance.damage-reports.index',
            'maintenance.tickets.index',
            'notifications.index',
            'profile.edit',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($technician)->get(route($route));
            $response->assertStatus(200);
        }
    }

    public function test_owner_routes_return_ok(): void
    {
        $owner = User::where('role', 'owner')->first() ?? User::factory()->create(['role' => 'owner']);

        $routes = [
            'dashboard',
            'stock.items.index',
            'assets.index',
            'audit.approvals.index',
            'reports.index',
            'notifications.index',
            'profile.edit',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($owner)->get(route($route));
            $response->assertStatus(200);
        }
    }
}
