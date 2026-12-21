<?php

use App\Events\InquiryReceived;
use App\Listeners\SendInquiryNotifications;
use App\Models\AuditLog;
use App\Models\Inquiry;
use App\Models\NotificationSetting;
use App\Models\PlatformSetting;
use App\Notifications\NewInquiryNotification;
use App\Support\PlatformSettings;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;

function settingsPayload(array $overrides = []): array
{
    return array_replace_recursive([
        'platform_name' => 'Voyage Factory',
        'support_email' => 'Support@Example.com',
        'default_currency' => 'EUR',
        'new_sites_demo' => false,
        'notifications' => [
            'inquiry_received' => ['enabled' => true, 'recipients' => ['Sales@Example.com', 'ops@example.com']],
            'quotation_requested' => ['enabled' => false, 'recipients' => []],
        ],
    ], $overrides);
}

it('shows defaults and the environment panel before anything is saved', function () {
    $this->actingAs(superAdmin())->get(adminUrl('settings'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Settings/Edit')
            ->where('settings.platform_name', config('app.name'))
            ->where('settings.support_email', null)
            ->where('settings.default_currency', 'USD')
            ->where('settings.new_sites_demo', true)
            ->where('settings.notifications.inquiry_received', ['enabled' => true, 'recipients' => []])
            ->where('settings.notifications.quotation_requested', ['enabled' => true, 'recipients' => []])
            ->has('currencies', 14)
            ->has('environment', 3)
            ->where('environment.0.items.0.value', 'sites.test')
            ->where('environment.0.items.2.value', config('tenancy.cname_target')));

    expect(PlatformSettings::get('default_currency'))->toBe('USD')
        ->and(PlatformSettings::get('unknown_key', 'fallback'))->toBe('fallback');
});

it('persists platform settings and the default lead notifications', function () {
    $admin = superAdmin();

    $this->actingAs($admin)->from(adminUrl('settings'))->put(adminUrl('settings'), settingsPayload())
        ->assertRedirect(adminUrl('settings'))->assertSessionHasNoErrors()->assertSessionHas('success');

    expect(PlatformSettings::get('platform_name'))->toBe('Voyage Factory')
        ->and(PlatformSettings::get('support_email'))->toBe('support@example.com')
        ->and(PlatformSettings::get('default_currency'))->toBe('EUR')
        ->and(PlatformSettings::get('new_sites_demo'))->toBeFalse()
        ->and(PlatformSetting::count())->toBe(4);

    $inquiry = NotificationSetting::whereNull('agency_id')->where('event', 'inquiry_received')->sole();
    $quote = NotificationSetting::whereNull('agency_id')->where('event', 'quotation_requested')->sole();

    expect($inquiry->is_enabled)->toBeTrue()
        ->and($inquiry->recipients)->toBe(['sales@example.com', 'ops@example.com'])
        ->and($inquiry->channel)->toBe('mail')
        ->and($quote->is_enabled)->toBeFalse()
        ->and($quote->recipients)->toBeNull();

    $log = AuditLog::where('action', 'settings.updated')->sole();
    expect($log->user_id)->toBe($admin->id)
        ->and($log->changes['default_currency'])->toEqual(['from' => 'USD', 'to' => 'EUR'])
        ->and($log->changes['quotation_requested.enabled'])->toEqual(['from' => true, 'to' => false]);

    // Saving again updates the same rows instead of piling up duplicates.
    $this->actingAs($admin)->put(adminUrl('settings'), settingsPayload(['default_currency' => 'GBP', 'notifications' => ['quotation_requested' => ['enabled' => true]]]))->assertSessionHasNoErrors();

    expect(PlatformSettings::get('default_currency'))->toBe('GBP')
        ->and(PlatformSetting::count())->toBe(4)
        ->and(NotificationSetting::whereNull('agency_id')->count())->toBe(2)
        ->and(NotificationSetting::platformDefault('quotation_requested')->is_enabled)->toBeTrue();

    $this->actingAs($admin)->get(adminUrl('settings'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('settings.default_currency', 'GBP')->where('settings.platform_name', 'Voyage Factory')
            ->where('settings.notifications.inquiry_received.recipients', ['sales@example.com', 'ops@example.com']));
});

it('applies the saved notification defaults to incoming inquiries', function () {
    Notification::fake();
    $admin = superAdmin();
    $agency = makeAgency(['email' => null]);

    $this->actingAs($admin)->put(adminUrl('settings'), settingsPayload())->assertSessionHasNoErrors();

    $make = fn (string $type) => Inquiry::create(['agency_id' => $agency->id, 'type' => $type, 'name' => 'Asha', 'email' => 'asha@example.com']);

    // Inquiries: enabled with two extra platform recipients.
    app(SendInquiryNotifications::class)->handle(new InquiryReceived($make('inquiry')));

    Notification::assertSentTo(new AnonymousNotifiable, NewInquiryNotification::class,
        fn ($notification, $channels, $notifiable) => collect($notifiable->routes['mail'])->contains('sales@example.com') && collect($notifiable->routes['mail'])->contains('ops@example.com'));

    // Quotation requests: switched off platform-wide.
    Notification::fake();
    app(SendInquiryNotifications::class)->handle(new InquiryReceived($make('quotation_request')));
    Notification::assertNothingSent();
});

it('validates platform settings', function (array $overrides, string $errorKey) {
    $admin = superAdmin();

    $this->actingAs($admin)->from(adminUrl('settings'))->put(adminUrl('settings'), settingsPayload($overrides))
        ->assertRedirect(adminUrl('settings'))->assertSessionHasErrors($errorKey);

    expect(PlatformSetting::count())->toBe(0)->and(NotificationSetting::count())->toBe(0);
})->with([
    'empty name' => [['platform_name' => ''], 'platform_name'],
    'bad support e-mail' => [['support_email' => 'not-an-email'], 'support_email'],
    'unsupported currency' => [['default_currency' => 'XXX'], 'default_currency'],
    'non-boolean demo flag' => [['new_sites_demo' => 'maybe'], 'new_sites_demo'],
    'invalid recipient' => [['notifications' => ['inquiry_received' => ['recipients' => ['sales@example.com', 'broken@']]]], 'notifications.inquiry_received.recipients.1'],
    'duplicate recipient' => [['notifications' => ['inquiry_received' => ['recipients' => ['sales@example.com', 'SALES@example.com']]]], 'notifications.inquiry_received.recipients.0'],
    'non-boolean toggle' => [['notifications' => ['quotation_requested' => ['enabled' => 'sometimes']]], 'notifications.quotation_requested.enabled'],
]);

it('rejects too many recipients and unknown events', function () {
    $admin = superAdmin();
    $many = array_map(fn ($i) => "person$i@example.com", range(1, 11));

    $payload = settingsPayload();
    $payload['notifications']['inquiry_received']['recipients'] = $many;
    $this->actingAs($admin)->put(adminUrl('settings'), $payload)->assertSessionHasErrors('notifications.inquiry_received.recipients');

    $payload = settingsPayload();
    $payload['notifications']['made_up_event'] = ['enabled' => true, 'recipients' => []];
    $this->actingAs($admin)->put(adminUrl('settings'), $payload)->assertSessionHasErrors('notifications');

    expect(NotificationSetting::count())->toBe(0);
});
