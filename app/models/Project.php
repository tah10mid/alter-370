<?php
declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../config/db.php';

class Project
{
    public static function find(int $projectId): ?array
    {
        $sql = '
            SELECT w.*,
                   ps.project_status AS status,
                   uo.full_name AS owner_name,
                   us.full_name AS supervisor_name,
                   t.dept       AS supervisor_dept,
                   t.consultation_time AS supervisor_consultation
              FROM work w
         LEFT JOIN project_status ps ON ps.project_id = w.project_id
         LEFT JOIN user uo  ON uo.id = w.owner_id
         LEFT JOIN teacher t ON t.user_id = w.supervisor_id
         LEFT JOIN user us  ON us.id = w.supervisor_id
             WHERE w.project_id = ?';
        $stmt = \db()->prepare($sql);
        $stmt->execute([$projectId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    /**
     * @param array{q?:string,type?:string,status?:string,dept?:string,supervisor?:string,skill?:string,limit?:int,offset?:int} $filters
     */
    public static function search(array $filters = []): array
    {
        $where = ['1=1'];
        $args  = [];

        if (!empty($filters['q'])) {
            $where[] = '(w.title LIKE ? OR w.description LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            $args[] = $like; $args[] = $like;
        }
        if (!empty($filters['type'])) {
            if ($filters['type'] === 'thesis') {
                $where[] = 'w.thesis_flag = 1';
            } elseif ($filters['type'] === 'project') {
                $where[] = 'w.project_flag = 1';
            }
        }
        if (!empty($filters['status'])) {
            $where[] = 'ps.project_status = ?';
            $args[] = $filters['status'];
        }
        if (!empty($filters['dept'])) {
            $where[] = 'w.dept = ?';
            $args[] = $filters['dept'];
        }
        if (!empty($filters['supervisor'])) {
            $where[] = 'us.full_name LIKE ?';
            $args[] = '%' . $filters['supervisor'] . '%';
        }
        if (!empty($filters['skill'])) {
            $where[] = 'EXISTS (SELECT 1 FROM work_skill ws WHERE ws.project_id = w.project_id AND ws.skill LIKE ?)';
            $args[] = '%' . $filters['skill'] . '%';
        }

        $limit  = (int) ($filters['limit']  ?? 24);
        $offset = (int) ($filters['offset'] ?? 0);

        $sql = '
            SELECT w.project_id, w.title, w.description, w.thesis_flag, w.project_flag,
                   w.dept, w.open_slots, w.created_at,
                   ps.project_status AS status,
                   uo.full_name AS owner_name,
                   us.full_name AS supervisor_name,
                   (SELECT COUNT(*) FROM student_join_project sjp WHERE sjp.project_id = w.project_id) AS members_count
              FROM work w
         LEFT JOIN project_status ps ON ps.project_id = w.project_id
         LEFT JOIN user uo  ON uo.id = w.owner_id
         LEFT JOIN user us  ON us.id = w.supervisor_id
             WHERE ' . implode(' AND ', $where) . '
          ORDER BY w.created_at DESC
             LIMIT ' . $limit . ' OFFSET ' . $offset;

        $stmt = \db()->prepare($sql);
        $stmt->execute($args);
        return $stmt->fetchAll();
    }

    public static function countSearch(array $filters = []): int
    {
        $where = ['1=1'];
        $args  = [];
        if (!empty($filters['q'])) {
            $where[] = '(w.title LIKE ? OR w.description LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            $args[] = $like; $args[] = $like;
        }
        if (!empty($filters['type'])) {
            if ($filters['type'] === 'thesis')  $where[] = 'w.thesis_flag = 1';
            if ($filters['type'] === 'project') $where[] = 'w.project_flag = 1';
        }
        if (!empty($filters['status'])) { $where[] = 'ps.project_status = ?'; $args[] = $filters['status']; }
        if (!empty($filters['dept']))   { $where[] = 'w.dept = ?';            $args[] = $filters['dept']; }

        $sql = 'SELECT COUNT(*) AS c FROM work w
                 LEFT JOIN project_status ps ON ps.project_id = w.project_id
                 WHERE ' . implode(' AND ', $where);
        $stmt = \db()->prepare($sql);
        $stmt->execute($args);
        return (int) ($stmt->fetch()['c'] ?? 0);
    }

    public static function create(array $d): int
    {
        $pdo = \db();
        $stmt = $pdo->prepare(
            'INSERT INTO work
              (title, description, owner_id, supervisor_id,
               thesis_flag, project_flag, dept, open_slots, start_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $d['title'], $d['description'], $d['owner_id'],
            $d['supervisor_id'] ?? null,
            !empty($d['thesis_flag'])  ? 1 : 0,
            !empty($d['project_flag']) ? 1 : 0,
            $d['dept']       ?? null,
            (int) ($d['open_slots'] ?? 1),
            $d['start_at']   ?? null,
        ]);
        $projectId = (int) $pdo->lastInsertId();
        $st = $pdo->prepare('INSERT INTO project_status (project_id, project_status) VALUES (?, ?)');
        $st->execute([$projectId, $d['status'] ?? 'open']);
        return $projectId;
    }

    /**
     * @param array<int,string> $skills
     */
    public static function setSkills(int $projectId, array $skills): void
    {
        $pdo = \db();
        $del = $pdo->prepare('DELETE FROM work_skill WHERE project_id = ?');
        $del->execute([$projectId]);
        if (!$skills) return;
        $ins = $pdo->prepare('INSERT IGNORE INTO work_skill (project_id, skill) VALUES (?, ?)');
        foreach ($skills as $s) {
            $s = trim($s);
            if ($s !== '') $ins->execute([$projectId, mb_substr($s, 0, 120)]);
        }
    }

    public static function getSkills(int $projectId): array
    {
        $stmt = \db()->prepare('SELECT skill FROM work_skill WHERE project_id = ?');
        $stmt->execute([$projectId]);
        return array_map(fn ($r) => $r['skill'], $stmt->fetchAll());
    }

    public static function members(int $projectId): array
    {
        $sql = 'SELECT u.id, u.full_name, sjp.joined_at
                  FROM student_join_project sjp
                  JOIN user u ON u.id = sjp.student_id
                 WHERE sjp.project_id = ?
              ORDER BY sjp.joined_at ASC';
        $stmt = \db()->prepare($sql);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }

    public static function ownedBy(int $userId): array
    {
        $stmt = \db()->prepare(
            'SELECT w.*, ps.project_status AS status,
                    (SELECT COUNT(*) FROM student_join_project sjp WHERE sjp.project_id = w.project_id) AS members_count
               FROM work w
          LEFT JOIN project_status ps ON ps.project_id = w.project_id
              WHERE w.owner_id = ?
           ORDER BY w.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function joinedBy(int $userId): array
    {
        $stmt = \db()->prepare(
            'SELECT w.*, ps.project_status AS status,
                    sjp.joined_at,
                    uo.full_name AS owner_name
               FROM student_join_project sjp
               JOIN work w  ON w.project_id = sjp.project_id
          LEFT JOIN project_status ps ON ps.project_id = w.project_id
          LEFT JOIN user uo ON uo.id = w.owner_id
              WHERE sjp.student_id = ?
           ORDER BY sjp.joined_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function supervisedBy(int $teacherId): array
    {
        $stmt = \db()->prepare(
            'SELECT w.*, ps.project_status AS status
               FROM work w
          LEFT JOIN project_status ps ON ps.project_id = w.project_id
              WHERE w.supervisor_id = ?
           ORDER BY w.created_at DESC'
        );
        $stmt->execute([$teacherId]);
        return $stmt->fetchAll();
    }

    public static function joinStudent(int $projectId, int $studentId): void
    {
        $stmt = \db()->prepare(
            'INSERT IGNORE INTO student_join_project (student_id, project_id) VALUES (?, ?)'
        );
        $stmt->execute([$studentId, $projectId]);
    }
}
