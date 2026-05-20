# Product Requirements Document (PRD): PHP 8.3 Compatibility & Deployment Readiness

## 1. Executive Summary
During previous deployments, the application encountered fatal errors on the production server (Bluehost) due to dependencies or code expecting PHP 8.4+. 
This document outlines the investigation, resolution, and verification steps taken to guarantee that the `vcet` backend is fully compatible and safe to deploy on a PHP 8.3 environment.

> [!SUCCESS]
> **Status:** SAFE TO DEPLOY
> The backend application has been successfully configured, scanned, and locked to PHP 8.3.

---

## 2. Problem Statement
The deployment pipeline or the application failed when hosted on a PHP 8.3 environment because the `composer.lock` file or the codebase contained features and package requirements strictly tailored for PHP 8.4+. 
Since Bluehost currently supports a maximum of PHP 8.3, the application must be restricted from using PHP 8.4 features and dependencies.

---

## 3. Investigation & Findings

### 3.1 PHP 8.4 Syntax Scan
A comprehensive scan was conducted across the `app/`, `routes/`, `database/`, `config/`, and `resources/` directories using the `Scan-PHP84Syntax.ps1` script to identify any PHP 8.4 exclusive syntax that would cause fatal errors on PHP 8.3.
- **Property Hooks (`get =>`, `set =>`)**: None found.
- **Asymmetric Visibility (`private(set)`)**: None found.
- **New Array Functions (`array_find`, etc.)**: None found.
- **BCMath / DateTime Additions**: None found.

**Conclusion:** The raw codebase contains no PHP 8.4 exclusive features.

### 3.2 Deprecated Syntax Verification (Implicit Nullable Types)
A previous scan report highlighted potential "implicit nullable types" (e.g., `string $x = null`), which are deprecated in PHP 8.4 but function in PHP 8.3.
- **Verification:** An inspection of the reported files (e.g., `ProfileValidationRules.php`, `PageDataController.php`, `ProjectUploads.php`) confirmed that the codebase has already been updated to use **explicit** nullable types (e.g., `?string $x = null`). This syntax is fully valid and strictly recommended for both PHP 8.3 and PHP 8.4.

### 3.3 Composer Platform Configuration (Root Cause)
The root cause of the deployment failure was identified in the `composer.json` configuration. 
- The project lacked a strict platform requirement. 
- Running `composer update` on a local machine with PHP 8.4+ allowed Composer to pull packages that specifically required PHP 8.4. When these packages were pushed to the PHP 8.3 production server, fatal errors occurred.

### 3.4 Environment Variable Syntax Error
During the investigation, a syntax error was discovered in the `.env` file where stray backticks were wrapping environment variables (e.g., `` `VITE_API_URL=... ``), preventing Laravel from bootstrapping correctly.

---

## 4. Resolutions Implemented

1. **Composer Platform Enforcement:** 
   Added the following configuration to `composer.json` to strictly limit dependencies to PHP 8.3 compatibility, regardless of the local PHP version used to run Composer:
   ```json
   "config": {
       "platform": {
           "php": "8.3.0"
       }
   }
   ```
2. **Dependency Tree Downgrade:** 
   Executed `composer update` to regenerate the `composer.lock` file. Any packages that were previously installed for PHP 8.4 have now been properly downgraded to their PHP 8.3 compatible versions.
3. **Environment Fix:** 
   Removed the invalid backticks from the `.env` file to ensure the application bootstraps and discovers packages correctly without throwing `vlucas/phpdotenv` parsing errors.

---

## 5. Deployment Verification Plan

Before triggering the final production deployment, ensure the following steps are taken:

> [!IMPORTANT]
> **Pre-Deployment Checklist**

- [x] Verify `composer.json` contains `"platform": { "php": "8.3.0" }`.
- [x] Verify `composer.lock` has been committed and pushed to the repository.
- [ ] Ensure the Bluehost server (cPanel > MultiPHP Manager) is explicitly set to **PHP 8.3**.
- [ ] Run `composer install --no-dev --optimize-autoloader` on the production server (this will now safely use the 8.3-locked dependencies).
- [ ] Verify the `.env` file on the production server does not contain stray backticks around variables.

## 6. Sign-off
The `vcet` backend is certified as **PHP 8.3 compatible** and is safe for production deployment.
