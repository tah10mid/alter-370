<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Profile;

require_once __DIR__ . '/../models/Profile.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/validation.php';

class ProfileController
{
    public static function update(): void
    {
        $user = \require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            \redirect('/pages/profile.php');
        }
        \verify_csrf();

        $userId = (int) $user['id'];
        $fullName = \trim_or_null($_POST['full_name'] ?? '') ?? '';
        if ($fullName !== '') {
            Profile::updateUserName($userId, $fullName);
        }

        if ($user['role'] === 'student') {
            $level = $_POST['level'] ?? 'undergrad';
            Profile::updateStudent($userId, [
                'student_id' => \trim_or_null($_POST['student_id'] ?? '') ?? '',
                'cgpa'       => \trim_or_null($_POST['cgpa'] ?? ''),
                'preferable_coding_language' => \trim_or_null($_POST['preferable_coding_language'] ?? ''),
                'thesis_starting_time'  => \trim_or_null($_POST['thesis_starting_time'] ?? ''),
                'project_starting_time' => \trim_or_null($_POST['project_starting_time'] ?? ''),
                'dept'     => \trim_or_null($_POST['dept'] ?? '') ?? '',
                'semester' => \trim_or_null($_POST['semester'] ?? ''),
                'undergrad_flag' => $level === 'undergrad' ? 1 : 0,
                'postgrad_flag'  => $level === 'postgrad'  ? 1 : 0,
            ]);
            Profile::syncMulti('user_project_skill',    'user_id', 'skill',            $userId, \split_tags($_POST['skills'] ?? null));
            Profile::syncMulti('user_project_interest', 'user_id', 'project_interest', $userId, \split_tags($_POST['project_interests'] ?? null));
            Profile::syncMulti('user_thesis_interest',  'user_id', 'thesis_interest',  $userId, \split_tags($_POST['thesis_interests'] ?? null));
            Profile::syncMulti('user_previous_work',    'user_id', 'previous_work',    $userId, \split_tags($_POST['previous_works'] ?? null));
        } elseif ($user['role'] === 'teacher') {
            Profile::updateTeacher($userId, [
                'consultation_time' => \trim_or_null($_POST['consultation_time'] ?? ''),
                'dept' => \trim_or_null($_POST['dept'] ?? '') ?? '',
            ]);
            Profile::syncMulti('teacher_project_interest', 'id', 'project_interest', $userId, \split_tags($_POST['t_project_interests'] ?? null));
            Profile::syncMulti('teacher_thesis_interest',  'id', 'thesis_interest',  $userId, \split_tags($_POST['t_thesis_interests']  ?? null));
            Profile::syncMulti('teacher_thesis_slot',      'id', 'thesis_slot',      $userId, \split_tags($_POST['t_thesis_slots']      ?? null));
        }

        \flash('success', 'Profile updated.');
        \redirect('/pages/profile.php');
    }
}
