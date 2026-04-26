<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\TeamRequest;
use App\Models\Project;
use App\Models\Message;

require_once __DIR__ . '/../models/TeamRequest.php';
require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../models/Message.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/validation.php';

class TeamRequestController
{
    public static function create(): void
    {
        $user = \require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            \redirect('/pages/browse.php');
        }
        \verify_csrf();

        $projectId = (int) ($_POST['project_id'] ?? 0);
        $note = \trim_or_null($_POST['note'] ?? '');

        $project = Project::find($projectId);
        if (!$project) { \flash('error', 'Project not found.'); \redirect('/pages/browse.php'); }
        if (!$note || strlen($note) < 40) {
            \flash('error', 'Please write a 40+ character note.');
            \redirect('/pages/project-detail.php?id=' . $projectId);
        }
        if ((int) $project['owner_id'] === (int) $user['id']) {
            \flash('error', 'You own this project.');
            \redirect('/pages/project-detail.php?id=' . $projectId);
        }

        try {
            $rid = TeamRequest::create($projectId, (int) $user['id'], $note);
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                \flash('error', 'You have already requested to join this project.');
                \redirect('/pages/project-detail.php?id=' . $projectId);
            }
            throw $e;
        }

        // Send the note as a message thread starter to the recipient
        // (project supervisor if any, else owner).
        $receiverId = (int) ($project['supervisor_id'] ?? $project['owner_id']);
        if ($receiverId === 0) $receiverId = (int) $project['owner_id'];
        Message::send((int) $user['id'], $receiverId, $note, $rid);

        \flash('success', 'Request sent. The team will review and respond.');
        \redirect('/pages/team-requests.php?tab=outgoing');
    }

    public static function setStatus(): void
    {
        $user = \require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            \redirect('/pages/team-requests.php');
        }
        \verify_csrf();

        $rid = (int) ($_POST['request_id'] ?? 0);
        $action = $_POST['action'] ?? '';

        $req = TeamRequest::find($rid);
        if (!$req) { \flash('error', 'Request not found.'); \redirect('/pages/team-requests.php'); }

        $isOwner      = (int) $req['owner_id']      === (int) $user['id'];
        $isSupervisor = (int) ($req['supervisor_id'] ?? 0) === (int) $user['id'];
        $isRequester  = (int) $req['requester_id']  === (int) $user['id'];

        switch ($action) {
            case 'accept':
                if (!$isOwner && !$isSupervisor) { http_response_code(403); exit; }
                TeamRequest::setStatus($rid, 'accepted');
                Project::joinStudent((int) $req['project_id'], (int) $req['requester_id']);
                break;
            case 'reject':
                if (!$isOwner && !$isSupervisor) { http_response_code(403); exit; }
                TeamRequest::setStatus($rid, 'rejected');
                break;
            case 'cancel':
                if (!$isRequester) { http_response_code(403); exit; }
                TeamRequest::setStatus($rid, 'cancelled');
                break;
            default:
                \flash('error', 'Unknown action.');
        }

        \flash('success', 'Request ' . htmlspecialchars($action) . 'ed.');
        \redirect('/pages/team-requests.php');
    }
}
