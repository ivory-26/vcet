<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProjectUploads
{
    private const IMAGE_BASE_PATH = '/images/';

    private const PDF_BASE_PATH = '/pdfs/';

    public static function directory(?string $storedName = null): string
    {
        return public_path(self::directoryName($storedName));
    }

    public static function ensureDirectoryExists(?string $storedName = null): void
    {
        File::ensureDirectoryExists(self::directory($storedName));
    }

    public static function store(UploadedFile $file, ?string $preferredName = null): string
    {
        $storedName = self::uniqueFileName(
            $preferredName ?: $file->getClientOriginalName(),
            $file->getClientOriginalExtension()
        );

        self::ensureDirectoryExists($storedName);
        $file->move(self::directory($storedName), $storedName);

        return $storedName;
    }

    public static function put(string $storedName, string $contents): string
    {
        $normalized = self::normalizeFileName($storedName);

        if (! $normalized) {
            throw new \InvalidArgumentException('A valid file name is required.');
        }

        self::ensureDirectoryExists($normalized);

        $path = self::path($normalized);

        if (! $path) {
            throw new \RuntimeException('Unable to resolve the upload path.');
        }

        File::put($path, $contents);

        return $normalized;
    }

    public static function read(?string $storedName): ?string
    {
        $normalized = self::normalizeFileName($storedName);

        if (! $normalized) {
            return null;
        }

        self::ensureCanonicalLocation($normalized);

        $path = self::path($storedName);

        if (! $path || ! File::exists($path)) {
            return null;
        }

        return File::get($path);
    }

    public static function exists(?string $storedName): bool
    {
        $path = self::path($storedName);
        if ($path && File::exists($path)) {
            return true;
        }

        $legacyPath = self::legacyPath($storedName);

        return $legacyPath ? File::exists($legacyPath) : false;
    }

    public static function url(?string $storedName): ?string
    {
        $normalized = self::normalizeFileName($storedName);

        if (! $normalized) {
            return null;
        }

        self::ensureCanonicalLocation($normalized);

        return self::basePath($normalized).rawurlencode($normalized);
    }

    public static function path(?string $storedName): ?string
    {
        $normalized = self::normalizeFileName($storedName);

        if (! $normalized) {
            return null;
        }

        return self::directory($normalized).DIRECTORY_SEPARATOR.$normalized;
    }

    public static function delete(?string $storedName): void
    {
        $path = self::path($storedName);

        if ($path && File::exists($path)) {
            File::delete($path);
        }

        $legacyPath = self::legacyPath($storedName);
        if ($legacyPath && File::exists($legacyPath)) {
            File::delete($legacyPath);
        }
    }

    public static function deleteAny(?string $storedNameOrPath): void
    {
        self::delete($storedNameOrPath);

        $legacyPath = self::legacySourcePath($storedNameOrPath);

        if ($legacyPath && File::exists($legacyPath)) {
            File::delete($legacyPath);
        }
    }

    public static function migrateLegacyPath(?string $legacyPath): ?string
    {
        $normalized = self::normalizeFileName($legacyPath);

        if (! $normalized) {
            return null;
        }

        self::ensureCanonicalLocation($normalized);

        if (self::exists($normalized)) {
            return $normalized;
        }

        $source = self::legacySourcePath($legacyPath);

        if (! $source || ! File::exists($source)) {
            return $normalized;
        }

        self::ensureDirectoryExists($normalized);

        $destination = self::path($normalized);

        if (! $destination) {
            return $normalized;
        }

        File::copy($source, $destination);

        return $normalized;
    }

    private static function uniqueFileName(string $originalName, ?string $fallbackExtension = null): string
    {
        $normalized = self::normalizeFileName($originalName) ?? 'file';
        $candidate = self::sanitizeFileName($normalized, $fallbackExtension);

        if (! self::existsInPrimaryLocation($candidate)) {
            return $candidate;
        }

        $baseName = pathinfo($candidate, PATHINFO_FILENAME);
        $extension = pathinfo($candidate, PATHINFO_EXTENSION);
        $suffix = now()->format('YmdHis').'-'.Str::lower(Str::random(8));

        return $extension !== ''
            ? "{$baseName}-{$suffix}.{$extension}"
            : "{$baseName}-{$suffix}";
    }

    private static function existsInPrimaryLocation(?string $storedName): bool
    {
        $path = self::path($storedName);

        return $path ? File::exists($path) : false;
    }

    private static function sanitizeFileName(string $fileName, ?string $fallbackExtension = null): string
    {
        $baseName = pathinfo($fileName, PATHINFO_FILENAME);
        $extension = pathinfo($fileName, PATHINFO_EXTENSION);

        if ($extension === '' && $fallbackExtension) {
            $extension = strtolower($fallbackExtension);
        }

        $cleanBase = preg_replace('/[^A-Za-z0-9._-]+/', '-', $baseName) ?: 'file';
        $cleanBase = trim($cleanBase, '.-_');

        if ($cleanBase === '') {
            $cleanBase = 'file';
        }

        $cleanExtension = preg_replace('/[^A-Za-z0-9]+/', '', $extension) ?: '';

        return $cleanExtension !== ''
            ? "{$cleanBase}.{$cleanExtension}"
            : $cleanBase;
    }

    private static function legacySourcePath(?string $legacyPath): ?string
    {
        if (! is_string($legacyPath) || trim($legacyPath) === '') {
            return null;
        }

        $trimmed = trim($legacyPath);
        $path = parse_url($trimmed, PHP_URL_PATH);
        $candidate = is_string($path) && $path !== '' ? $path : $trimmed;

        if (! str_starts_with($candidate, '/')) {
            return null;
        }

        return public_path(ltrim($candidate, '/'));
    }

    private static function basePath(?string $storedName): string
    {
        return self::isPdfFileName($storedName) ? self::PDF_BASE_PATH : self::IMAGE_BASE_PATH;
    }

    private static function directoryName(?string $storedName): string
    {
        return self::isPdfFileName($storedName) ? 'pdfs' : 'images';
    }

    private static function legacyPath(?string $storedName): ?string
    {
        $normalized = self::normalizeFileName($storedName);

        if (! $normalized) {
            return null;
        }

        $legacyDirectory = self::isPdfFileName($normalized) ? 'images' : 'pdfs';

        return public_path($legacyDirectory.DIRECTORY_SEPARATOR.$normalized);
    }

    private static function ensureCanonicalLocation(string $storedName): void
    {
        $target = self::path($storedName);
        if (! $target || File::exists($target)) {
            return;
        }

        $legacy = self::legacyPath($storedName);
        if (! $legacy || ! File::exists($legacy)) {
            return;
        }

        self::ensureDirectoryExists($storedName);
        File::copy($legacy, $target);
    }

    private static function normalizeFileName(?string $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        if ($trimmed === '') {
            return null;
        }

        $path = parse_url($trimmed, PHP_URL_PATH);
        $candidate = is_string($path) && $path !== '' ? $path : $trimmed;
        $candidate = str_replace('\\', '/', $candidate);
        $baseName = basename($candidate);

        return $baseName !== '' ? $baseName : null;
    }

    private static function isPdfFileName(?string $value): bool
    {
        $normalized = self::normalizeFileName($value);

        if (! $normalized) {
            return false;
        }

        return Str::endsWith(Str::lower($normalized), '.pdf');
    }
}
