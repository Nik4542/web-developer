<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'ok' => false,
        'message' => 'Diese Anfrageart wird nicht unterstützt.',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

function read_field(string $name): string
{
    $value = filter_input(INPUT_POST, $name, FILTER_UNSAFE_RAW);

    if ($value === null || $value === false) {
        return '';
    }

    return trim(strip_tags((string) $value));
}

function text_length(string $value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    return strlen($value);
}

$allowedServices = [
    'landing',
    'portfolio',
    'business',
    'animation',
    'mobile',
    'redesign',
    'other',
];

$payload = [
    'name' => read_field('name'),
    'contact_method' => read_field('contact_method'),
    'service_type' => read_field('service_type'),
    'message' => read_field('message'),
];

$errors = [];

if (text_length($payload['name']) < 2) {
    $errors['name'] = 'Bitte geben Sie Ihren Namen ein.';
}

if (text_length($payload['contact_method']) < 3) {
    $errors['contact_method'] = 'Bitte geben Sie eine E-Mail-Adresse oder einen Telegram-Namen an.';
}

if (!in_array($payload['service_type'], $allowedServices, true)) {
    $errors['service_type'] = 'Bitte wählen Sie eine gewünschte Leistung aus.';
}

if (text_length($payload['message']) < 10) {
    $errors['message'] = 'Bitte beschreiben Sie Ihr Projekt in mindestens 10 Zeichen.';
}

if (text_length($payload['message']) > 2000) {
    $errors['message'] = 'Ihre Nachricht ist zu lang. Bitte verwenden Sie höchstens 2.000 Zeichen.';
}

if ($errors !== []) {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'message' => 'Bitte prüfen Sie die Angaben im Formular.',
        'errors' => $errors,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

/*
Future integration point:
- Read TELEGRAM_BOT_TOKEN, TELEGRAM_CHAT_ID, and email settings from server environment variables
  or from a private config file outside the public project root.
- Send Telegram and email notifications here only after server-side validation succeeds.
- Never place Telegram credentials in JavaScript, HTML, or public repository files.
- Add rate limiting and spam protection before publishing the endpoint.
*/

echo json_encode([
    'ok' => true,
    'message' => 'Vielen Dank. Das Formular ist vorbereitet; der reale Versand wird später eingerichtet.',
], JSON_UNESCAPED_UNICODE);
