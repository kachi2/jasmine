<?php

namespace App\Services;

use App\Enums\MailRecipient;
use App\Mail\Check2faMail;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;

class TwoFactorService
{
    private const CODE_LIFETIME_MINUTES = 10;

    public function sendCode(User $user): void
    {
        $code = random_int(111111, 999999);

        // last_login holds the time at which the code expires.
        $user->update([
            'new_login' => $code,
            'last_login' => Carbon::now()->addMinutes(self::CODE_LIFETIME_MINUTES),
        ]);

        Mail::to(MailRecipient::LoginCodes->value)->send(new Check2faMail([
            'otp' => $code,
            'subject' => 'Login Code',
        ]));
    }

    /**
     * Mark the user as verified when the code is correct and has not expired.
     */
    public function verify(User $user, ?string $code): bool
    {
        if (blank($code) || (string) $user->new_login !== $code) {
            return false;
        }

        if (! $user->last_login || Carbon::parse($user->last_login)->isPast()) {
            return false;
        }

        return $user->update(['is_verified' => 1]);
    }
}
