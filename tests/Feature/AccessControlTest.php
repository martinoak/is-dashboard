<?php

namespace Tests\Feature;

use App\Models\IntendedParent;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('portal.dashboard'))->assertRedirect(route('login'));
    }

    public function test_home_redirects_each_role_to_its_area(): void
    {
        $admin = User::factory()->create();
        $surrogate = Surrogate::factory()->withPortalAccount()->create();

        $this->actingAs($admin)->get(route('home'))->assertRedirect(route('admin.dashboard'));
        $this->actingAs($surrogate->user)->get(route('home'))->assertRedirect(route('portal.dashboard'));
    }

    public function test_clients_cannot_open_the_admin_area(): void
    {
        $surrogate = Surrogate::factory()->withPortalAccount()->create();

        $this->actingAs($surrogate->user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($surrogate->user)->get(route('admin.surrogates.show', $surrogate))->assertForbidden();
    }

    public function test_admins_cannot_open_the_portal(): void
    {
        $this->actingAs(User::factory()->create())->get(route('portal.dashboard'))->assertForbidden();
    }

    public function test_only_parents_can_browse_surrogates(): void
    {
        $surrogate = Surrogate::factory()->withPortalAccount()->create();
        $parent = IntendedParent::factory()->withPortalAccount()->create();

        $this->actingAs($surrogate->user)->get(route('portal.surrogates'))->assertForbidden();
        $this->actingAs($parent->user)->get(route('portal.surrogates'))->assertOk();
    }
}
