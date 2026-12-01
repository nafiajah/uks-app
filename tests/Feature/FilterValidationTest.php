<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class FilterValidationTest extends TestCase
{
    public function test_list_search_terms_are_limited_to_100_characters(): void
    {
        $admin = new User(['role' => 'admin']);
        $search = str_repeat('a', 101);

        foreach (['siswa.index', 'obat.index', 'kunjungan.index'] as $route) {
            $this->actingAs($admin)
                ->get(route($route, ['search' => $search]))
                ->assertSessionHasErrors('search');
        }
    }

    public function test_visit_date_filter_rejects_a_reversed_range(): void
    {
        $this->actingAs(new User(['role' => 'admin']))
            ->get(route('kunjungan.index', [
                'date_from' => '2026-02-02',
                'date_to' => '2026-02-01',
            ]))
            ->assertSessionHasErrors('date_to');
    }
}
