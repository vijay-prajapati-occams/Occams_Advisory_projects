<?php

use App\Models\Agency;
use App\Models\AuditLog;
use App\Models\MediaAsset;
use App\Services\Media\MediaLibrary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** A real raster upload through the media service (variants are generated because the test queue is sync). */
function platformAsset(?Agency $agency = null, array $meta = [], int $width = 1200, int $height = 800): MediaAsset
{
    return app(MediaLibrary::class)
        ->storeUpload(UploadedFile::fake()->image('beach-sunset.jpg', $width, $height), $meta, $agency?->id)
        ->fresh();
}

it('lists the library with totals, scope and usage filters', function () {
    $admin = superAdmin();
    $agency = makeAgency();

    $shared = platformAsset(null, ['folder' => 'stock', 'title' => 'Shared Beach']);
    $own = platformAsset($agency, ['folder' => 'gallery', 'title' => 'Agency Pool']);
    $agency->branding->update(['logo_media_id' => $own->id]);

    // Wizard holding files never show up in the library.
    platformAsset(null, ['folder' => MediaAsset::WIZARD_FOLDER, 'title' => 'Wizard Holding File']);

    $this->actingAs($admin)->get(adminUrl('media'))->assertOk()
        ->assertInertia(fn ($page) => $page->component('Media/Index')
            ->where('assets.total', MediaAsset::where('folder', '!=', MediaAsset::WIZARD_FOLDER)->count())
            ->where('totals.files', MediaAsset::where('folder', '!=', MediaAsset::WIZARD_FOLDER)->count())
            ->where('totals.bytes', (int) MediaAsset::where('folder', '!=', MediaAsset::WIZARD_FOLDER)->sum('size'))
            ->where('can.manage_shared', true)
            ->has('folders'));

    $ids = fn (string $query) => collect($this->actingAs($admin)->get(adminUrl('media?'.$query))->assertOk()->inertiaProps('assets.data'))->pluck('id')->all();

    expect($ids('scope=shared&folder=stock'))->toBe([$shared->id])
        ->and($ids('scope='.$agency->id.'&folder=gallery'))->toBe([$own->id])
        ->and($ids('search=agency+pool'))->toBe([$own->id])
        ->and($ids('usage=used&folder=gallery'))->toBe([$own->id])
        ->and($ids('usage=unused&folder=gallery'))->toBe([])
        ->and($ids('usage=unused&folder=stock'))->toBe([$shared->id])
        ->and($ids('search=wizard+holding'))->toBe([]);
});

it('updates alt text, title, caption, credit, tags and folder', function () {
    $admin = superAdmin();
    $agency = makeAgency();
    $asset = platformAsset($agency);
    $version = $agency->fresh()->content_version;

    $this->actingAs($admin)->putJson(adminUrl("media/{$asset->id}"), [
        'title' => 'Sunset <b>over</b> the bay', 'alt_text' => 'Orange sunset over a calm bay', 'caption' => 'Golden hour',
        'credit' => 'Photo: Jane Doe', 'tags' => ['Beach', 'sunset'], 'folder' => 'Gallery/Summer/',
    ])->assertOk()->assertJsonPath('data.alt_text', 'Orange sunset over a calm bay')->assertJsonPath('data.folder', 'gallery/summer');

    $asset->refresh();
    expect($asset->title)->toBe('Sunset over the bay')
        ->and($asset->caption)->toBe('Golden hour')
        ->and($asset->credit)->toBe('Photo: Jane Doe')
        ->and($asset->tags)->toBe(['Beach', 'sunset'])
        ->and($asset->folder)->toBe('gallery/summer')
        ->and($agency->fresh()->content_version)->toBeGreaterThan($version)
        ->and(AuditLog::where('action', 'media.updated')->where('agency_id', $agency->id)->exists())->toBeTrue();

    $this->actingAs($admin)->putJson(adminUrl("media/{$asset->id}"), ['folder' => '../etc', 'alt_text' => str_repeat('a', 501)])
        ->assertStatus(422)->assertJsonValidationErrors(['folder', 'alt_text']);

    $this->actingAs($admin)->putJson(adminUrl("media/{$asset->id}"), ['folder' => MediaAsset::WIZARD_FOLDER])
        ->assertStatus(422)->assertJsonValidationErrors(['folder']);
});

it('crops an image in place and regenerates its variants', function () {
    $admin = superAdmin();
    $asset = platformAsset(null, [], 1200, 800);
    $originalPath = $asset->path;

    expect($asset->variants)->toHaveKeys(['480', '960']);

    $this->actingAs($admin)->postJson(adminUrl("media/{$asset->id}/crop"), ['x' => 100, 'y' => 50, 'width' => 600, 'height' => 400])
        ->assertOk()->assertJsonPath('data.width', 600)->assertJsonPath('data.height', 400);

    $asset->refresh();
    expect($asset->width)->toBe(600)->and($asset->height)->toBe(400)
        ->and($asset->path)->toBe($originalPath)
        ->and(array_keys($asset->variants))->toEqual(['480']);       // never upscaled: 960 no longer fits

    [$w, $h] = getimagesizefromstring(Storage::disk('public')->get($asset->path));
    expect([$w, $h])->toBe([600, 400]);
    Storage::disk('public')->assertExists($asset->variants['480']);

    $this->actingAs($admin)->postJson(adminUrl("media/{$asset->id}/crop"), ['x' => -1, 'y' => 0, 'width' => 0, 'height' => 10])
        ->assertStatus(422)->assertJsonValidationErrors(['x', 'width']);
});

it('replaces the file but keeps the id so references stay intact', function () {
    $admin = superAdmin();
    $agency = makeAgency();
    $asset = platformAsset($agency, ['alt_text' => 'Keep me'], 1200, 800);
    $agency->branding->update(['logo_media_id' => $asset->id]);
    $oldPath = $asset->path;
    $oldVariants = $asset->variants;

    $this->actingAs($admin)->post(adminUrl("media/{$asset->id}/replace"), ['file' => UploadedFile::fake()->image('new-logo.png', 500, 300)], ['Accept' => 'application/json'])
        ->assertOk()->assertJsonPath('data.id', $asset->id)->assertJsonPath('data.width', 500);

    $asset->refresh();
    expect($asset->path)->not->toBe($oldPath)
        ->and($asset->mime_type)->toBe('image/png')
        ->and($asset->original_name)->toBe('new-logo.png')
        ->and($asset->alt_text)->toBe('Keep me')
        ->and($agency->branding->fresh()->logo_media_id)->toBe($asset->id)
        ->and(MediaAsset::count())->toBe(MediaAsset::withTrashed()->count());

    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertMissing(array_values($oldVariants)[0]);
    Storage::disk('public')->assertExists($asset->path);

    // A video cannot replace an image.
    $this->actingAs($admin)->post(adminUrl("media/{$asset->id}/replace"), ['file' => UploadedFile::fake()->create('clip.mp4', 200, 'video/mp4')], ['Accept' => 'application/json'])
        ->assertStatus(422);
});

it('refuses to delete a file that is in use and says where it is used', function () {
    $admin = superAdmin();
    $agency = makeAgency(['name' => 'Royal Horizon Travels']);
    $asset = platformAsset($agency, ['title' => 'Brand Logo']);
    $agency->branding->update(['logo_media_id' => $asset->id]);

    $this->actingAs($admin)->getJson(adminUrl("media/{$asset->id}"))->assertOk()
        ->assertJsonPath('data.usage_count', 1)
        ->assertJsonPath('data.usage.0.label', 'Agency logo')
        ->assertJsonPath('data.usage.0.where', 'Royal Horizon Travels');

    $this->actingAs($admin)->from(adminUrl('media'))->delete(adminUrl("media/{$asset->id}"))
        ->assertRedirect(adminUrl('media'))->assertSessionHas('error', fn ($message) => str_contains($message, 'Agency logo'));

    expect(MediaAsset::find($asset->id))->not->toBeNull();
    Storage::disk('public')->assertExists($asset->path);

    // Once nothing references it any more, it can go – files included.
    $agency->branding->update(['logo_media_id' => null]);

    $this->actingAs($admin)->from(adminUrl('media'))->delete(adminUrl("media/{$asset->id}"))->assertRedirect()->assertSessionHas('success');

    expect(MediaAsset::withTrashed()->find($asset->id))->toBeNull();
    Storage::disk('public')->assertMissing($asset->path);
    Storage::disk('public')->assertMissing(array_values($asset->variants)[0]);
});

it('bulk delete removes unused files and reports the ones in use', function () {
    $admin = superAdmin();
    $agency = makeAgency();
    $used = platformAsset($agency, ['title' => 'Used Logo']);
    $agency->branding->update(['logo_media_id' => $used->id]);
    $free1 = platformAsset($agency);
    $free2 = platformAsset(null);

    $this->actingAs($admin)->from(adminUrl('media'))->post(adminUrl('media/bulk-delete'), ['ids' => [$used->id, $free1->id, $free2->id, 999999]])
        ->assertRedirect()->assertSessionHas('info', fn ($message) => str_contains($message, '2 files deleted') && str_contains($message, 'Used Logo'));

    expect(MediaAsset::whereIn('id', [$free1->id, $free2->id])->count())->toBe(0)
        ->and(MediaAsset::find($used->id))->not->toBeNull();
});

it('keeps agencies isolated: another agency\'s files are invisible and untouchable', function () {
    $royal = makeAgency(['name' => 'Royal Horizon Travels']);
    $blue = makeAgency(['name' => 'Bluewave Holidays']);
    $manager = restrictedAdmin([$royal]);   // Admin role: media.manage, no catalog.manage

    $mine = platformAsset($royal, ['title' => 'Mine']);
    $theirs = platformAsset($blue, ['title' => 'Theirs']);
    $shared = platformAsset(null, ['title' => 'Shared']);

    $listed = collect($this->actingAs($manager)->get(adminUrl('media'))->assertOk()
        ->assertInertia(fn ($page) => $page->where('can.manage_shared', false)->has('agencies', 1))
        ->inertiaProps('assets.data'));

    expect($listed->pluck('id')->all())->toContain($mine->id, $shared->id)->not->toContain($theirs->id)
        ->and($listed->firstWhere('id', $shared->id)['can_edit'])->toBeFalse()
        ->and($listed->firstWhere('id', $mine->id)['can_edit'])->toBeTrue();

    // Filtering on an agency you do not belong to is refused outright.
    $this->actingAs($manager)->get(adminUrl('media?scope='.$blue->id))->assertForbidden();

    // Another agency's asset: 404 on every endpoint, and nothing changes.
    $this->actingAs($manager)->getJson(adminUrl("media/{$theirs->id}"))->assertNotFound();
    $this->actingAs($manager)->putJson(adminUrl("media/{$theirs->id}"), ['folder' => 'general', 'alt_text' => 'hacked'])->assertNotFound();
    $this->actingAs($manager)->postJson(adminUrl("media/{$theirs->id}/crop"), ['x' => 0, 'y' => 0, 'width' => 10, 'height' => 10])->assertNotFound();
    $this->actingAs($manager)->post(adminUrl("media/{$theirs->id}/replace"), ['file' => UploadedFile::fake()->image('x.jpg')], ['Accept' => 'application/json'])->assertNotFound();
    $this->actingAs($manager)->delete(adminUrl("media/{$theirs->id}"))->assertNotFound();
    $this->actingAs($manager)->from(adminUrl('media'))->post(adminUrl('media/bulk-delete'), ['ids' => [$theirs->id, $shared->id]])->assertRedirect();

    expect($theirs->fresh()->alt_text)->toBeNull()
        ->and($theirs->fresh()->width)->toBe(1200)
        ->and(MediaAsset::find($shared->id))->not->toBeNull();

    // Shared library: readable, but read-only without the catalogue permission.
    $this->actingAs($manager)->getJson(adminUrl("media/{$shared->id}"))->assertOk()->assertJsonPath('data.can_edit', false);
    $this->actingAs($manager)->putJson(adminUrl("media/{$shared->id}"), ['folder' => 'general', 'alt_text' => 'nope'])->assertForbidden();
    $this->actingAs($manager)->delete(adminUrl("media/{$shared->id}"))->assertForbidden();

    // Their own agency's files are fully manageable.
    $this->actingAs($manager)->putJson(adminUrl("media/{$mine->id}"), ['folder' => 'general', 'alt_text' => 'Our pool'])->assertOk();
    expect($mine->fresh()->alt_text)->toBe('Our pool');

    // With the catalogue permission the shared library becomes editable.
    $curator = restrictedAdmin([$royal], ['media.manage', 'catalog.manage']);
    $this->actingAs($curator)->putJson(adminUrl("media/{$shared->id}"), ['folder' => 'general', 'alt_text' => 'Curated'])->assertOk();
    expect($shared->fresh()->alt_text)->toBe('Curated');
});
