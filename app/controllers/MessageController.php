<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Message;

require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/validation.php';

class MessageController
{
    public static function send(): void
    {
        $user = \require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            \redirect('/pages/messages.php');
        }
        \verify_csrf();

        $receiverId = (int) ($_POST['receiver_id'] ?? 0);
        $content    = \trim_or_null($_POST['content'] ?? '');

        if ($receiverId <= 0 || $receiverId === (int) $user['id']) {
            \flash('error', 'Invalid recipient.');
            \redirect('/pages/messages.php');
        }
        if (!$content) {
            \redirect('/pages/messages.php?peer=' . $receiverId);
        }

        Message::send((int) $user['id'], $receiverId, $content);
        \redirect('/pages/messages.php?peer=' . $receiverId);
    }
}
