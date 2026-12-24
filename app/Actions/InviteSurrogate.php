<?php

namespace App\Actions;

use App\Enums\SurrogateStage;
use App\Enums\UserRole;
use App\Mail\SurrogateInvitationMail;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * The agency adds a surrogate by name and email. They get a portal account and an email
 * inviting them to choose a password and fill in the questionnaire with everything else.
 */
class InviteSurrogate
{
    /**
     * @param  array{first_name: string, last_name: string, email: string}  $data
     */
    public function handle(array $data): Surrogate
    {
        return DB::transaction(function () use ($data): Surrogate {
            $user = User::create([
                'name' => "{$data['first_name']} {$data['last_name']}",
                'email' => $data['email'],
                'password' => Str::random(64),
                'role' => UserRole::Surrogate,
            ]);

            return Surrogate::create([...$data, 'user_id' => $user->id, 'stage' => SurrogateStage::Applied]);
        });
    }

    /**
     * Emails the invitation. Returns false if the mail server could not be reached.
     */
    public function send(User $user): bool
    {
        return rescue(function () use ($user): bool {
            Mail::to($user)->send(new SurrogateInvitationMail($user));

            return true;
        }, false);
    }
}
