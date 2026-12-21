<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Admin\PortalAccess;
use App\Models\IntendedParent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class PortalAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_a_portal_login_for_a_profile(): void
    {
        $parent = IntendedParent::factory()->create();

        Livewire::actingAs(User::factory()->create())
            ->test(PortalAccess::class, ['profileType' => 'intended_parent', 'profileId' => $parent->id])
            ->call('openForm')
            ->set('password', 'temporary-pass-123')
            ->call('grant')
            ->assertHasNoErrors()
            ->assertSee('Active');

        $user = $parent->fresh()->user;
        $this->assertSame(UserRole::Parent, $user->role);
        $this->assertSame($parent->email, $user->email);
        $this->assertTrue(Hash::check('temporary-pass-123', $user->password));
    }

    public function test_deleting_a_profile_removes_its_login(): void
    {
        $parent = IntendedParent::factory()->withPortalAccount()->create();
        $userId = $parent->user_id;

        $parent->delete();

        $this->assertDatabaseMissing('users', ['id' => $userId]);
    }
}
