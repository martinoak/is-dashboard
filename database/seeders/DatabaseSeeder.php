<?php

namespace Database\Seeders;

use App\Enums\AppointmentType;
use App\Enums\JourneyStatus;
use App\Enums\ParentStage;
use App\Enums\SurrogateStage;
use App\Enums\TaskPriority;
use App\Models\Appointment;
use App\Models\IntendedParent;
use App\Models\Journey;
use App\Models\Message;
use App\Models\Note;
use App\Models\Surrogate;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Demo agency data. Every account uses the password "password":
 * admin@example.com, ava@example.com (surrogate), james@example.com and daniel@example.com (parents).
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $sarah = User::factory()->create(['name' => 'Sarah Kim', 'email' => 'admin@example.com']);
        $jordan = User::factory()->create(['name' => 'Jordan Ellis', 'email' => 'jordan@example.com']);

        $surrogates = $this->seedSurrogates();
        $parents = $this->seedParents();

        Journey::factory()->create([
            'surrogate_id' => $surrogates['ava']->id,
            'intended_parent_id' => $parents['lopez']->id,
            'status' => JourneyStatus::Legal,
            'clinic' => 'Pacific Fertility',
            'matched_on' => today()->subWeeks(3),
        ]);

        Journey::factory()->create([
            'surrogate_id' => $surrogates['chloe']->id,
            'intended_parent_id' => $parents['rossi']->id,
            'status' => JourneyStatus::Pregnant,
            'clinic' => 'Bay IVF Center',
            'matched_on' => today()->subMonths(5),
            'transfer_on' => today()->subMonths(2),
            'due_on' => today()->addMonths(7),
        ]);

        $parents['cho']->interestedIn()->attach($surrogates['sophie']);

        $this->seedTasks($sarah, $surrogates, $parents);
        $this->seedNotes($sarah, $jordan, $surrogates);
        $this->seedAppointments($surrogates, $parents);
        $this->seedMessages($sarah, $jordan, $surrogates, $parents);
    }

    /**
     * @return array<string, Surrogate>
     */
    private function seedSurrogates(): array
    {
        $profiles = [
            'ava' => ['Ava', 'Reyes', 'ava@example.com', 'San Diego', 'CA', SurrogateStage::Matched, true],
            'jasmine' => ['Jasmine', 'Patel', 'jasmine@example.com', 'Austin', 'TX', SurrogateStage::Screening, false],
            'mia' => ['Mia', 'Khan', 'mia@example.com', 'Phoenix', 'AZ', SurrogateStage::Screening, false],
            'sophie' => ['Sophie', 'Brooks', 'sophie@example.com', 'Portland', 'OR', SurrogateStage::Approved, false],
            'destiny' => ['Destiny', 'Coleman', 'destiny@example.com', 'Dallas', 'TX', SurrogateStage::Approved, false],
            'olivia' => ['Olivia', 'Nguyen', 'olivia@example.com', 'Sacramento', 'CA', SurrogateStage::Applied, false],
            'hannah' => ['Hannah', 'Foster', 'hannah@example.com', 'Denver', 'CO', SurrogateStage::Approved, false],
            'maria' => ['Maria', 'Santos', 'maria@example.com', 'Tucson', 'AZ', SurrogateStage::Applied, false],
            'chloe' => ['Chloe', 'Bennett', 'chloe@example.com', 'Seattle', 'WA', SurrogateStage::Pregnant, false],
        ];

        return collect($profiles)->map(function (array $profile): Surrogate {
            [$firstName, $lastName, $email, $city, $state, $stage, $hasPortalAccount] = $profile;

            $factory = Surrogate::factory()->stage($stage);

            return ($hasPortalAccount ? $factory->withPortalAccount() : $factory)->create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'city' => $city,
                'state' => $state,
                'bio' => "Hi, I'm {$firstName}! I'm a mom from {$city} who loves the outdoors, cooking for friends and family, and I'd love to help another family grow.",
            ]);
        })->all();
    }

    /**
     * @return array<string, IntendedParent>
     */
    private function seedParents(): array
    {
        $profiles = [
            'lopez' => ['James', 'Lopez', 'Maria', 'james@example.com', 'Chicago', 'United States', ParentStage::Matched, true],
            'cho' => ['Daniel', 'Cho', 'Mei', 'daniel@example.com', 'Vancouver', 'Canada', ParentStage::Matching, true],
            'rossi' => ['Marco', 'Rossi', 'Luca', 'marco@example.com', 'Milan', 'Italy', ParentStage::Expecting, false],
            'walsh' => ['Aiden', 'Walsh', null, 'aiden@example.com', 'Dublin', 'Ireland', ParentStage::Consultation, false],
            'shah' => ['Priya', 'Shah', 'Raj', 'priya@example.com', 'London', 'United Kingdom', ParentStage::Inquiry, false],
        ];

        return collect($profiles)->map(function (array $profile): IntendedParent {
            [$firstName, $lastName, $partnerName, $email, $city, $country, $stage, $hasPortalAccount] = $profile;

            $factory = IntendedParent::factory()->stage($stage);

            return ($hasPortalAccount ? $factory->withPortalAccount() : $factory)->create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'partner_name' => $partnerName,
                'email' => $email,
                'city' => $city,
                'country' => $country,
                'embryos_ready' => $stage !== ParentStage::Inquiry,
            ]);
        })->all();
    }

    /**
     * @param  array<string, Surrogate>  $surrogates
     * @param  array<string, IntendedParent>  $parents
     */
    private function seedTasks(User $creator, array $surrogates, array $parents): void
    {
        $general = [
            ['Review 3 new applications', TaskPriority::High, 0],
            ['Approve Ava’s public profile edits', TaskPriority::Normal, 0],
            ['Send the Gestational Carrier Agreement to James & Maria', TaskPriority::High, 1],
            ['Order background checks for Mia and Jasmine', TaskPriority::Normal, 2],
            ['Team meeting: pipeline review', TaskPriority::Normal, 3],
            ['Follow up with Pacific Fertility on Chloe’s 20-week scan', TaskPriority::Normal, 4],
        ];

        foreach ($general as [$title, $priority, $dueInDays]) {
            Task::factory()->create([
                'title' => $title,
                'priority' => $priority,
                'due_on' => today()->addDays($dueInDays),
                'created_by' => $creator->id,
            ]);
        }

        $perProfile = [
            ['Call %s about intake paperwork', TaskPriority::High, 1],
            ['Request clinic records release for %s', TaskPriority::Normal, 3],
        ];

        $screeningClients = [
            $surrogates['jasmine'], $surrogates['mia'], $surrogates['olivia'], $surrogates['maria'],
            $parents['walsh'], $parents['shah'],
        ];

        foreach ($screeningClients as $profile) {
            foreach ($perProfile as [$title, $priority, $dueInDays]) {
                $profile->tasks()->create([
                    'title' => sprintf($title, $profile->first_name),
                    'priority' => $priority,
                    'due_on' => today()->addDays($dueInDays),
                    'created_by' => $creator->id,
                ]);
            }
        }

        $surrogates['jasmine']->tasks()->create([
            'title' => 'Schedule psych evaluation',
            'priority' => TaskPriority::Normal,
            'due_on' => today()->subDay(),
            'created_by' => $creator->id,
        ]);

        Task::factory()->completed()->create([
            'title' => 'Publish November newsletter',
            'due_on' => today()->subDays(2),
            'created_by' => $creator->id,
        ]);
    }

    /**
     * @param  array<string, Surrogate>  $surrogates
     */
    private function seedNotes(User $sarah, User $jordan, array $surrogates): void
    {
        $notes = [
            [$sarah, 'Pacific Fertility moved transfer days to Tuesdays and Thursdays from December.', now()->subDay()->setTime(16, 0)],
            [$jordan, 'New Instagram campaign is live: watch prescreens from Arizona and Texas.', now()->subDays(2)->setTime(11, 0)],
            [$sarah, 'Legal: use the 2026 GCA template for every new match.', now()->subDays(5)->setTime(9, 0)],
        ];

        foreach ($notes as [$author, $body, $createdAt]) {
            Note::factory()->create(['author_id' => $author->id, 'body' => $body, 'created_at' => $createdAt, 'updated_at' => $createdAt]);
        }

        $surrogates['ava']->notes()->create([
            'author_id' => $sarah->id,
            'body' => 'Ava prefers calls after 3 PM. Very responsive by text.',
        ]);
    }

    /**
     * @param  array<string, Surrogate>  $surrogates
     * @param  array<string, IntendedParent>  $parents
     */
    private function seedAppointments(array $surrogates, array $parents): void
    {
        $appointments = [
            [AppointmentType::Intake, 0, '10:00', $surrogates['olivia'], null],
            [AppointmentType::MatchCall, 0, '11:00', $surrogates['ava'], $parents['lopez']],
            [AppointmentType::Prescreen, 0, '14:30', $surrogates['maria'], null],
            [AppointmentType::Legal, 1, '09:30', $surrogates['ava'], $parents['lopez']],
            [AppointmentType::Medical, 2, '13:00', $surrogates['chloe'], $parents['rossi']],
            [AppointmentType::Intake, -1, '15:00', null, $parents['shah']],
            [AppointmentType::CheckIn, 3, '10:30', $surrogates['ava'], null],
            [AppointmentType::Prescreen, 6, '12:00', $surrogates['jasmine'], null],
            [AppointmentType::MatchCall, 8, '16:00', $surrogates['sophie'], $parents['cho']],
        ];

        foreach ($appointments as [$type, $inDays, $time, $surrogate, $parent]) {
            Appointment::factory()->create([
                'title' => $type->label(),
                'type' => $type,
                'starts_at' => today()->addDays($inDays)->setTimeFromTimeString($time),
                'duration_minutes' => $type === AppointmentType::Medical ? 60 : 30,
                'surrogate_id' => $surrogate?->id,
                'intended_parent_id' => $parent?->id,
                'location' => $type === AppointmentType::Medical ? 'Bay IVF Center' : 'Video call',
            ]);
        }
    }

    /**
     * @param  array<string, Surrogate>  $surrogates
     * @param  array<string, IntendedParent>  $parents
     */
    private function seedMessages(User $sarah, User $jordan, array $surrogates, array $parents): void
    {
        $threads = [
            [$surrogates['ava']->user, [
                [$sarah, 'Hi Ava! James and Maria loved meeting you. Are you free tomorrow at 9:30 for the legal kickoff?', 26],
                [null, 'Yes, that works great! Should I prepare anything?', 25],
                [$sarah, 'Just have your ID handy. The attorney will walk you through the GCA.', 25],
                [null, 'Perfect, thank you so much 💛', 3],
            ]],
            [$parents['lopez']->user, [
                [$jordan, 'Welcome to the portal, James & Maria! You can see your journey progress on your dashboard.', 48],
                [null, 'This is great. When will we receive the agreement draft?', 20],
            ]],
            [$parents['cho']->user, [
                [$sarah, 'Hi Daniel and Mei, Sophie’s profile is now available in Browse surrogates.', 30],
            ]],
        ];

        foreach ($threads as [$client, $messages]) {
            foreach ($messages as [$sender, $body, $hoursAgo]) {
                Message::factory()->create([
                    'client_id' => $client->id,
                    'sender_id' => ($sender ?? $client)->id,
                    'body' => $body,
                    'read_at' => $hoursAgo > 5 ? now()->subHours($hoursAgo - 1) : null,
                    'created_at' => now()->subHours($hoursAgo),
                ]);
            }
        }
    }
}
