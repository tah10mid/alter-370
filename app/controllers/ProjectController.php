<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Project;

require_once __DIR__ . '/../models/Project.php';
require_once __DIR__ . '/../helpers/auth.php';
require_once __DIR__ . '/../helpers/csrf.php';
require_once __DIR__ . '/../helpers/validation.php';

class ProjectController
{
    public static function create(): void
    {
        $user = \require_login();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            \redirect('/pages/project-create.php');
        }
        \verify_csrf();

        $type  = $_POST['type'] ?? 'project';
        $title = \trim_or_null($_POST['title'] ?? '') ?? '';
        $desc  = \trim_or_null($_POST['description'] ?? '') ?? '';

        if ($title === '' || strlen($desc) < 100) {
            \flash('error', 'Please enter a title and description (100+ characters).');
            \redirect('/pages/project-create.php');
        }

        $supervisorId = \trim_or_null($_POST['supervisor_id'] ?? '');
        $supervisorId = $supervisorId !== null ? (int) $supervisorId : null;

        $projectId = Project::create([
            'title'         => $title,
            'description'   => $desc,
            'owner_id'      => (int) $user['id'],
            'supervisor_id' => $supervisorId,
            'thesis_flag'   => $type === 'thesis'  ? 1 : 0,
            'project_flag'  => $type === 'project' ? 1 : 0,
            'dept'          => \trim_or_null($_POST['dept'] ?? ''),
            'open_slots'    => max(1, (int) ($_POST['slots'] ?? 1)),
            'start_at'      => \trim_or_null($_POST['start_at'] ?? ''),
            'status'        => ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'open',
        ]);

        Project::setSkills($projectId, \split_tags($_POST['skills'] ?? null));

        \flash('success', 'Project created.');
        \redirect('/pages/project-detail.php?id=' . $projectId);
    }
}
