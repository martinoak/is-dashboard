<?php

namespace Tests\Feature;

use App\Models\IntendedParent;
use App\Models\Journey;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Smoke-tests every page against the demo seed data for each role.
 */
class PageRenderingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_guest_pages_render(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Welcome back');
        $this->get(route('register'))->assertOk()->assertSee('Start your journey');
    }

    /**
     * @return array<string, array{string, array<string, string>, string}>
     */
    public static function adminPageProvider(): array
    {
        return [
            'dashboard' => ['admin.dashboard', [], 'Open to-dos'],
            'surrogates' => ['admin.surrogates.index', [], 'Ava Reyes'],
            'surrogates filtered' => ['admin.surrogates.index', ['stage' => 'screening', 'q' => 'Jas'], 'Jasmine Patel'],
            'surrogate create' => ['admin.surrogates.create', [], 'Add surrogate'],
            'surrogate show' => ['admin.surrogates.show', ['surrogate' => 'ava@example.com'], 'James &amp; Maria Lopez'],
            'surrogate with interest' => ['admin.surrogates.show', ['surrogate' => 'sophie@example.com'], 'Interested families'],
            'surrogate edit' => ['admin.surrogates.edit', ['surrogate' => 'ava@example.com'], 'Edit Ava Reyes'],
            'parents' => ['admin.parents.index', [], 'Daniel &amp; Mei Cho'],
            'parent create' => ['admin.parents.create', [], 'Add intended parents'],
            'parent show' => ['admin.parents.show', ['parent' => 'james@example.com'], 'Ava Reyes'],
            'parent edit' => ['admin.parents.edit', ['parent' => 'james@example.com'], 'Edit James'],
            'matches' => ['admin.journeys.index', [], 'Chloe Bennett'],
            'new match' => ['admin.journeys.index', ['create' => '1'], 'New match'],
            'match show' => ['admin.journeys.show', ['journey' => 'first'], 'Medical details'],
            'inbox' => ['admin.messages', [], 'Ava Reyes'],
            'inbox thread' => ['admin.messages', ['client' => 'ava@example.com'], 'legal kickoff'],
            'schedule' => ['admin.schedule', [], 'Scheduling'],
            'to-dos' => ['admin.tasks', [], 'Review 3 new applications'],
        ];
    }

    /**
     * Route parameters are given as profile emails and resolved against the seed data.
     *
     * @param  array<string, string>  $parameters
     */
    #[DataProvider('adminPageProvider')]
    public function test_admin_pages_render(string $route, array $parameters, string $expectedText): void
    {
        $this->actingAs(User::where('email', 'admin@example.com')->firstOrFail());

        $resolved = collect($parameters)->map(fn (string $value, string $key): mixed => match ($key) {
            'surrogate' => Surrogate::where('email', $value)->firstOrFail(),
            'parent' => IntendedParent::where('email', $value)->firstOrFail(),
            'journey' => Journey::firstOrFail(),
            'client' => User::where('email', $value)->firstOrFail()->id,
            default => $value,
        })->all();

        $this->get(route($route, $resolved))->assertOk()->assertSee($expectedText, escape: false);
    }

    /**
     * @return array<string, array{string, list<string>}>
     */
    public static function clientProvider(): array
    {
        return [
            'matched surrogate' => ['ava@example.com', ['Hi Ava', 'Your intended parents', 'James &amp; Maria Lopez']],
            'matched parents' => ['james@example.com', ['Hi James', 'Your surrogate', 'Ava Reyes']],
            'parents in matching' => ['daniel@example.com', ['Hi Daniel', 'Meet available surrogates']],
        ];
    }

    /**
     * @param  list<string>  $expectedDashboardText
     */
    #[DataProvider('clientProvider')]
    public function test_client_portal_pages_render(string $email, array $expectedDashboardText): void
    {
        $user = User::where('email', $email)->firstOrFail();
        $this->actingAs($user);

        $this->get(route('portal.dashboard'))->assertOk()->assertSeeInOrder($expectedDashboardText, escape: false);
        $this->get(route('portal.messages'))->assertOk();
        $this->get(route('portal.profile'))->assertOk()->assertSee($user->profile()->email);

        if ($user->isParent()) {
            $this->get(route('portal.surrogates'))->assertOk()->assertSee('Sophie B.');
        }
    }
}
