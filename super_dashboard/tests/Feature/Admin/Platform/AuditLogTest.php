<?php

use App\Http\Controllers\Admin\Platform\AuditLogController;
use App\Models\Agency;
use App\Models\AuditLog;
use App\Models\User;

function auditEntry(string $action, string $description, ?Agency $agency = null, ?User $user = null, ?array $changes = null, ?string $at = null): AuditLog
{
    return AuditLog::create([
        'user_id' => $user?->id, 'agency_id' => $agency?->id, 'action' => $action, 'description' => $description,
        'changes' => $changes, 'ip_address' => '203.0.113.7', 'user_agent' => 'Pest', 'created_at' => $at ?? now(),
    ]);
}

it('lists audit entries with filters, sorting and the stored changes', function () {
    $admin = superAdmin();
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);
    AuditLog::query()->delete();   // start from a known set

    $a = auditEntry('agency.updated', 'Agency "Royal Horizon Travels" updated', $royal, $admin, ['name' => ['from' => 'Royal', 'to' => 'Royal Horizon Travels']], '2026-03-01 10:00:00');
    $b = auditEntry('domain.added', 'Custom domain www.bluewave.com added', $blue, $admin, null, '2026-03-05 09:00:00');
    $c = auditEntry('settings.updated', 'Platform settings updated', null, null, ['default_currency' => ['from' => 'USD', 'to' => 'EUR']], '2026-03-10 12:00:00');

    $this->actingAs($admin)->get(adminUrl('audit-logs'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Audit/Index')
            ->where('logs.total', 3)
            ->where('logs.data.0.id', $c->id)                              // newest first
            ->where('logs.data.0.user', null)
            ->where('logs.data.0.changes.0', ['field' => 'default_currency', 'from' => 'USD', 'to' => 'EUR'])
            ->where('logs.data.2.agency.name', 'Royal Horizon Travels')
            ->where('logs.data.2.ip_address', '203.0.113.7')
            ->where('groups', fn ($groups) => collect($groups)->pluck('value')->all() === ['agency', 'domain', 'settings'])
            ->has('agencies', 2));

    $ids = fn (string $query) => collect($this->actingAs($admin)->get(adminUrl('audit-logs?'.$query))->assertOk()->inertiaProps('logs.data'))->pluck('id')->all();

    expect($ids('group=domain'))->toBe([$b->id])
        ->and($ids('agency='.$royal->id))->toBe([$a->id])
        ->and($ids('user='.$admin->id))->toBe([$b->id, $a->id])
        ->and($ids('user=system'))->toBe([$c->id])
        ->and($ids('search=BLUEWAVE'))->toBe([$b->id])
        ->and($ids('from=2026-03-02&to=2026-03-09'))->toBe([$b->id])
        ->and($ids('from=2026-03-05'))->toBe([$c->id, $b->id])
        ->and($ids('to=not-a-date'))->toBe([$c->id, $b->id, $a->id])
        ->and($ids('sort=created_at&direction=asc'))->toBe([$a->id, $b->id, $c->id])
        ->and($ids('sort=action&direction=asc'))->toBe([$a->id, $b->id, $c->id]);
});

it('shows restricted admins only the entries of their own agencies', function () {
    $owner = superAdmin();
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);
    AuditLog::query()->delete();

    $mine = auditEntry('agency.updated', 'Royal entry', $royal, $owner);
    $theirs = auditEntry('agency.updated', 'Bluewave entry', $blue, $owner);
    $global = auditEntry('settings.updated', 'Global entry', null, $owner);

    $auditor = restrictedAdmin([$royal], ['audit.view']);

    $this->actingAs($auditor)->get(adminUrl('audit-logs'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('logs.total', 1)->where('logs.data.0.id', $mine->id)->has('agencies', 1)
            ->where('groups', fn ($groups) => collect($groups)->pluck('value')->all() === ['agency']));

    // Asking for another agency (or for global entries) explicitly yields nothing.
    $this->actingAs($auditor)->get(adminUrl('audit-logs?agency='.$blue->id))->assertOk()->assertInertia(fn ($page) => $page->where('logs.total', 0));
    $this->actingAs($auditor)->get(adminUrl('audit-logs?group=settings'))->assertOk()->assertInertia(fn ($page) => $page->where('logs.total', 0));

    $csv = $this->actingAs($auditor)->get(adminUrl('audit-logs/export'))->assertOk()->streamedContent();
    expect($csv)->toContain('Royal entry')->not->toContain('Bluewave entry')->not->toContain('Global entry');

    expect($this->actingAs($owner)->get(adminUrl('audit-logs/export'))->streamedContent())
        ->toContain('Royal entry')->toContain('Bluewave entry')->toContain('Global entry');
});

it('exports the filtered set as CSV that cannot inject spreadsheet formulas', function () {
    $admin = superAdmin();
    $royal = makeAgency(['name' => '=HYPERLINK("http://evil.test","Royal")']);
    AuditLog::query()->delete();

    auditEntry('agency.updated', '=cmd|\' /C calc\'!A0', $royal, $admin, ['name' => ['from' => '+1+1', 'to' => '@SUM(A1)']]);
    auditEntry('domain.added', 'Harmless "quoted" entry, with a comma', $royal, $admin);
    auditEntry('settings.updated', 'Filtered out', null, $admin);

    $response = $this->actingAs($admin)->get(adminUrl('audit-logs/export?agency='.$royal->id));
    $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    expect($response->headers->get('content-disposition'))->toContain('attachment')->toContain('audit-log-');

    $rows = array_map(fn ($line) => str_getcsv($line, ',', '"', ''), array_filter(explode("\n", preg_replace('/^\xEF\xBB\xBF/', '', $response->streamedContent()))));

    expect($rows)->toHaveCount(3)
        ->and($rows[0])->toBe(['When (UTC)', 'User', 'User e-mail', 'Agency', 'Action', 'Description', 'Changes', 'IP address']);

    $dangerous = collect($rows)->firstWhere(4, 'agency.updated');
    $harmless = collect($rows)->firstWhere(4, 'domain.added');

    // No cell starts with a formula trigger.
    foreach (array_slice($rows, 1) as $row) {
        foreach ($row as $cell) {
            expect($cell)->not->toMatch('/^[=+\-@\t\r]/');
        }
    }

    expect($dangerous[3])->toBe("'=HYPERLINK(\"http://evil.test\",\"Royal\")")
        ->and($dangerous[5])->toBe("'=cmd|' /C calc'!A0")
        ->and($dangerous[6])->toBe('name: +1+1 → @SUM(A1)')
        ->and($harmless[5])->toBe('Harmless "quoted" entry, with a comma')
        ->and(collect($rows)->pluck(5))->not->toContain('Filtered out');

    expect(AuditLogController::safeCell('-2+3'))->toBe("'-2+3")
        ->and(AuditLogController::safeCell("\t=1"))->toBe("'\t=1")
        ->and(AuditLogController::safeCell('  =1'))->toBe("'  =1")
        ->and(AuditLogController::safeCell('plain text'))->toBe('plain text')
        ->and(AuditLogController::safeCell(null))->toBe('');
});

it('is read-only: there are no routes that change audit entries', function () {
    $admin = superAdmin();
    $entry = auditEntry('agency.updated', 'Immutable', null, $admin);

    $this->actingAs($admin)->delete(adminUrl('audit-logs/'.$entry->id))->assertStatus(404);
    $this->actingAs($admin)->post(adminUrl('audit-logs'))->assertStatus(405);

    expect(AuditLog::find($entry->id))->not->toBeNull();
});
