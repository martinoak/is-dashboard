<?php

namespace App\Actions;

use App\Enums\ParentStage;
use App\Enums\SurrogateStage;
use App\Enums\TaskPriority;
use App\Enums\UserRole;
use App\Mail\SurrogateWelcomeMail;
use App\Models\IntendedParent;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

/**
 * Self sign-up for surrogates and intended parents: creates the portal account,
 * the pipeline profile and a review to-do for the agency. Surrogates are also
 * emailed the entry questionnaire.
 */
class RegisterClient
{
    /**
     * @param  array{first_name: string, last_name: string, email: string, phone?: string|null, password: string}  $data
     */
    public function handle(UserRole $role, array $data): User
    {
        $user = DB::transaction(function () use ($role, $data): User {
            $user = User::create([
                'name' => "{$data['first_name']} {$data['last_name']}",
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'],
                'role' => $role,
            ]);

            $profileData = [
                'user_id' => $user->id,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
            ];

            $profile = $role === UserRole::Surrogate
                ? Surrogate::create([...$profileData, 'stage' => SurrogateStage::Applied])
                : IntendedParent::create([...$profileData, 'stage' => ParentStage::Inquiry]);

            $profile->tasks()->create([
                'title' => $role === UserRole::Surrogate
                    ? "Review new surrogate application from {$profile->first_name}"
                    : "Schedule consultation with {$profile->first_name}",
                'priority' => TaskPriority::High,
                'due_on' => today()->addDay(),
            ]);

            return $user;
        });

        // A mail server problem must not undo or block a completed sign-up.
        rescue(fn () => $user->sendEmailVerificationNotification());

        if ($role === UserRole::Surrogate) {
            rescue(fn () => Mail::to($user)->send(new SurrogateWelcomeMail($user)));
        }

        return $user;
    }
}
