<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\File;

abstract class TestCase extends BaseTestCase
{
    protected ?string $temporaryPublicPath = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->temporaryPublicPath = storage_path('framework/testing/public/'.uniqid('test_', true));
        File::ensureDirectoryExists($this->temporaryPublicPath);
        File::ensureDirectoryExists($this->temporaryPublicPath.DIRECTORY_SEPARATOR.'images');
        File::ensureDirectoryExists($this->temporaryPublicPath.DIRECTORY_SEPARATOR.'pdfs');

        $this->app->usePublicPath($this->temporaryPublicPath);
    }

    protected function tearDown(): void
    {
        if (is_string($this->temporaryPublicPath) && File::isDirectory($this->temporaryPublicPath)) {
            File::deleteDirectory($this->temporaryPublicPath);
        }

        parent::tearDown();
    }
}
