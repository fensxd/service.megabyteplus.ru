<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailService
{
    public function send(string|array $to, Mailable $mailable): bool
    {
        if (empty($to)) {
            return false;
        }

        try {
            Mail::to($to)->send($mailable);
            return true;
        } catch (\Exception $exception) {
            Log::error($exception->getMessage());
            return false;
        }
    }

    public function notifyManagers(Mailable $mailable): bool
    {
        $mailSettings = SiteSetting::getValue(SiteSetting::KEY_MAIL, []);

        if (isset($mailSettings['enabled']) && !$mailSettings['enabled']) {
            return false;
        }

        $recipients = $mailSettings['recipients'] ?? [config('mail.from.address')];
        $recipients = array_filter((array)$recipients);

        return $this->send($recipients, $mailable);
    }
}
