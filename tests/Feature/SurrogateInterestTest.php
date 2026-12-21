<?php

namespace Tests\Feature;

use App\Enums\ParentStage;
use App\Enums\SurrogateStage;
use App\Livewire\Portal\Surrogates;
use App\Models\IntendedParent;
use App\Models\Surrogate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SurrogateInterestTest extends TestCase
{
    use RefreshDatabase;

    public function test_parents_in_matching_can_express_interest(): void
    {
        $parent = IntendedParent::factory()->stage(ParentStage::Matching)->withPortalAccount()->create();
        $surrogate = Surrogate::factory()->stage(SurrogateStage::Approved)->create();

        Livewire::actingAs($parent->user)
            ->test(Surrogates::class)
            ->assertSee($surrogate->publicName())
            ->assertDontSee($surrogate->last_name)
            ->call('expressInterest', $surrogate->id)
            ->assertSee('Interest sent');

        $this->assertTrue($parent->interestedIn()->sole()->is($surrogate));
        $this->assertStringContainsString($surrogate->fullName(), $parent->tasks()->sole()->title);
    }

    public function test_parents_not_yet_matching_cannot_express_interest(): void
    {
        $parent = IntendedParent::factory()->stage(ParentStage::Consultation)->withPortalAccount()->create();
        $surrogate = Surrogate::factory()->stage(SurrogateStage::Approved)->create();

        Livewire::actingAs($parent->user)
            ->test(Surrogates::class)
            ->call('expressInterest', $surrogate->id)
            ->assertForbidden();

        $this->assertDatabaseCount('surrogate_interests', 0);
    }

    public function test_unapproved_surrogates_are_not_listed(): void
    {
        $parent = IntendedParent::factory()->stage(ParentStage::Matching)->withPortalAccount()->create();
        $screening = Surrogate::factory()->stage(SurrogateStage::Screening)->create();

        Livewire::actingAs($parent->user)
            ->test(Surrogates::class)
            ->assertDontSee($screening->publicName());
    }
}
