<?php
declare(strict_types=1);

namespace App\Models;

use PDO;

require_once __DIR__ . '/../config/db.php';

class User
{
    public static function findById(int $id): ?array
    {
        $stmt = \db()->prepare('SELECT * FROM user WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByEmail(string $email): ?array
    {
        $stmt = \db()->prepare('SELECT * FROM user WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findByVerificationToken(string $token): ?array
    {
        $stmt = \db()->prepare('SELECT * FROM user WHERE verification_token = ?');
        $stmt->execute([$token]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Create a user record. Returns new user id.
     */
    public static function create(string $email, string $passwordHash, string $fullName, string $token): int
    {
        $stmt = \db()->prepare(
            'INSERT INTO user (email, password, full_name, verification_token)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$email, $passwordHash, $fullName, $token]);
        return (int) \db()->lastInsertId();
    }

    public static function markVerified(int $userId): void
    {
        $stmt = \db()->prepare(
            'UPDATE user SET email_verified = 1, verification_token = NULL WHERE id = ?'
        );
        $stmt->execute([$userId]);
    }

    public static function rotateVerificationToken(int $userId, string $token): void
    {
        $stmt = \db()->prepare('UPDATE user SET verification_token = ? WHERE id = ?');
        $stmt->execute([$token, $userId]);
    }

    public static function recordFailedLogin(int $userId): void
    {
        $stmt = \db()->prepare(
            'UPDATE user
                SET failed_logins = failed_logins + 1,
                    locked_until = CASE
                        WHEN failed_logins + 1 >= 5
                        THEN DATE_ADD(NOW(), INTERVAL 15 MINUTE)
                        ELSE locked_until
                    END
              WHERE id = ?'
        );
        $stmt->execute([$userId]);
    }

    public static function clearFailedLogins(int $userId): void
    {
        $stmt = \db()->prepare(
            'UPDATE user SET failed_logins = 0, locked_until = NULL WHERE id = ?'
        );
        $stmt->execute([$userId]);
    }

    public static function isLocked(array $user): bool
    {
        if (empty($user['locked_until'])) return false;
        return strtotime((string) $user['locked_until']) > time();
    }
}
