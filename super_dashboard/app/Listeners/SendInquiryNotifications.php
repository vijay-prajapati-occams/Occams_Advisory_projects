<?php

namespace App\Listeners;

use App\Events\InquiryReceived;
use App\Models\Agency;
use App\Models\NotificationSetting;
use App\Notifications\NewInquiryNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

/** Queued: a slow mail server can never slow down (or fail) a visitor's form submission. */
class SendInquiryNotifications implements ShouldQueue
{
    public function handle(InquiryReceived $event): void
    {
        $inquiry = $event->inquiry;
        $agency = Agency::query()->with('settings')->find($inquiry->agency_id);

        if ($agency === null) {
            return;
        }

        $eventKey = $inquiry->type->value === 'quotation_request' ? 'quotation_requested' : 'inquiry_received';

        // Agency-level setting first, then the platform default (agency_id NULL). Missing = enabled.
        $setting = NotificationSetting::query()->where('event', $eventKey)->where('channel', 'mail')
            ->where(fn ($q) => $q->where('agency_id', $agency->id)->orWhereNull('agency_id'))
            ->orderByRaw('agency_id is null')->first();

        if ($setting && ! $setting->is_enabled) {
            return;
        }

        $recipients = collect($agency->settings?->lead_notification_emails ?? [])
            ->merge($setting?->recipients ?? [])
            ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->map(fn (string $email) => mb_strtolower($email))->unique()->values();

        if ($recipients->isEmpty()) {
            return;
        }

        Notification::route('mail', $recipients->all())->notify(new NewInquiryNotification($inquiry, $agency));
    }
}
