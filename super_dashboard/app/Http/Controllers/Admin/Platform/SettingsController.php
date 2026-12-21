<?php

namespace App\Http\Controllers\Admin\Platform;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Requests\Admin\Platform\UpdateSettingsRequest;
use App\Models\NotificationSetting;
use App\Services\AuditLogger;
use App\Support\Money;
use App\Support\PlatformSettings;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Platform Settings: a handful of platform-wide defaults (platform_settings), the default lead
 * notification behaviour (notification_settings rows without an agency) and a read-only view of
 * how this installation is configured.
 */
class SettingsController extends AdminController
{
    public function edit(): Response
    {
        $this->authorizePermission('settings.manage');

        return Inertia::render('Settings/Edit', [
            'settings' => [
                ...PlatformSettings::all(),
                'notifications' => $this->notifications(),
            ],
            'currencies' => Money::CURRENCIES,
            'events' => collect(NotificationSetting::LEAD_EVENTS)->map(fn (string $label, string $event) => ['event' => $event, 'label' => $label])->values(),
            'environment' => $this->environment(),
        ]);
    }

    public function update(UpdateSettingsRequest $request, AuditLogger $audit): RedirectResponse
    {
        $data = $request->validated();

        $before = [...PlatformSettings::all(), ...$this->flatNotifications()];

        DB::transaction(function () use ($data): void {
            PlatformSettings::setMany([
                'platform_name' => trim(strip_tags($data['platform_name'])),
                'support_email' => $data['support_email'] ?? null,
                'default_currency' => $data['default_currency'],
                'new_sites_demo' => (bool) $data['new_sites_demo'],
            ]);

            foreach (array_keys(NotificationSetting::LEAD_EVENTS) as $event) {
                NotificationSetting::savePlatformDefault(
                    $event,
                    (bool) $data['notifications'][$event]['enabled'],
                    array_values(array_unique($data['notifications'][$event]['recipients'])),
                );
            }
        });

        PlatformSettings::flush();

        $after = [...PlatformSettings::all(), ...$this->flatNotifications()];
        $changes = [];

        foreach ($after as $key => $value) {
            if (($before[$key] ?? null) !== $value) {
                $changes[$key] = ['from' => $before[$key] ?? null, 'to' => $value];
            }
        }

        if ($changes !== []) {
            $audit->record('settings.updated', 'Platform settings updated', null, null, $changes);
        }

        return back()->with('success', $changes === [] ? 'Nothing changed.' : 'Platform settings saved.');
    }

    /** @return array<string, array{enabled: bool, recipients: list<string>}> */
    private function notifications(): array
    {
        $settings = [];

        foreach (array_keys(NotificationSetting::LEAD_EVENTS) as $event) {
            $row = NotificationSetting::platformDefault($event);

            // No row yet = the listener's built-in behaviour: enabled, no extra recipients.
            $settings[$event] = ['enabled' => $row?->is_enabled ?? true, 'recipients' => array_values($row?->recipients ?? [])];
        }

        return $settings;
    }

    /** Notification defaults flattened for the audit diff. @return array<string, mixed> */
    private function flatNotifications(): array
    {
        $flat = [];

        foreach ($this->notifications() as $event => $setting) {
            $flat["$event.enabled"] = $setting['enabled'];
            $flat["$event.recipients"] = implode(', ', $setting['recipients']) ?: null;
        }

        return $flat;
    }

    /**
     * How the installation is configured (read-only; these come from .env / config, not from this screen).
     * Only non-secret values are exposed.
     *
     * @return list<array{group: string, items: list<array{label: string, value: string, hint?: string, mono?: bool}>}>
     */
    private function environment(): array
    {
        $mb = fn (int|float $kb): string => rtrim(rtrim(number_format($kb / 1024, 1), '0'), '.').' MB';
        $queue = (string) config('queue.default');

        return [
            ['group' => 'Domains', 'items' => [
                ['label' => 'Base domain', 'value' => (string) config('tenancy.base_domain'), 'hint' => 'Every website gets <subdomain>.'.config('tenancy.base_domain'), 'mono' => true],
                ['label' => 'Central domains', 'value' => implode(', ', (array) config('tenancy.central_domains')), 'hint' => 'Hosts that serve this dashboard', 'mono' => true],
                ['label' => 'CNAME target', 'value' => (string) config('tenancy.cname_target'), 'hint' => 'Custom domains point here', 'mono' => true],
                ['label' => 'Website URL scheme', 'value' => config('tenancy.scheme').(config('tenancy.port') ? ' (port '.config('tenancy.port').')' : ''), 'mono' => true],
                ['label' => 'Domain verification', 'value' => config('tenancy.domain_verifier') === 'fake' ? 'fake (approves without DNS — development only)' : 'dns (TXT / CNAME lookup)'],
            ]],
            ['group' => 'Storage & uploads', 'items' => [
                ['label' => 'Media disk', 'value' => (string) config('media.disk'), 'mono' => true],
                ['label' => 'Max image upload', 'value' => $mb((int) config('media.max_image_kb'))],
                ['label' => 'Max video upload', 'value' => $mb((int) config('media.max_video_kb'))],
                ['label' => 'PHP upload limit', 'value' => ini_get('upload_max_filesize').' per file · '.ini_get('post_max_size').' per request', 'hint' => 'The lower of the PHP and platform limits applies'],
                ['label' => 'Image variants', 'value' => implode(', ', array_map(fn ($w) => $w.'px', (array) config('media.variant_widths'))).' WebP'],
            ]],
            ['group' => 'Runtime', 'items' => [
                ['label' => 'Environment', 'value' => app()->environment().(config('app.debug') ? ' · debug on' : ''), 'mono' => true],
                ['label' => 'Queue driver', 'value' => $queue, 'hint' => $queue === 'sync' ? 'Jobs run inline during the request' : 'Needs a running queue worker for image variants and e-mails', 'mono' => true],
                ['label' => 'Cache driver', 'value' => (string) config('cache.default'), 'mono' => true],
                ['label' => 'Session driver', 'value' => (string) config('session.driver'), 'mono' => true],
                ['label' => 'Mail transport', 'value' => (string) config('mail.default'), 'hint' => config('mail.default') === 'log' ? 'E-mails are written to the log, not delivered' : 'From '.config('mail.from.address'), 'mono' => true],
                ['label' => 'Versions', 'value' => 'Laravel '.Application::VERSION.' · PHP '.PHP_VERSION],
            ]],
        ];
    }
}
