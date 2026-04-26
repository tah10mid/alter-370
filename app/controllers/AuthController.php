<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use App\Models\Profile;

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Profile.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/validation.php';
require_once __DIR__ . '/../config/mail.php';

class AuthController
{
    /* ------------------- REGISTER ------------------- */
    public static function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            \redirect('/pages/register.php');
        }
        \verify_csrf();

        $role = $_POST['role'] ?? 'student';
        $email = strtolower(\trim_or_null($_POST['email'] ?? '') ?? '');
        $password = (string) ($_POST['password'] ?? '');
        $passwordConfirm = (string) ($_POST['password_confirm'] ?? '');
        $fullName = \trim_or_null($_POST['full_name'] ?? '') ?? '';
        $dept = \trim_or_null($_POST['dept'] ?? '') ?? '';
        $terms = !empty($_POST['terms']);

        $errors = [];
        if (!$fullName)                  $errors[] = 'Please enter your full name.';
        if (!$email || !\is_valid_email($email)) $errors[] = 'Please enter a valid email address.';
        if (strlen($password) < 8)       $errors[] = 'Password must be at least 8 characters.';
        if ($password !== $passwordConfirm) $errors[] = 'Passwords do not match.';
        if (!$dept)                      $errors[] = 'Please select a department.';
        if (!$terms)                     $errors[] = 'Please agree to the Terms.';
        if (!in_array($role, ['student', 'teacher'], true)) $errors[] = 'Invalid role.';
        if (User::findByEmail($email))   $errors[] = 'An account with that email already exists.';

        if ($errors) {
            \flash('error', implode("\n", $errors));
            \flash('form', json_encode($_POST));
            \redirect('/pages/register.php');
        }

        $token = bin2hex(random_bytes(32));
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $userId = User::create($email, $hash, $fullName, $token);

        if ($role === 'student') {
            $level = $_POST['level'] ?? 'undergrad';
            Profile::createStudent($userId, [
                'student_id' => \trim_or_null($_POST['student_id'] ?? '') ?? '',
                'cgpa'       => \trim_or_null($_POST['cgpa'] ?? ''),
                'preferable_coding_language' => \trim_or_null($_POST['preferable_coding_language'] ?? ''),
                'thesis_starting_time'  => \trim_or_null($_POST['thesis_starting_time'] ?? ''),
                'project_starting_time' => \trim_or_null($_POST['project_starting_time'] ?? ''),
                'dept'     => $dept,
                'semester' => \trim_or_null($_POST['semester'] ?? ''),
                'undergrad_flag' => $level === 'undergrad' ? 1 : 0,
                'postgrad_flag'  => $level === 'postgrad'  ? 1 : 0,
            ]);
            Profile::syncMulti('user_project_skill',    'user_id', 'skill',            $userId, \split_tags($_POST['skills'] ?? null));
            Profile::syncMulti('user_project_interest', 'user_id', 'project_interest', $userId, \split_tags($_POST['project_interests'] ?? null));
            Profile::syncMulti('user_thesis_interest',  'user_id', 'thesis_interest',  $userId, \split_tags($_POST['thesis_interests'] ?? null));
            Profile::syncMulti('user_previous_work',    'user_id', 'previous_work',    $userId, \split_tags($_POST['previous_works'] ?? null));
        } else {
            Profile::createTeacher($userId, [
                'consultation_time' => \trim_or_null($_POST['consultation_time'] ?? ''),
                'dept' => $dept,
            ]);
            Profile::syncMulti('teacher_project_interest', 'id', 'project_interest', $userId, \split_tags($_POST['t_project_interests'] ?? null));
            Profile::syncMulti('teacher_thesis_interest',  'id', 'thesis_interest',  $userId, \split_tags($_POST['t_thesis_interests']  ?? null));
            Profile::syncMulti('teacher_thesis_slot',      'id', 'thesis_slot',      $userId, \split_tags($_POST['t_thesis_slots']      ?? null));
        }

        $appUrl = \env('APP_URL', 'http://localhost:8000');
        $verifyUrl = rtrim((string) $appUrl, '/') . '/verify-email.php?token=' . urlencode($token);
        $html = '<p>Hi ' . \e($fullName) . ',</p>'
              . '<p>Welcome to ThesisFinder! Click the link below to verify your university email and activate your account:</p>'
              . '<p><a href="' . \e($verifyUrl) . '">Verify my email</a></p>'
              . '<p>This link expires in 24 hours.</p>';
        \send_mail($email, $fullName, 'Verify your ThesisFinder email', $html);

        \flash('verify_email', $email);
        \redirect('/pages/verify-email.php');
    }

    /* ------------------- LOGIN ------------------- */
    public static function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            \redirect('/pages/login.php');
        }
        \verify_csrf();

        $email = strtolower(\trim_or_null($_POST['email'] ?? '') ?? '');
        $password = (string) ($_POST['password'] ?? '');

        $u = User::findByEmail($email);
        if (!$u || !password_verify($password, (string) $u['password'])) {
            if ($u) User::recordFailedLogin((int) $u['id']);
            \flash('error', 'Invalid email or password.');
            \redirect('/pages/login.php');
        }
        if (User::isLocked($u)) {
            \flash('error', 'Account temporarily locked. Please try again in a few minutes.');
            \redirect('/pages/login.php');
        }
        if (!$u['email_verified']) {
            \flash('error', 'Please verify your email first.');
            \flash('verify_email', $email);
            \redirect('/pages/verify-email.php');
        }

        User::clearFailedLogins((int) $u['id']);
        \login_user((int) $u['id']);

        $isTeacher = (bool) Profile::getTeacher((int) $u['id']);
        \redirect($isTeacher ? '/pages/dashboard-teacher.php' : '/pages/dashboard-student.php');
    }

    /* ------------------- LOGOUT ------------------- */
    public static function logout(): void
    {
        \logout_user();
        \redirect('/pages/index.php');
    }

    /* ------------------- VERIFY EMAIL ------------------- */
    public static function verifyEmail(): void
    {
        $token = (string) ($_GET['token'] ?? '');
        if ($token === '') {
            \flash('error', 'Missing verification token.');
            \redirect('/pages/login.php');
        }
        $u = User::findByVerificationToken($token);
        if (!$u) {
            \flash('error', 'Invalid or expired verification link.');
            \redirect('/pages/login.php');
        }
        User::markVerified((int) $u['id']);
        \flash('success', 'Email verified! You can now log in.');
        \redirect('/pages/login.php');
    }

    /* ------------------- RESEND VERIFICATION ------------------- */
    public static function resendVerification(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            \redirect('/pages/verify-email.php');
        }
        \verify_csrf();
        $email = strtolower(\trim_or_null($_POST['email'] ?? \flash('verify_email')) ?? '');
        if (!$email) { \flash('error', 'Email required.'); \redirect('/pages/verify-email.php'); }

        $u = User::findByEmail($email);
        if ($u && !$u['email_verified']) {
            $token = bin2hex(random_bytes(32));
            User::rotateVerificationToken((int) $u['id'], $token);
            $appUrl = \env('APP_URL', 'http://localhost:8000');
            $verifyUrl = rtrim((string) $appUrl, '/') . '/verify-email.php?token=' . urlencode($token);
            $html = '<p>Click the link to verify your email:</p>'
                  . '<p><a href="' . \e($verifyUrl) . '">Verify my email</a></p>';
            \send_mail($email, (string) $u['full_name'], 'Verify your ThesisFinder email', $html);
        }
        \flash('success', 'If that email is registered, a new verification link has been sent.');
        \flash('verify_email', $email);
        \redirect('/pages/verify-email.php');
    }
}
