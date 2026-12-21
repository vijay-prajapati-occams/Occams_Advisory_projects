<?php

use App\Enums\LeadStatus;
use App\Models\AuditLog;
use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

require_once __DIR__.'/SalesTestHelpers.php';

it('lists leads with search, filters, sorting and per-status counts', function () {
    [$alpha, $beta] = salesAgencies();
    $admin = superAdmin();

    $new = salesLead($alpha, ['name' => 'Alice Adams', 'email' => 'alice@example.com', 'phone' => '+1 555 0101']);
    $contacted = salesLead($alpha, ['name' => 'Bob Brown', 'email' => 'bob@example.com', 'status' => LeadStatus::Contacted, 'assigned_to' => $admin->id]);
    $other = salesLead($beta, ['name' => 'Carla Cruz', 'email' => 'carla@example.com', 'phone' => '+34 600 000 111']);
    $other->forceFill(['created_at' => now()->subDays(30)])->save();

    $this->actingAs($admin);

    $this->get(adminUrl('leads'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Leads/Index')
        ->has('leads.data', 3)
        ->where('counts.new', 2)->where('counts.contacted', 1)
        ->has('statuses', 6)
        ->where('board', null));

    $this->get(adminUrl('leads?search=ALICE'))->assertInertia(fn (Assert $page) => $page->has('leads.data', 1)->where('leads.data.0.id', $new->id));
    $this->get(adminUrl('leads?search=bob@example'))->assertInertia(fn (Assert $page) => $page->has('leads.data', 1)->where('leads.data.0.id', $contacted->id));
    $this->get(adminUrl('leads?search=600+000'))->assertInertia(fn (Assert $page) => $page->has('leads.data', 1)->where('leads.data.0.id', $other->id));

    $this->get(adminUrl('leads?status=contacted'))->assertInertia(fn (Assert $page) => $page
        ->has('leads.data', 1)->where('leads.data.0.status', 'contacted')
        ->where('counts.new', 2));   // tab counters ignore the active status

    $this->get(adminUrl('leads?agency='.$beta->id))->assertInertia(fn (Assert $page) => $page
        ->has('leads.data', 1)->where('leads.data.0.agency.name', 'Beta Tours')->where('counts.new', 1));

    $this->get(adminUrl('leads?assignee=unassigned'))->assertInertia(fn (Assert $page) => $page->has('leads.data', 2));
    $this->get(adminUrl('leads?assignee='.$admin->id))->assertInertia(fn (Assert $page) => $page
        ->has('leads.data', 1)->where('leads.data.0.assignee.id', $admin->id));

    $this->get(adminUrl('leads?from='.now()->subDay()->toDateString()))->assertInertia(fn (Assert $page) => $page->has('leads.data', 2));
    $this->get(adminUrl('leads?to='.now()->subDays(10)->toDateString()))->assertInertia(fn (Assert $page) => $page->has('leads.data', 1));

    $this->get(adminUrl('leads?sort=name&direction=desc'))->assertInertia(fn (Assert $page) => $page
        ->where('leads.data.0.name', 'Carla Cruz')->where('leads.data.2.name', 'Alice Adams'));

    // An injected sort column falls back to the default order instead of reaching SQL.
    $this->get(adminUrl('leads?sort=password;drop'))->assertOk();

    $this->get(adminUrl('leads?view=board'))->assertInertia(fn (Assert $page) => $page
        ->has('board', 6)->where('board.0.status', 'new')->has('board.0.leads', 2)->has('board.1.leads', 1));
});

it('shows the lead detail page with contact links, inquiries, quotations and history', function () {
    [$alpha] = salesAgencies();
    $lead = salesLead($alpha, ['whatsapp' => '+44 7700 900123']);
    salesInquiry($alpha, ['message' => 'First message'], $lead);
    $lead->recordActivity('created', 'Lead created from a website inquiry');

    $this->actingAs(superAdmin())->get(adminUrl("leads/{$lead->id}"))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Leads/Show')
        ->where('lead.name', 'Jane Traveller')
        ->where('lead.email', 'jane@example.com')
        ->where('lead.whatsapp_link', 'https://wa.me/447700900123')
        ->where('lead.travel_date', '2027-03-10')
        ->where('agency.name', 'Alpha Travel')
        ->has('inquiries', 1)->where('inquiries.0.message', 'First message')
        ->has('activities', 1)->where('activities.0.type', 'created')
        ->has('quotations', 0)
        ->where('can.manage', true)->where('can.quote', true));
});

it('changes the status and records the change in the history and audit log', function () {
    [$alpha] = salesAgencies();
    $lead = salesLead($alpha);
    $admin = superAdmin();

    $this->actingAs($admin)->patch(adminUrl("leads/{$lead->id}/status"), ['status' => 'contacted'])->assertRedirect()->assertSessionHas('success');

    $lead->refresh();
    $activity = $lead->activities()->first();

    expect($lead->status)->toBe(LeadStatus::Contacted)
        ->and($lead->last_activity_at)->not->toBeNull()
        ->and($activity->type)->toBe('status_changed')
        ->and($activity->description)->toBe('Status changed from New to Contacted')
        ->and($activity->meta)->toMatchArray(['from' => 'new', 'to' => 'contacted'])
        ->and($activity->user_id)->toBe($admin->id)
        ->and(AuditLog::where('action', 'lead.status_changed')->where('subject_id', $lead->id)->where('agency_id', $alpha->id)->exists())->toBeTrue();

    // Same status again: nothing new is recorded.
    $this->patch(adminUrl("leads/{$lead->id}/status"), ['status' => 'contacted'])->assertRedirect();
    expect($lead->activities()->count())->toBe(1);

    $this->patch(adminUrl("leads/{$lead->id}/status"), ['status' => 'nonsense'])->assertSessionHasErrors('status');

    foreach (['quotation_sent', 'follow_up', 'converted', 'closed', 'new'] as $status) {
        $this->patch(adminUrl("leads/{$lead->id}/status"), ['status' => $status])->assertSessionHasNoErrors();
    }

    expect($lead->fresh()->status)->toBe(LeadStatus::New)->and($lead->activities()->count())->toBe(6);
});

it('assigns a lead only to active users who can work on its agency', function () {
    [$alpha, $beta] = salesAgencies();
    $lead = salesLead($alpha);
    $admin = superAdmin();

    $manager = restrictedAdmin([$alpha]);                                   // Admin role → leads.manage
    $outsider = restrictedAdmin([$beta]);                                    // manages leads, but of another agency
    $viewer = restrictedAdmin([$alpha], ['leads.view']);                     // same agency, cannot manage leads
    $inactive = restrictedAdmin([$alpha]);
    $inactive->forceFill(['is_active' => false])->save();
    $direct = restrictedAdmin([$alpha], ['leads.view', 'leads.manage']);     // direct grant, no role

    $this->actingAs($admin);

    // The picker offers exactly the eligible people: every active Super Admin + managers of THIS agency.
    $superAdmins = User::whereHas('roles', fn ($q) => $q->where('slug', 'super_admin'))->pluck('id');

    $this->get(adminUrl("leads/{$lead->id}"))->assertInertia(fn (Assert $page) => $page
        ->where('assignees', fn ($assignees) => collect($assignees)->pluck('value')->sort()->values()->all()
            === $superAdmins->merge([$manager->id, $direct->id])->sort()->values()->all()));

    expect($superAdmins)->toContain($admin->id)->not->toContain($manager->id);

    $this->patch(adminUrl("leads/{$lead->id}/assign"), ['assigned_to' => $manager->id])->assertRedirect()->assertSessionHasNoErrors();

    $lead->refresh();
    $activity = $lead->activities()->first();

    expect($lead->assigned_to)->toBe($manager->id)
        ->and($activity->type)->toBe('assigned')
        ->and($activity->description)->toBe("Assigned to {$manager->name}")
        ->and(AuditLog::where('action', 'lead.assigned')->where('subject_id', $lead->id)->exists())->toBeTrue();

    foreach ([$outsider, $viewer, $inactive] as $user) {
        $this->patch(adminUrl("leads/{$lead->id}/assign"), ['assigned_to' => $user->id])->assertSessionHasErrors('assigned_to');
    }
    $this->patch(adminUrl("leads/{$lead->id}/assign"), ['assigned_to' => 999999])->assertSessionHasErrors('assigned_to');

    expect($lead->fresh()->assigned_to)->toBe($manager->id);

    $this->patch(adminUrl("leads/{$lead->id}/assign"), ['assigned_to' => $direct->id])->assertSessionHasNoErrors();
    expect($lead->fresh()->assigned_to)->toBe($direct->id);

    $this->patch(adminUrl("leads/{$lead->id}/assign"), ['assigned_to' => null])->assertSessionHasNoErrors();
    expect($lead->fresh()->assigned_to)->toBeNull()
        ->and($lead->activities()->where('type', 'assigned')->count())->toBe(3);
});

it('adds internal notes and lets only the author delete them', function () {
    [$alpha] = salesAgencies();
    $lead = salesLead($alpha);
    $author = restrictedAdmin([$alpha]);
    $colleague = restrictedAdmin([$alpha]);

    $this->actingAs($author)->post(adminUrl("leads/{$lead->id}/notes"), ['body' => "Called the customer.\n<script>alert(1)</script>Prefers a sea view."])
        ->assertRedirect()->assertSessionHasNoErrors();

    $note = LeadNote::firstOrFail();

    expect($note->user_id)->toBe($author->id)
        ->and($note->agency_id)->toBe($alpha->id)
        ->and($note->body)->not->toContain('<script>')
        ->and($lead->activities()->first()->type)->toBe('note_added')
        ->and(AuditLog::where('action', 'lead.note_added')->exists())->toBeTrue();

    $this->get(adminUrl("leads/{$lead->id}"))->assertInertia(fn (Assert $page) => $page
        ->has('notes', 1)->where('notes.0.author', $author->name)->where('notes.0.can_delete', true));

    $this->post(adminUrl("leads/{$lead->id}/notes"), ['body' => '   '])->assertSessionHasErrors('body');

    // A colleague sees the note but cannot delete it – not even a Super Admin can.
    $this->actingAs($colleague)->get(adminUrl("leads/{$lead->id}"))->assertInertia(fn (Assert $page) => $page->where('notes.0.can_delete', false));
    $this->actingAs($colleague)->delete(adminUrl("leads/{$lead->id}/notes/{$note->id}"))->assertForbidden();
    $this->actingAs(superAdmin())->delete(adminUrl("leads/{$lead->id}/notes/{$note->id}"))->assertForbidden();

    // A note id from another lead never resolves under this lead.
    $otherLead = salesLead($alpha, ['email' => 'other@example.com']);
    $this->actingAs($author)->delete(adminUrl("leads/{$otherLead->id}/notes/{$note->id}"))->assertNotFound();

    $this->actingAs($author)->delete(adminUrl("leads/{$lead->id}/notes/{$note->id}"))->assertRedirect();
    expect(LeadNote::count())->toBe(0)
        ->and($lead->activities()->pluck('type')->all())->toContain('note_added', 'note_deleted');
});

it('keeps the full history in order, including website inquiries', function () {
    [$alpha] = salesAgencies();
    $admin = superAdmin();

    // A real website submission creates the lead with its first two history entries.
    $inquiry = app(App\Actions\Leads\SubmitInquiry::class)->handle($alpha, [
        'name' => 'Web Visitor', 'email' => 'visitor@example.com', 'message' => 'Do you have family rooms?',
    ]);
    $lead = Lead::findOrFail($inquiry->lead_id);

    $this->actingAs($admin);
    $this->patch(adminUrl("leads/{$lead->id}/status"), ['status' => 'contacted']);
    $this->patch(adminUrl("leads/{$lead->id}/assign"), ['assigned_to' => $admin->id]);
    $this->post(adminUrl("leads/{$lead->id}/notes"), ['body' => 'Left a voicemail.']);

    $this->get(adminUrl("leads/{$lead->id}"))->assertInertia(fn (Assert $page) => $page
        ->where('activities', fn ($activities) => collect($activities)->pluck('type')->all()
            === ['note_added', 'assigned', 'status_changed', 'inquiry_received', 'created'])
        ->where('activities.2.user', $admin->name)
        ->where('activities.4.user', null));
});

it('bulk-changes status and bulk-assigns leads', function () {
    [$alpha, $beta] = salesAgencies();
    $a1 = salesLead($alpha);
    $a2 = salesLead($alpha, ['email' => 'two@example.com']);
    $b1 = salesLead($beta, ['email' => 'three@example.com']);
    $manager = restrictedAdmin([$alpha]);

    $this->actingAs(superAdmin());

    $this->post(adminUrl('leads/bulk'), ['action' => 'status', 'ids' => [$a1->id, $a2->id], 'status' => 'follow_up'])->assertRedirect()->assertSessionHas('success');
    expect(Lead::where('status', 'follow_up')->count())->toBe(2)
        ->and($a1->activities()->where('type', 'status_changed')->count())->toBe(1);

    // The assignee has no access to Beta Tours: that lead is skipped, the others are assigned.
    $this->post(adminUrl('leads/bulk'), ['action' => 'assign', 'ids' => [$a1->id, $a2->id, $b1->id], 'assigned_to' => $manager->id])
        ->assertRedirect()->assertSessionHas('error');

    expect($a1->fresh()->assigned_to)->toBe($manager->id)
        ->and($a2->fresh()->assigned_to)->toBe($manager->id)
        ->and($b1->fresh()->assigned_to)->toBeNull();

    $this->post(adminUrl('leads/bulk'), ['action' => 'assign', 'ids' => [$a1->id], 'assigned_to' => null])->assertSessionHas('success');
    expect($a1->fresh()->assigned_to)->toBeNull();

    $this->post(adminUrl('leads/bulk'), ['action' => 'status', 'ids' => [$a1->id]])->assertSessionHasErrors('status');
    $this->post(adminUrl('leads/bulk'), ['action' => 'status', 'ids' => [], 'status' => 'new'])->assertSessionHasErrors('ids');
});
