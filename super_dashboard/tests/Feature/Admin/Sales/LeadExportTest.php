<?php

use App\Enums\LeadStatus;
use App\Models\AuditLog;

require_once __DIR__.'/SalesTestHelpers.php';

/** @return array{0: string, 1: list<list<string>>} raw body + parsed rows (BOM stripped) */
function exportLeads(string $query = ''): array
{
    $response = test()->get(adminUrl('leads/export'.$query))->assertOk();

    expect($response->headers->get('content-type'))->toContain('text/csv')
        ->and($response->headers->get('content-disposition'))->toContain('attachment')->toContain('.csv');

    $body = $response->streamedContent();
    $lines = array_values(array_filter(explode("\n", substr($body, 3)), fn ($line) => $line !== ''));

    return [$body, array_map(fn ($line) => str_getcsv($line, ',', '"', ''), $lines)];
}

it('exports leads as a UTF-8 CSV with a BOM, a header row and one row per lead', function () {
    [$alpha, $beta] = salesAgencies();
    $admin = superAdmin();
    salesLead($alpha, ['name' => 'Zoë Müller', 'email' => 'zoe@example.com', 'status' => LeadStatus::Contacted, 'assigned_to' => $admin->id, 'budget' => '€3,000 "flexible"']);
    salesLead($beta, ['name' => 'Carla Cruz', 'email' => 'carla@example.com']);

    $this->actingAs($admin);
    [$body, $rows] = exportLeads();

    expect(substr($body, 0, 3))->toBe("\xEF\xBB\xBF")
        ->and($rows)->toHaveCount(3)
        ->and($rows[0])->toBe(App\Actions\Leads\ExportLeadsCsv::HEADINGS);

    $row = array_combine($rows[0], $rows[1]);

    expect($row['Name'])->toBe('Zoë Müller')
        ->and($row['Agency'])->toBe('Alpha Travel')
        ->and($row['Email'])->toBe('zoe@example.com')
        ->and($row['Status'])->toBe('Contacted')
        ->and($row['Assigned to'])->toBe($admin->name)
        ->and($row['Budget'])->toBe('€3,000 "flexible"')
        ->and($row['Travel date'])->toBe('2027-03-10')
        ->and($row['Adults'])->toBe('2')
        ->and($rows[2][2])->toBe('Carla Cruz');

    expect(AuditLog::where('action', 'leads.exported')->where('user_id', $admin->id)->where('description', 'like', '2 leads%')->exists())->toBeTrue();
});

it('neutralises spreadsheet formulas in exported cells', function () {
    [$alpha] = salesAgencies();
    salesLead($alpha, ['name' => '=HYPERLINK("http://evil.example","Click")', 'email' => null, 'phone' => '+44 20 7946 0000', 'budget' => '@SUM(1+1)', 'destination' => '-2+3']);

    $this->actingAs(superAdmin());
    [, $rows] = exportLeads();
    $row = array_combine($rows[0], $rows[1]);

    expect($row['Name'])->toBe('\'=HYPERLINK("http://evil.example","Click")')
        ->and($row['Phone'])->toBe("'+44 20 7946 0000")
        ->and($row['Budget'])->toBe("'@SUM(1+1)")
        ->and($row['Destination'])->toBe("'-2+3")
        ->and($row['Email'])->toBe('');

    expect(App\Actions\Leads\ExportLeadsCsv::cell("\tcmd"))->toBe("'\tcmd")
        ->and(App\Actions\Leads\ExportLeadsCsv::cell('Plain text'))->toBe('Plain text')
        ->and(App\Actions\Leads\ExportLeadsCsv::cell(42))->toBe('42');
});

it('honours the active filters in the export', function () {
    [$alpha, $beta] = salesAgencies();
    salesLead($alpha, ['name' => 'Alice Adams', 'email' => 'alice@example.com', 'status' => LeadStatus::Converted]);
    salesLead($alpha, ['name' => 'Bob Brown', 'email' => 'bob@example.com']);
    salesLead($beta, ['name' => 'Carla Cruz', 'email' => 'carla@example.com', 'status' => LeadStatus::Converted]);

    $this->actingAs(superAdmin());

    $names = fn (string $query) => array_column(array_slice(exportLeads($query)[1], 1), 2);

    expect($names('?status=converted'))->toBe(['Alice Adams', 'Carla Cruz'])
        ->and($names('?status=converted&agency='.$alpha->id))->toBe(['Alice Adams'])
        ->and($names('?search=bob'))->toBe(['Bob Brown'])
        ->and($names('?assignee=unassigned&agency='.$beta->id))->toBe(['Carla Cruz'])
        ->and($names('?from='.now()->addDay()->toDateString()))->toBe([]);
});

it('exports only the leads of agencies the user is assigned to', function () {
    [$alpha, $beta] = salesAgencies();
    salesLead($alpha, ['name' => 'Alice Adams', 'email' => 'alice@example.com']);
    salesLead($beta, ['name' => 'Carla Cruz', 'email' => 'carla@example.com']);

    $this->actingAs(restrictedAdmin([$alpha]));

    [$body, $rows] = exportLeads();
    expect($rows)->toHaveCount(2)->and($body)->toContain('Alice Adams')->not->toContain('Carla Cruz')->not->toContain('Beta Tours');

    // Asking for the other agency explicitly yields no rows – never its leads.
    [$body, $rows] = exportLeads('?agency='.$beta->id);
    expect($rows)->toHaveCount(1)->and($body)->not->toContain('Carla Cruz');
});

it('requires the export permission', function () {
    [$alpha] = salesAgencies();
    salesLead($alpha);

    $this->actingAs(restrictedAdmin([$alpha], ['leads.view', 'leads.manage']))->get(adminUrl('leads/export'))->assertForbidden();
    $this->actingAs(restrictedAdmin([$alpha], ['leads.view', 'leads.export']))->get(adminUrl('leads/export'))->assertOk();
});
