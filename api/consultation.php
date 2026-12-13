<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/helpers.php';

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'error' => 'Method not allowed. Please submit the discovery form using POST.',
    ]);
    exit;
}

// Parse JSON or standard form payload
$contentType = $_SERVER['CONTENT_TYPE'] ?? '';
if (str_contains($contentType, 'application/json')) {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw ?: '{}', true);
    if (!is_array($input)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Invalid JSON request payload.']);
        exit;
    }
} else {
    $input = $_POST;
}

// Honeypot check (silent drop if bot filled hidden field)
if (!empty(trim((string) ($input['website_url'] ?? '')))) {
    echo json_encode([
        'ok' => true,
        'reference_id' => 'NXB-RECEIVED',
        'message' => 'Thank you. Your consultation request has been received.',
    ]);
    exit;
}

// CSRF validation
$csrf = (string) ($input['csrf_token'] ?? '');
if (!verify_csrf($csrf)) {
    http_response_code(403);
    echo json_encode([
        'ok' => false,
        'error' => 'Security session expired. Please refresh the page and submit again.',
    ]);
    exit;
}

// Sanitize & validate fields (BD-012 Discovery Intake)
$clean = static function (string $key, int $maxLen = 300) use ($input): string {
    $val = trim((string) ($input[$key] ?? ''));
    $val = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $val) ?? '';
    return mb_substr($val, 0, $maxLen);
};

$fullName = $clean('full_name', 120);
$workEmail = $clean('work_email', 160);
$companyName = $clean('company_name', 160);
$industry = $clean('industry', 120);
$serviceFocus = $clean('service_focus', 140);
$teamSize = $clean('team_size', 120);
$timezone = $clean('coverage_timezone', 120);
$timeline = $clean('target_timeline', 120);
$workflowNotes = $clean('workflow_notes', 2000);
$estimatorSummary = $clean('estimator_summary', 400);

$dataConfirmed = !empty($input['data_confirmation']);
$privacyConsent = !empty($input['privacy_consent']);

$errors = [];
if ($fullName === '' || mb_strlen($fullName) < 2) {
    $errors[] = 'Please enter your full name.';
}
if (!filter_var($workEmail, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please provide a valid work email address.';
}
if ($companyName === '') {
    $errors[] = 'Please enter your company name.';
}
if ($industry === '') {
    $errors[] = 'Please select your primary industry.';
}
if ($serviceFocus === '') {
    $errors[] = 'Please select your primary service track.';
}
if ($workflowNotes === '' || mb_strlen($workflowNotes) < 10) {
    $errors[] = 'Please briefly describe your target workflows and systems (at least 10 characters).';
}
if (!$dataConfirmed) {
    $errors[] = 'Please confirm that sensitive PHI or payment card data is excluded from this form.';
}
if (!$privacyConsent) {
    $errors[] = 'Please acknowledge the Website Privacy Policy.';
}

if ($errors !== []) {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'error' => implode(' ', $errors),
        'errors' => $errors,
    ]);
    exit;
}

// Create reference ID and persist discovery record safely
$referenceId = 'NXB-' . gmdate('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
$gatedFlag = str_contains($industry, 'Gated');

$record = [
    'reference_id' => $referenceId,
    'submitted_at_utc' => gmdate('c'),
    'full_name' => $fullName,
    'work_email' => $workEmail,
    'company_name' => $companyName,
    'industry' => $industry,
    'gated_sector_review_required' => $gatedFlag,
    'service_focus' => $serviceFocus,
    'team_size' => $teamSize,
    'coverage_timezone' => $timezone,
    'target_timeline' => $timeline,
    'estimator_summary' => $estimatorSummary,
    'workflow_notes' => $workflowNotes,
];

$storageDir = __DIR__ . '/../storage';
if (!is_dir($storageDir) && !mkdir($storageDir, 0750, true) && !is_dir($storageDir)) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Unable to initialize discovery storage. Please email us directly.',
    ]);
    exit;
}

$storageFile = $storageDir . '/consultations.json';
$fp = fopen($storageFile, 'c+');
if ($fp === false) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Unable to save consultation record. Please email us directly.',
    ]);
    exit;
}

try {
    if (!flock($fp, LOCK_EX)) {
        throw new RuntimeException('Lock failed');
    }
    $existingRaw = stream_get_contents($fp);
    $existing = json_decode($existingRaw ?: '[]', true);
    if (!is_array($existing)) {
        $existing = [];
    }
    $existing[] = $record;

    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
    fflush($fp);
    flock($fp, LOCK_UN);
} catch (Throwable $e) {
    fclose($fp);
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Server error while saving inquiry. Please email us directly.',
    ]);
    exit;
}
fclose($fp);

$gatedNotice = $gatedFlag
    ? ' Note: Because you selected a gated sector, our compliance team will include specialist launch-gate review items in your discovery call.'
    : '';

echo json_encode([
    'ok' => true,
    'reference_id' => $referenceId,
    'message' => sprintf(
        'Discovery request %s received for %s. Our US account team will follow up at %s within one business day.%s',
        $referenceId,
        $companyName,
        $workEmail,
        $gatedNotice
    ),
]);
