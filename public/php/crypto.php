<?php
/**
 * public/php/crypto.php
 * ------------------------------------------------------------------
 * Protection 13 — encryption at rest.
 *
 * WHAT is encrypted: users.relationship_to_incidents. Saying "I am a
 * witness" or "I am the victim's relative" next to a person's name is
 * exactly what a retaliating offender would want to read, so the
 * database never holds it in readable form.
 *
 * HOW: AES-256-GCM through openssl_encrypt, with a NEW random IV for
 * every value. Stored text = base64( iv | tag | ciphertext ).
 *   - AES-256: a 32-byte (64 hex characters) key from secure/config.php.
 *   - random IV: the same words encrypt to different text every time,
 *     so two residents with the same relationship cannot be matched.
 *   - GCM also adds an authentication tag, so a value that was changed
 *     in the database fails to decrypt instead of showing garbage.
 *
 * WHEN it is decrypted: only to show the owner their own value on their
 * own account page. The dashboard and the logs never decrypt it.
 *
 * HASHING IS NOT ENCRYPTION: passwords, security answers and OTPs are
 * hashed (one-way) because we only ever compare them. This field has to
 * be shown again to its owner, so it must be reversible — encrypted.
 * ------------------------------------------------------------------
 */

declare(strict_types=1);

if (basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? '')) === basename(__FILE__)) {
    http_response_code(404);
    exit('Page Not Found');
}

const CRYPTO_CIPHER   = 'aes-256-gcm';
const CRYPTO_IV_BYTES = 12;   // the standard size for GCM
const CRYPTO_TAG_BYTES = 16;

function crypto_key(): string
{
    if (!defined('ENCRYPTION_KEY_HEX') || !preg_match('/^[0-9a-fA-F]{64}$/', ENCRYPTION_KEY_HEX)) {
        throw new RuntimeException('ENCRYPTION_KEY_HEX must be 64 hex characters (32 bytes) in secure/config.php.');
    }
    return hex2bin(ENCRYPTION_KEY_HEX);
}

/**
 * Encrypt a string. Returns base64 text safe to store in a TEXT column.
 */
function encrypt_field(string $plaintext): string
{
    $iv  = random_bytes(CRYPTO_IV_BYTES);   // new, unpredictable IV every time
    $tag = '';
    $cipher = openssl_encrypt($plaintext, CRYPTO_CIPHER, crypto_key(), OPENSSL_RAW_DATA, $iv, $tag, '', CRYPTO_TAG_BYTES);
    if ($cipher === false) {
        throw new RuntimeException('Encryption failed.');
    }
    return base64_encode($iv . $tag . $cipher);
}

/**
 * Decrypt a value made by encrypt_field(). Returns null if it is empty,
 * has been tampered with, or the key is wrong — never garbage.
 */
function decrypt_field(?string $stored): ?string
{
    if ($stored === null || $stored === '') {
        return null;
    }
    $raw = base64_decode($stored, true);
    if ($raw === false || strlen($raw) < CRYPTO_IV_BYTES + CRYPTO_TAG_BYTES) {
        return null;
    }
    $iv     = substr($raw, 0, CRYPTO_IV_BYTES);
    $tag    = substr($raw, CRYPTO_IV_BYTES, CRYPTO_TAG_BYTES);
    $cipher = substr($raw, CRYPTO_IV_BYTES + CRYPTO_TAG_BYTES);

    $plain = openssl_decrypt($cipher, CRYPTO_CIPHER, crypto_key(), OPENSSL_RAW_DATA, $iv, $tag);
    return $plain === false ? null : $plain;
}
