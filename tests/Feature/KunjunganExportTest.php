<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class KunjunganExportTest extends TestCase
{
    public function test_exports_belong_to_visits_and_user_management_routes_are_removed(): void
    {
        $this->assertTrue(Route::has('kunjungan.export.pdf'));
        $this->assertTrue(Route::has('kunjungan.export.excel'));
        $this->assertFalse(Route::has('users.index'));
        $this->assertFalse(Route::has('users.export.pdf'));
        $this->assertFalse(Route::has('users.export.excel'));
    }

    public function test_regular_users_cannot_export_visit_records(): void
    {
        $this->actingAs(new User(['role' => 'user']))
            ->get(route('kunjungan.export.pdf'))
            ->assertForbidden();

        $this->actingAs(new User(['role' => 'user']))
            ->get(route('kunjungan.export.excel'))
            ->assertForbidden();
    }
}
