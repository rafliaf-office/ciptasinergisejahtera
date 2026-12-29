<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class IdEncryptionHelper
{
    /**
     * Magic constant to verify decrypted block integrity ('CSS1').
     */
    protected const MAGIC_HEADER = 0x43535331;

    /**
     * Cached 16-byte encryption key.
     */
    protected static ?string $cachedKey = null;

    /**
     * Get or derive the 16-byte AES-128 key from the application secret.
     */
    protected static function getKey(): string
    {
        if (static::$cachedKey !== null) {
            return static::$cachedKey;
        }

        $appKey = '';
        try {
            if (function_exists('app') && app()->bound('config')) {
                $appKey = (string)config('app.key', '');
            }
        } catch (\Throwable $e) {
            $appKey = '';
        }

        if (!$appKey) {
            $appKey = (string)(getenv('APP_KEY') ?: ($_ENV['APP_KEY'] ?? 'base64:defaultSecretKeyForIdObfuscation2026!'));
        }

        if (str_starts_with($appKey, 'base64:')) {
            $raw = base64_decode(substr($appKey, 7), true);
            if ($raw !== false && strlen($raw) >= 16) {
                $appKey = $raw;
            }
        }

        // Derive deterministic 16-byte key using SHA-256
        static::$cachedKey = substr(hash('sha256', $appKey . '::id-encryption-salt-css-depo-2026', true), 0, 16);
        return static::$cachedKey;
    }

    /**
     * Encrypt an integer ID into a standard UUIDv4-like string.
     * Example: 3429 => "5b07ea7f-9f5e-ecd9-5f13-08c82a71828d"
     */
    public static function encrypt(mixed $id): string
    {
        if ($id instanceof Model) {
            $id = $id->getKey();
        }

        if ($id === null || $id === '') {
            return '';
        }

        // If it is already encrypted, avoid double-encrypting
        if (is_string($id) && static::isEncrypted($id)) {
            return strtolower(trim($id));
        }

        if (!is_numeric($id)) {
            return (string)$id;
        }

        $intId = (int)$id;
        $key = static::getKey();
        $crc = crc32($intId . $key);

        // 8 bytes int (J) + 4 bytes CRC (N) + 4 bytes magic (N) = 16 bytes
        $plain = pack('JNN', $intId, $crc, static::MAGIC_HEADER);
        $cipher = openssl_encrypt($plain, 'AES-128-ECB', $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
        if ($cipher === false || strlen($cipher) !== 16) {
            return (string)$id;
        }

        $hex = bin2hex($cipher);
        return sprintf(
            '%s-%s-%s-%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 12, 4),
            substr($hex, 16, 4),
            substr($hex, 20, 12)
        );
    }

    /**
     * Decrypt a UUIDv4-like string back to its original integer ID.
     * Returns the integer ID on success, or the original value if not encrypted.
     */
    public static function decrypt(mixed $value): mixed
    {
        if ($value instanceof Model) {
            return $value->getKey();
        }

        if ($value === null || $value === '') {
            return $value;
        }

        // If already numeric int or numeric string
        if (is_int($value)) {
            return $value;
        }

        if (!is_string($value)) {
            return $value;
        }

        $trimmed = trim($value);

        // If it's a plain numeric string like "3429", return integer
        if (ctype_digit($trimmed)) {
            return (int)$trimmed;
        }

        // Check if it matches UUID format: 8-4-4-4-12 hex chars or 32 hex chars
        $clean = strtolower(str_replace(['-', ' '], '', $trimmed));
        if (strlen($clean) !== 32 || !ctype_xdigit($clean)) {
            return $value;
        }

        $rawCipher = @hex2bin($clean);
        if ($rawCipher === false || strlen($rawCipher) !== 16) {
            return $value;
        }

        $key = static::getKey();
        $decrypted = @openssl_decrypt($rawCipher, 'AES-128-ECB', $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
        if ($decrypted === false || strlen($decrypted) !== 16) {
            return $value;
        }

        $data = unpack('Jid/Ncrc/Nmagic', $decrypted);
        if (!isset($data['magic']) || $data['magic'] !== static::MAGIC_HEADER) {
            return $value;
        }

        $expectedCrc = crc32($data['id'] . $key);
        if (!isset($data['crc']) || $data['crc'] !== $expectedCrc) {
            return $value;
        }

        return (int)$data['id'];
    }

    /**
     * Check if a given string is an encrypted UUID produced by this system.
     */
    public static function isEncrypted(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $clean = strtolower(str_replace(['-', ' '], '', trim($value)));
        if (strlen($clean) !== 32 || !ctype_xdigit($clean)) {
            return false;
        }

        $rawCipher = @hex2bin($clean);
        if ($rawCipher === false || strlen($rawCipher) !== 16) {
            return false;
        }

        $key = static::getKey();
        $decrypted = @openssl_decrypt($rawCipher, 'AES-128-ECB', $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING);
        if ($decrypted === false || strlen($decrypted) !== 16) {
            return false;
        }

        $data = unpack('Jid/Ncrc/Nmagic', $decrypted);
        if (!isset($data['magic']) || $data['magic'] !== static::MAGIC_HEADER) {
            return false;
        }

        return isset($data['crc']) && $data['crc'] === crc32($data['id'] . $key);
    }
}
