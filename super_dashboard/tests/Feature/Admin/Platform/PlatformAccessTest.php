<?php

use App\Models\MediaAsset;
use App\Models\User;

/*
 | Server-side authorisation of every Platform module: a restricted admin without the
 | module's permission gets 403 – for pages and for every write endpoint.
 */

it('blocks Platform modules the admin has no permission for', function () {
    $agency = makeAgency();
    $other = restrictedAdmin();
    $user = restrictedAdmin([$agency], ['agencies.view']);
    $domain = $agency->domains()->sole();
    $asset = MediaAsset::create(['agency_id' => $agency->id, 'disk' => 'public', 'path' => 'media/x.jpg', 'filename' => 'x.jpg', 'mime_type' => 'image/jpeg', 'kind' => 'image', 'folder' => 'general']);

    $requests = [
        ['get', 'media'], ['get', "media/{$asset->id}"], ['put', "media/{$asset->id}"], ['post', "media/{$asset->id}/crop"],
        ['post', "media/{$asset->id}/replace"], ['delete', "media/{$asset->id}"], ['post', 'media/bulk-delete'],
        ['get', 'domains'], ['get', "agencies/{$agency->id}/domains"], ['post', "agencies/{$agency->id}/domains"],
        ['put', "agencies/{$agency->id}/subdomain"], ['post', "agencies/{$agency->id}/domains/{$domain->id}/verify"],
        ['post', "agencies/{$agency->id}/domains/{$domain->id}/primary"], ['post', "agencies/{$agency->id}/domains/{$domain->id}/https"],
        ['patch', "agencies/{$agency->id}/domains/{$domain->id}/status"], ['delete', "agencies/{$agency->id}/domains/{$domain->id}"],
        ['get', 'analytics'],
        ['get', 'users'], ['get', 'users/create'], ['post', 'users'], ['get', "users/{$other->id}/edit"], ['put', "users/{$other->id}"],
        ['patch', "users/{$other->id}/status"], ['delete', "users/{$other->id}"],
        ['get', 'settings'], ['put', 'settings'],
        ['get', 'audit-logs'], ['get', 'audit-logs/export'],
    ];

    foreach ($requests as [$method, $path]) {
        $response = $this->actingAs($user)->{$method}(adminUrl($path));
        expect($response->status())->toBe(403, strtoupper($method)." /admin/$path should be forbidden");
    }

    expect(User::find($other->id))->not->toBeNull()
        ->and(MediaAsset::find($asset->id))->not->toBeNull()
        ->and($agency->domains()->count())->toBe(1);

    // Their own profile is always available.
    $this->actingAs($user)->get(adminUrl('profile'))->assertOk();
});

it('applies the Admin role defaults: media and analytics yes, domains / users / settings / audit no', function () {
    $agency = makeAgency();
    $admin = restrictedAdmin([$agency]);

    $this->actingAs($admin)->get(adminUrl('media'))->assertOk();
    $this->actingAs($admin)->get(adminUrl('analytics'))->assertOk();

    foreach (['domains', "agencies/{$agency->id}/domains", 'users', 'settings', 'audit-logs'] as $path) {
        $this->actingAs($admin)->get(adminUrl($path))->assertForbidden();
    }
});

it('requires a signed-in user for every Platform page', function () {
    foreach (['media', 'domains', 'analytics', 'users', 'settings', 'audit-logs', 'profile'] as $path) {
        $this->get(adminUrl($path))->assertRedirect('http://localhost/login');
    }
});
