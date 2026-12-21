<?php

namespace App\Actions;

use App\Enums\ParentStage;
use App\Enums\SurrogateStage;
use App\Enums\TaskPriority;
use App\Enums\UserRole;
use App\Models\IntendedParent;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Self sign-up for surrogates and intended parents: creates the portal account,
 * the pipeline profile and a review to-do for the agency.
 */
class RegisterClient
{
    /**
     * @param  array{first_name: string, last_name: string, email: string, phone?: string|null, password: string}  $data
     */
    public function handle(UserRole $role, array $data): User
    {
        return DB::transaction(function () use ($role, $data): User {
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
    }
}
