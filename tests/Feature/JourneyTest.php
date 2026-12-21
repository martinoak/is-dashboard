<?php

namespace Tests\Feature;

use App\Enums\JourneyStatus;
use App\Enums\ParentStage;
use App\Enums\SurrogateStage;
use App\Livewire\Admin\Journeys\Index;
use App\Livewire\Admin\Journeys\Show;
use App\Models\IntendedParent;
use App\Models\Journey;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class JourneyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_creating_a_match_moves_both_profiles_to_matched(): void
    {
        $surrogate = Surrogate::factory()->stage(SurrogateStage::Approved)->create();
        $parent = IntendedParent::factory()->stage(ParentStage::Matching)->create();

        Livewire::test(Index::class)
            ->set('surrogateId', $surrogate->id)
            ->set('parentId', $parent->id)
            ->set('clinic', 'Pacific Fertility')
            ->call('create')
            ->assertHasNoErrors();

        $journey = Journey::sole();
        $this->assertSame(JourneyStatus::Proposed, $journey->status);
        $this->assertSame(SurrogateStage::Matched, $surrogate->fresh()->stage);
        $this->assertSame(ParentStage::Matched, $parent->fresh()->stage);
    }

    public function test_only_available_profiles_can_be_matched(): void
    {
        $surrogate = Surrogate::factory()->stage(SurrogateStage::Screening)->create();
        $parent = IntendedParent::factory()->stage(ParentStage::Inquiry)->create();

        Livewire::test(Index::class)
            ->set('surrogateId', $surrogate->id)
            ->set('parentId', $parent->id)
            ->call('create')
            ->assertHasErrors(['surrogateId' => 'exists', 'parentId' => 'exists']);

        $this->assertDatabaseCount('journeys', 0);
    }

    public function test_status_changes_keep_profile_stages_in_step(): void
    {
        $journey = Journey::factory()->create();

        Livewire::test(Show::class, ['journey' => $journey])->call('moveTo', 'pregnant');

        $this->assertSame(SurrogateStage::Pregnant, $journey->surrogate->fresh()->stage);
        $this->assertSame(ParentStage::Expecting, $journey->intendedParent->fresh()->stage);

        Livewire::test(Show::class, ['journey' => $journey->fresh()])->call('moveTo', 'cancelled');

        $this->assertSame(SurrogateStage::Approved, $journey->surrogate->fresh()->stage);
        $this->assertSame(ParentStage::Matching, $journey->intendedParent->fresh()->stage);
        $this->assertNull($journey->surrogate->fresh()->activeJourney);
    }

    public function test_progress_reflects_position_in_the_journey(): void
    {
        $this->assertSame(0, Journey::factory()->make(['status' => JourneyStatus::Proposed])->progress());
        $this->assertSame(75, Journey::factory()->make(['status' => JourneyStatus::Pregnant])->progress());
        $this->assertSame(0, Journey::factory()->make(['status' => JourneyStatus::Cancelled])->progress());
    }
}
