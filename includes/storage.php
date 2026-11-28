<?php

const HKCS_XML_STORES = [
    'events' => 'events.xml',
    'members' => 'members.xml',
    'inquiries' => 'inquiries.xml',
    'reservations' => 'reservations.xml',
    'recovery_requests' => 'recovery-requests.xml',
];

function hkcs_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return;
    }

    $https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $https,
        'samesite' => 'Lax',
    ]);

    if (!session_start()) {
        throw new RuntimeException('Unable to start the member session.');
    }

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

hkcs_start_session();

function hkcs_csrf_token(): string
{
    return $_SESSION['csrf_token'];
}

function hkcs_csrf_is_valid(): bool
{
    $submittedToken = $_POST['csrf_token'] ?? '';
    return is_string($submittedToken)
        && hash_equals(hkcs_csrf_token(), $submittedToken);
}

function hkcs_post_value(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function hkcs_xml_path(string $store): string
{
    if (!isset(HKCS_XML_STORES[$store])) {
        throw new InvalidArgumentException('Unknown XML data store.');
    }

    return dirname(__DIR__) . '/data/' . HKCS_XML_STORES[$store];
}

function hkcs_xml_load(string $store): SimpleXMLElement
{
    $path = hkcs_xml_path($store);
    if (!is_file($path) || !is_readable($path)) {
        throw new RuntimeException("The XML data store '{$store}' is missing or unreadable.");
    }

    $previousErrorSetting = libxml_use_internal_errors(true);
    libxml_clear_errors();
    $xml = simplexml_load_file($path, SimpleXMLElement::class, LIBXML_NONET);
    $errors = libxml_get_errors();
    libxml_clear_errors();
    libxml_use_internal_errors($previousErrorSetting);

    if ($xml === false) {
        $detail = $errors ? trim($errors[0]->message) : 'Invalid XML document.';
        throw new RuntimeException("Unable to read XML data store '{$store}': {$detail}");
    }

    return $xml;
}

function hkcs_with_xml_lock(callable $operation): mixed
{
    $lockPath = dirname(__DIR__) . '/data/.storage.lock';
    $lock = fopen($lockPath, 'c');
    if ($lock === false) {
        throw new RuntimeException('Unable to open the XML storage lock.');
    }

    try {
        if (!flock($lock, LOCK_EX)) {
            throw new RuntimeException('Unable to lock the XML data store.');
        }

        return $operation();
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

function hkcs_xml_add_record(SimpleXMLElement $xml, string $recordName, array $fields): void
{
    $record = $xml->addChild($recordName);
    foreach ($fields as $name => $value) {
        $record->addChild(
            $name,
            htmlspecialchars((string)$value, ENT_XML1 | ENT_QUOTES, 'UTF-8')
        );
    }
}

function hkcs_xml_save(string $store, SimpleXMLElement $xml): void
{
    $path = hkcs_xml_path($store);
    $temporaryPath = tempnam(dirname($path), '.hkcs-xml-');
    if ($temporaryPath === false) {
        throw new RuntimeException("Unable to create a temporary XML file for '{$store}'.");
    }

    try {
        if ($xml->asXML($temporaryPath) === false) {
            throw new RuntimeException("Unable to serialize XML data store '{$store}'.");
        }
        chmod($temporaryPath, 0600);

        if (!rename($temporaryPath, $path)) {
            throw new RuntimeException("Unable to save XML data store '{$store}'.");
        }
    } finally {
        if (is_file($temporaryPath)) {
            unlink($temporaryPath);
        }
    }
}

function hkcs_xml_append(string $store, string $recordName, array $fields): void
{
    hkcs_with_xml_lock(static function () use ($store, $recordName, $fields): void {
        $xml = hkcs_xml_load($store);
        $fields['created_at'] ??= date(DATE_ATOM);
        hkcs_xml_add_record($xml, $recordName, $fields);
        hkcs_xml_save($store, $xml);
    });
}

function hkcs_register_member(array $fields): string|false
{
    return hkcs_with_xml_lock(static function () use ($fields): string|false {
        $xml = hkcs_xml_load('members');
        $email = strtolower($fields['email']);

        foreach ($xml->member as $member) {
            if (strtolower((string)$member->email) === $email) {
                return false;
            }
        }

        $memberId = 'HKCS-' . strtoupper(bin2hex(random_bytes(4)));
        $fields['email'] = $email;
        $fields['member_id'] = $memberId;
        $fields['status'] = 'pending';
        $fields['created_at'] = date(DATE_ATOM);
        hkcs_xml_add_record($xml, 'member', $fields);
        hkcs_xml_save('members', $xml);

        return $memberId;
    });
}

function hkcs_find_member(string $identifier): ?array
{
    $identifier = strtolower(trim($identifier));
    foreach (hkcs_xml_load('members')->member as $member) {
        $email = strtolower((string)$member->email);
        $memberId = strtolower((string)$member->member_id);
        if ($identifier === $email || $identifier === $memberId) {
            $result = [];
            foreach ($member->children() as $key => $value) {
                $result[$key] = (string)$value;
            }
            return $result;
        }
    }

    return null;
}
