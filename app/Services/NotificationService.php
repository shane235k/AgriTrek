<?php

namespace App\Services;

use App\Events\FarmerAlertEvent;
use App\Models\Notification;
use App\Models\NotificationPreference;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function send(
        int $userId,
        string $type,
        string $title,
        string $message,
        array $extra = []
    ): void {
        $prefs = NotificationPreference::firstOrCreate(
            ['user_id' => $userId]
        );

        // Check quiet hours
        if ($this->isQuietHour($prefs)) return;

        // Check inapp preference
        $inappKey = $type . '_inapp';
        if ($prefs->$inappKey ?? true) {
            $notif = Notification::notify(
                $userId, $type, $title, $message, $extra
            );
            // Broadcast via Reverb
            broadcast(new FarmerAlertEvent($notif));
        }

        // Check email preference
        $emailKey = $type . '_email';
        if ($prefs->$emailKey ?? false) {
            $this->sendEmail($prefs, $title, $message);
        }
    }

    private function isQuietHour(NotificationPreference $prefs): bool
    {
        if (!$prefs->quiet_from || !$prefs->quiet_to) return false;
        
        $now = Carbon::now()->format('H:i');
        $from = $prefs->quiet_from;
        $to = $prefs->quiet_to;

        if ($from < $to) {
            return $now >= $from && $now <= $to;
        } else {
            // Over midnight
            return $now >= $from || $now <= $to;
        }
    }

    private function sendEmail(NotificationPreference $prefs, string $title, string $message): void
    {
        $email = $prefs->alert_email ?? $prefs->user->email;
        if (!$email) return;

        try {
            Mail::raw("AgriTrek Alert\n\n{$title}\n\n{$message}", function ($m) use ($email, $title) {
                $m->to($email)->subject($title);
            });
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Notification Email Failed: ' . $e->getMessage());
        }
    }
}
