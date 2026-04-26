<?php
declare(strict_types=1);

namespace App\Models;

require_once __DIR__ . '/../config/db.php';

class Profile
{
    public static function getStudent(int $userId): ?array
    {
        $stmt = \db()->prepare('SELECT * FROM student WHERE user_id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function getTeacher(int $userId): ?array
    {
        $stmt = \db()->prepare('SELECT * FROM teacher WHERE user_id = ?');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function createStudent(int $userId, array $data): void
    {
        $stmt = \db()->prepare(
            'INSERT INTO student
              (user_id, student_id, cgpa, preferable_coding_language,
               thesis_starting_time, project_starting_time, dept, semester,
               undergrad_flag, postgrad_flag)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $data['student_id'] ?? '',
            $data['cgpa'] ?? null,
            $data['preferable_coding_language'] ?? null,
            $data['thesis_starting_time'] ?? null,
            $data['project_starting_time'] ?? null,
            $data['dept'] ?? '',
            $data['semester'] ?? null,
            !empty($data['undergrad_flag']) ? 1 : 0,
            !empty($data['postgrad_flag']) ? 1 : 0,
        ]);
    }

    public static function createTeacher(int $userId, array $data): void
    {
        $stmt = \db()->prepare(
            'INSERT INTO teacher (user_id, consultation_time, dept) VALUES (?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $data['consultation_time'] ?? null,
            $data['dept'] ?? '',
        ]);
    }

    public static function updateStudent(int $userId, array $data): void
    {
        $stmt = \db()->prepare(
            'UPDATE student
                SET student_id = ?, cgpa = ?, preferable_coding_language = ?,
                    thesis_starting_time = ?, project_starting_time = ?,
                    dept = ?, semester = ?, undergrad_flag = ?, postgrad_flag = ?
              WHERE user_id = ?'
        );
        $stmt->execute([
            $data['student_id'] ?? '',
            $data['cgpa'] ?? null,
            $data['preferable_coding_language'] ?? null,
            $data['thesis_starting_time'] ?? null,
            $data['project_starting_time'] ?? null,
            $data['dept'] ?? '',
            $data['semester'] ?? null,
            !empty($data['undergrad_flag']) ? 1 : 0,
            !empty($data['postgrad_flag']) ? 1 : 0,
            $userId,
        ]);
    }

    public static function updateTeacher(int $userId, array $data): void
    {
        $stmt = \db()->prepare(
            'UPDATE teacher SET consultation_time = ?, dept = ? WHERE user_id = ?'
        );
        $stmt->execute([
            $data['consultation_time'] ?? null,
            $data['dept'] ?? '',
            $userId,
        ]);
    }

    public static function updateUserName(int $userId, string $fullName): void
    {
        $stmt = \db()->prepare('UPDATE user SET full_name = ? WHERE id = ?');
        $stmt->execute([$fullName, $userId]);
    }

    /**
     * Sync a multi-valued attribute (delete + insert).
     *
     * @param array<int,string> $values
     */
    public static function syncMulti(string $table, string $idCol, string $valueCol, int $id, array $values): void
    {
        $allowedTables = [
            'user_previous_work', 'user_project_interest', 'user_project_skill',
            'user_thesis_interest', 'teacher_project_interest',
            'teacher_thesis_interest', 'teacher_thesis_slot',
        ];
        if (!in_array($table, $allowedTables, true)) {
            throw new \InvalidArgumentException('Invalid table');
        }
        $allowedCols = ['user_id', 'id', 'previous_work', 'project_interest',
            'thesis_interest', 'skill', 'thesis_slot'];
        if (!in_array($idCol, $allowedCols, true) || !in_array($valueCol, $allowedCols, true)) {
            throw new \InvalidArgumentException('Invalid column');
        }

        $pdo = \db();
        $del = $pdo->prepare("DELETE FROM `$table` WHERE `$idCol` = ?");
        $del->execute([$id]);
        if (!$values) return;
        $ins = $pdo->prepare("INSERT IGNORE INTO `$table` (`$idCol`, `$valueCol`) VALUES (?, ?)");
        foreach ($values as $v) {
            if (trim($v) !== '') {
                $ins->execute([$id, mb_substr(trim($v), 0, 250)]);
            }
        }
    }

    public static function getMulti(string $table, string $idCol, string $valueCol, int $id): array
    {
        $allowedTables = [
            'user_previous_work', 'user_project_interest', 'user_project_skill',
            'user_thesis_interest', 'teacher_project_interest',
            'teacher_thesis_interest', 'teacher_thesis_slot',
        ];
        if (!in_array($table, $allowedTables, true)) {
            throw new \InvalidArgumentException('Invalid table');
        }
        $stmt = \db()->prepare("SELECT `$valueCol` AS v FROM `$table` WHERE `$idCol` = ?");
        $stmt->execute([$id]);
        return array_map(fn ($r) => $r['v'], $stmt->fetchAll());
    }
}
