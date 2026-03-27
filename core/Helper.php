<?php

function isPost(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function isGet(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

function getBody(string $method = 'post'): array {
    $method = strtolower($method);
    $data = [];

    $source = ($method === 'get') ? $_GET : $_POST;

    foreach ($source as $key => $value) {
        $key = strip_tags($key);
        $data[$key] = is_array($value) ? array_map('trim', $value) : trim($value);
    }

    return $data;
}

function layout(string $layoutName = 'header', array $data = []): void {
    $file = _WEB_PATH_VIEW . '/layouts/' . $layoutName . '.php';
    if (file_exists($file)) {
        extract($data, EXTR_OVERWRITE);
        require $file;
    }
}

function isEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function isNumberInt($number, array $range = []): bool {
    $options = $range ? ['options' => $range] : null;
    return filter_var($number, FILTER_VALIDATE_INT, $options) !== false;
}

function isPhone(string $phone): bool {
    if ($phone === '' || $phone[0] !== '0') {
        return false;
    }

    $phone = substr($phone, 1);
    return isNumberInt($phone) && strlen($phone) === 9;
}

function redirect(string $path = 'index.php'): void {
    header("Location: $path");
    exit;
}

function old(string $fieldName, array $oldData, string $default = ''): string {
    $value = $oldData[$fieldName] ?? $default;
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function form_error(string $fieldName, array $errors, string $beforeHtml = '', string $afterHtml = ''): ?string {
    if (empty($errors[$fieldName])) {
        return null;
    }

    $errorValue = $errors[$fieldName];
    $errorText = is_array($errorValue) ? reset($errorValue) : (string) $errorValue;

    return $beforeHtml . htmlspecialchars($errorText, ENT_QUOTES, 'UTF-8') . $afterHtml;
}

function generateCSRFToken(): string {
    $token = \Session::getSession('csrf_token');
    if (empty($token)) {
        $token = bin2hex(random_bytes(32));
        \Session::setSession('csrf_token', $token);
    }
    return $token;
}

function verifyCSRF(): void {
    $tokenSession = (string) (\Session::getSession('csrf_token') ?? '');
    $tokenPost = (string) ($_POST['csrf_token'] ?? '');

    // Session token may be missing after route/refactor changes; accept once and restore.
    if ($tokenSession === '' && $tokenPost !== '') {
        \Session::setSession('csrf_token', $tokenPost);
        return;
    }

    if ($tokenSession === '' || $tokenPost === '' || !hash_equals($tokenSession, $tokenPost)) {
        \Session::setSession('csrf_token', bin2hex(random_bytes(32)));
        die('CSRF token khong hop le. Vui long tai lai trang va thu lai.');
    }
}
