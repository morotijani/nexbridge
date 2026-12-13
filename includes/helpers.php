<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    $sessionDir = realpath(__DIR__ . '/../storage/sessions') ?: (__DIR__ . '/../storage/sessions');
    if (!is_dir($sessionDir)) {
        @mkdir($sessionDir, 0750, true);
    }
    if (is_dir($sessionDir)) {
        session_save_path($sessionDir);
    }
    session_start();
}

/**
 * Load site configuration once per request.
 */
function site_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config/site.php';
    }
    return $config;
}

/**
 * Resolve base URL dynamically so the site works seamlessly both in
 * XAMPP subdirectory (e.g., http://localhost/nexbridge/) and root servers
 * (e.g., http://127.0.0.1:8080/).
 */
function base_url(string $path = ''): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    $dir = str_replace('\\', '/', dirname($scriptName));
    $dir = rtrim($dir, '/');

    // Normalize if called from /api/*.php
    if (str_ends_with($dir, '/api')) {
        $dir = substr($dir, 0, -4);
    }

    $cleanPath = ltrim($path, '/');
    if ($cleanPath === '') {
        return ($dir === '' ? '' : $dir) . '/';
    }

    return ($dir === '' ? '' : $dir) . '/' . $cleanPath;
}

/**
 * HTML-escape output safely.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate or return a per-session CSRF token for consultation submissions.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify submitted CSRF token.
 */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Render active state class for navigation items.
 */
function nav_active(string $slug, string $current): string
{
    return $slug === $current ? 'is-active' : '';
}

/**
 * Render the architectural NexBridge brand lockup SVG + crisp typography.
 * Faithfully honors the uploaded bridge mark (navy/white pillars + executive gold arch & roadway).
 */
function render_brand_logo(string $theme = 'light', bool $showSub = true): string
{
    $isDark = ($theme === 'dark');
    $towerFill = $isDark ? '#FFFFFF' : '#102A43';
    $goldFill = '#C9A76C';
    $wordColor = $isDark ? '#FFFFFF' : '#102A43';
    $subColor = $isDark ? '#C9A76C' : '#486581';

    $subHtml = $showSub
        ? '<span class="brand-sub" style="color:' . $subColor . '">GLOBAL SOLUTIONS</span>'
        : '';

    return <<<HTML
<span class="brand-lockup">
    <svg class="brand-svg" viewBox="0 0 120 62" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
        <!-- Left structural pillar & diagonal wing -->
        <path d="M31 4V26.5C36.5 25.3 42.5 24.4 49 23.8L31 4Z" fill="{$towerFill}"/>
        <path d="M9 54H31V32.5C22.5 36.2 15.2 43.4 9 54Z" fill="{$towerFill}"/>
        <!-- Right structural pillar & diagonal wing -->
        <path d="M89 4V26.5C83.5 25.3 77.5 24.4 71 23.8L89 4Z" fill="{$towerFill}"/>
        <path d="M111 54H89V32.5C97.5 36.2 104.8 43.4 111 54Z" fill="{$towerFill}"/>
        <!-- Executive Gold sweeping arch wings -->
        <path d="M2 53C15.5 31.5 33.5 22.8 54.8 21.8L53.2 29.8C34.5 31.4 17.8 39.2 2 53Z" fill="{$goldFill}"/>
        <path d="M118 53C104.5 31.5 86.5 22.8 65.2 21.8L66.8 29.8C85.5 31.4 102.2 39.2 118 53Z" fill="{$goldFill}"/>
        <!-- Central Gold Keystone Roadway -->
        <path d="M57.6 21.6H62.4L70.5 54H49.5L57.6 21.6Z" fill="{$goldFill}"/>
    </svg>
    <span class="brand-wordmark">
        <span class="brand-main" style="color:{$wordColor}">NEXBRIDGE</span>
        {$subHtml}
    </span>
</span>
HTML;
}
