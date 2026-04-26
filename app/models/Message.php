<?php
declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../config/db.php';

class Message
{
    public static function send(int $senderId, int $receiverId, string $content, ?int $requestId = null): int
    {
        $pdo = \db();
        $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare(
                'INSERT INTO message (sender_id, receiver_id, content) VALUES (?, ?, ?)'
            );
            $ins->execute([$senderId, $receiverId, $content]);
            $mid = (int) $pdo->lastInsertId();

            $sr = $pdo->prepare(
                'INSERT INTO sends_receives (message_id, user_id, request_id) VALUES (?, ?, ?)'
            );
            $sr->execute([$mid, $senderId, $requestId]);
            $sr->execute([$mid, $receiverId, $requestId]);

            $pdo->commit();
            return $mid;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /**
     * Conversations involving this user — one row per peer with last
     * message preview and unread count.
     */
    public static function conversationsFor(int $userId): array
    {
        $sql = '
            SELECT peer.id AS peer_id, peer.full_name AS peer_name,
                   m.content AS last_content,
                   m.sent_at AS last_at,
                   m.sender_id AS last_sender,
                   (SELECT COUNT(*) FROM message m2
                      WHERE m2.receiver_id = ? AND m2.sender_id = peer.id AND m2.read_at IS NULL) AS unread
              FROM (
                    SELECT CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END AS peer_id,
                           MAX(message_id) AS last_msg_id
                      FROM message
                     WHERE sender_id = ? OR receiver_id = ?
                  GROUP BY peer_id
              ) c
              JOIN user peer  ON peer.id = c.peer_id
              JOIN message m  ON m.message_id = c.last_msg_id
          ORDER BY m.sent_at DESC';
        $stmt = \db()->prepare($sql);
        $stmt->execute([$userId, $userId, $userId, $userId]);
        return $stmt->fetchAll();
    }

    public static function thread(int $userId, int $peerId): array
    {
        $stmt = \db()->prepare(
            'SELECT * FROM message
              WHERE (sender_id = ? AND receiver_id = ?)
                 OR (sender_id = ? AND receiver_id = ?)
              ORDER BY sent_at ASC'
        );
        $stmt->execute([$userId, $peerId, $peerId, $userId]);
        return $stmt->fetchAll();
    }

    public static function markRead(int $userId, int $peerId): void
    {
        $stmt = \db()->prepare(
            'UPDATE message SET read_at = NOW()
              WHERE receiver_id = ? AND sender_id = ? AND read_at IS NULL'
        );
        $stmt->execute([$userId, $peerId]);
    }

    public static function unreadCountFor(int $userId): int
    {
        $stmt = \db()->prepare(
            'SELECT COUNT(*) AS c FROM message WHERE receiver_id = ? AND read_at IS NULL'
        );
        $stmt->execute([$userId]);
        return (int) ($stmt->fetch()['c'] ?? 0);
    }
}
