<?php
declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../config/db.php';

class TeamRequest
{
    public static function create(int $projectId, int $requesterId, ?string $note): int
    {
        $pdo = \db();
        $pdo->beginTransaction();
        try {
            $ins = $pdo->prepare(
                'INSERT INTO team_request (project_id, requester_id, note)
                 VALUES (?, ?, ?)'
            );
            $ins->execute([$projectId, $requesterId, $note]);
            $rid = (int) $pdo->lastInsertId();

            $st = $pdo->prepare(
                'INSERT INTO team_request_status (request_id, team_request_status)
                 VALUES (?, ?)'
            );
            $st->execute([$rid, 'pending']);

            $pdo->commit();
            return $rid;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function find(int $rid): ?array
    {
        $stmt = \db()->prepare(
            'SELECT tr.*, trs.team_request_status AS status,
                    w.title AS project_title, w.owner_id, w.supervisor_id,
                    u.full_name AS requester_name
               FROM team_request tr
          LEFT JOIN team_request_status trs ON trs.request_id = tr.request_id
               JOIN work w ON w.project_id = tr.project_id
               JOIN user u ON u.id = tr.requester_id
              WHERE tr.request_id = ?'
        );
        $stmt->execute([$rid]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * Requests addressed to a user — i.e. requests on projects they
     * own or supervise.
     */
    public static function incomingFor(int $userId): array
    {
        $stmt = \db()->prepare(
            'SELECT tr.*, trs.team_request_status AS status,
                    w.title AS project_title,
                    u.full_name AS requester_name,
                    s.dept AS req_dept, s.cgpa AS req_cgpa, s.semester AS req_sem
               FROM team_request tr
          LEFT JOIN team_request_status trs ON trs.request_id = tr.request_id
               JOIN work w ON w.project_id = tr.project_id
               JOIN user u ON u.id = tr.requester_id
          LEFT JOIN student s ON s.user_id = u.id
              WHERE w.owner_id = ? OR w.supervisor_id = ?
           ORDER BY tr.requested_at DESC'
        );
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll();
    }

    public static function outgoingFor(int $userId): array
    {
        $stmt = \db()->prepare(
            'SELECT tr.*, trs.team_request_status AS status,
                    w.title AS project_title, w.project_id
               FROM team_request tr
          LEFT JOIN team_request_status trs ON trs.request_id = tr.request_id
               JOIN work w ON w.project_id = tr.project_id
              WHERE tr.requester_id = ?
           ORDER BY tr.requested_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function setStatus(int $rid, string $status): void
    {
        $allowed = ['pending', 'accepted', 'rejected', 'cancelled'];
        if (!in_array($status, $allowed, true)) {
            throw new \InvalidArgumentException('Invalid status');
        }
        $stmt = \db()->prepare(
            'UPDATE team_request_status SET team_request_status = ? WHERE request_id = ?'
        );
        $stmt->execute([$status, $rid]);
    }

    public static function pendingCountFor(int $userId): int
    {
        $stmt = \db()->prepare(
            'SELECT COUNT(*) AS c
               FROM team_request tr
               JOIN team_request_status trs ON trs.request_id = tr.request_id
               JOIN work w ON w.project_id = tr.project_id
              WHERE (w.owner_id = ? OR w.supervisor_id = ?)
                AND trs.team_request_status = "pending"'
        );
        $stmt->execute([$userId, $userId]);
        return (int) ($stmt->fetch()['c'] ?? 0);
    }
}
