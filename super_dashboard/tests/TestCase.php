<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Storage;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Blade pages render without a Vite manifest / dev server.
        $this->withoutVite();

        // Uploads and generated variants never touch real storage.
        Storage::fake('public');
        config(['media.disk' => 'public']);
    }
}
