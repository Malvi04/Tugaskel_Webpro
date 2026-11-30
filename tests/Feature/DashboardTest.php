<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin_dash@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Dashboard Overview');
        $response->assertSee('Valuasi Total Aset');
    }

    public function test_staff_can_access_dashboard(): void
    {
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff_dash@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        \App\Models\ItemRequest::create([
            'request_number' => 'REQ-TEST-001',
            'user_id' => $staff->id,
            'purpose' => 'Kebutuhan kantor',
            'requested_date' => now()->toDateString(),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($staff)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Aksi Cepat Staf Operasional');
        $response->assertSee('REQ-TEST-001');
    }

    public function test_technician_can_access_dashboard(): void
    {
        $tech = User::create([
            'name' => 'Tech User',
            'email' => 'tech_dash@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'technician',
            'is_active' => true,
        ]);

        $response = $this->actingAs($tech)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Laporan Kerusakan Baru');
    }

    public function test_owner_can_access_dashboard(): void
    {
        $owner = User::create([
            'name' => 'Owner User',
            'email' => 'owner_dash@sitok.com',
            'password' => bcrypt('password'),
            'role' => 'owner',
            'is_active' => true,
        ]);

        $response = $this->actingAs($owner)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Antrean Persetujuan');
    }
}
