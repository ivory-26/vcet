<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SessionCookieConfigurationTest extends TestCase
{
    #[Test]
    public function it_defaults_to_secure_cross_site_cookies_for_https_frontend_and_api_origins(): void
    {
        $config = $this->loadSessionConfig([
            'APP_URL' => 'https://vcet-api.onrender.com',
            'FRONTEND_URL' => 'https://vcet-edu-in.vercel.app',
            'SESSION_DOMAIN' => '',
            'SESSION_SECURE_COOKIE' => null,
            'SESSION_SAME_SITE' => null,
            'SESSION_PARTITIONED_COOKIE' => null,
        ]);

        $this->assertTrue($config['secure']);
        $this->assertSame('none', $config['same_site']);
        $this->assertTrue($config['partitioned']);
        $this->assertNull($config['domain']);
    }

    #[Test]
    public function it_keeps_lax_cookies_for_local_development_defaults(): void
    {
        $config = $this->loadSessionConfig([
            'APP_URL' => 'http://localhost:8000',
            'FRONTEND_URL' => 'http://localhost:3000',
            'SESSION_DOMAIN' => 'localhost',
            'SESSION_SECURE_COOKIE' => null,
            'SESSION_SAME_SITE' => null,
            'SESSION_PARTITIONED_COOKIE' => null,
        ]);

        $this->assertFalse($config['secure']);
        $this->assertSame('lax', $config['same_site']);
        $this->assertFalse($config['partitioned']);
        $this->assertSame('localhost', $config['domain']);
    }

    #[Test]
    public function explicit_session_cookie_overrides_are_respected(): void
    {
        $config = $this->loadSessionConfig([
            'APP_URL' => 'https://vcet-api.onrender.com',
            'FRONTEND_URL' => 'https://vcet-edu-in.vercel.app',
            'SESSION_DOMAIN' => '',
            'SESSION_SECURE_COOKIE' => 'false',
            'SESSION_SAME_SITE' => 'lax',
            'SESSION_PARTITIONED_COOKIE' => 'false',
        ]);

        $this->assertFalse($config['secure']);
        $this->assertSame('lax', $config['same_site']);
        $this->assertFalse($config['partitioned']);
    }

    /**
     * @param  array<string, string|null>  $overrides
     * @return array<string, mixed>
     */
    private function loadSessionConfig(array $overrides): array
    {
        $environmentNames = [
            'APP_URL',
            'FRONTEND_URL',
            'SESSION_DOMAIN',
            'SESSION_SECURE_COOKIE',
            'SESSION_SAME_SITE',
            'SESSION_PARTITIONED_COOKIE',
        ];

        $originalValues = [];

        foreach ($environmentNames as $name) {
            $originalValues[$name] = getenv($name);
        }

        try {
            foreach ($overrides as $name => $value) {
                $this->setEnvironmentVariable($name, $value);
            }

            return require base_path('config/session.php');
        } finally {
            foreach ($environmentNames as $name) {
                $this->restoreEnvironmentVariable($name, $originalValues[$name]);
            }
        }
    }

    private function setEnvironmentVariable(string $name, ?string $value): void
    {
        if ($value === null) {
            putenv($name);
            unset($_ENV[$name], $_SERVER[$name]);

            return;
        }

        putenv("{$name}={$value}");
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }

    private function restoreEnvironmentVariable(string $name, string|false $value): void
    {
        if ($value === false) {
            putenv($name);
            unset($_ENV[$name], $_SERVER[$name]);

            return;
        }

        putenv("{$name}={$value}");
        $_ENV[$name] = $value;
        $_SERVER[$name] = $value;
    }
}
