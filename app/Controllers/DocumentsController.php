<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\Validator;

final class DocumentsController
{
    private const ALLOWED_ROLES = ['admin', 'captain', 'secretary', 'resident'];

    public function index(): void
    {
        require_role(self::ALLOWED_ROLES);
        $pdo = Database::connection();

        $user = current_user();
        $isResident = $user['role'] === 'resident';

        if ($isResident) {
            $stmt = $pdo->prepare(
                "SELECT c.*, CONCAT_WS(' ', r.first_name, r.last_name) AS resident_name
                   FROM certificates c
              LEFT JOIN residents r ON r.id = c.resident_id
              LEFT JOIN users u ON u.resident_id = r.id
                  WHERE u.id = ?
                  ORDER BY c.issued_at DESC
                  LIMIT 100"
            );
            $stmt->execute([$user['id']]);
        } else {
            $stmt = $pdo->query(
                "SELECT c.*, CONCAT_WS(' ', r.first_name, r.last_name) AS resident_name
                   FROM certificates c
              LEFT JOIN residents r ON r.id = c.resident_id
                  ORDER BY c.issued_at DESC
                  LIMIT 100"
            );
        }
        $certificates = $stmt->fetchAll();

        $residents = $pdo->query(
            "SELECT id, CONCAT_WS(' ', first_name, last_name) AS name
               FROM residents
              WHERE status = 'active'
              ORDER BY last_name, first_name"
        )->fetchAll();

        // Daily KPIs
        $approvedToday = (int) $pdo->query(
            "SELECT COUNT(*) FROM certificates
              WHERE status IN ('ready','released')
                AND DATE(issued_at) = CURDATE()"
        )->fetchColumn();
        $rejectedToday = (int) $pdo->query(
            "SELECT COUNT(*) FROM certificates
              WHERE status = 'rejected'
                AND DATE(issued_at) = CURDATE()"
        )->fetchColumn();

        render('documents/index', [
            'title'          => 'Documents — PanipOne',
            'active'         => 'documents',
            'certificates'   => $certificates,
            'residents'      => $residents,
            'approvedToday'  => $approvedToday,
            'rejectedToday'  => $rejectedToday,
            'isResident'     => $isResident,
        ]);
    }

    public function create(): void
    {
        require_role(self::ALLOWED_ROLES);
        require_csrf();

        $input = [
            'type'        => trim((string) ($_POST['type'] ?? '')),
            'resident_id' => trim((string) ($_POST['resident_id'] ?? '')),
            'purpose'     => trim((string) ($_POST['purpose'] ?? '')),
        ];

        $v = new Validator($input);
        if (!$v->validate([
            'type'        => 'required|in:clearance,residency,indigency,business',
            'resident_id' => 'required|max:64',
            'purpose'     => 'max:255',
        ])) {
            flash('error', $v->firstError() ?? 'Please review the form.');
            redirect('/documents');
        }

        $pdo = Database::connection();

        // Make sure the resident exists.
        $check = $pdo->prepare('SELECT id FROM residents WHERE id = ? AND status = "active"');
        $check->execute([$input['resident_id']]);
        if (!$check->fetchColumn()) {
            flash('error', 'Selected resident not found.');
            redirect('/documents');
        }

        $stmt = $pdo->prepare(
            'INSERT INTO certificates (id, type, resident_id, purpose, issued_by, status)
             VALUES (?, ?, ?, ?, ?, "pending")'
        );
        $stmt->execute([
            uid('DOC'),
            $input['type'],
            $input['resident_id'],
            $input['purpose'] !== '' ? $input['purpose'] : null,
            current_user()['id'] ?? null,
        ]);

        flash('success', 'Document request submitted.');
        redirect('/documents');
    }

    public function updateStatus(string $id): void
    {
        require_role(['admin', 'captain', 'secretary']);
        require_csrf();

        $status = trim((string) ($_POST['status'] ?? ''));
        $allowed = ['pending', 'processing', 'ready', 'released', 'rejected'];
        if (!in_array($status, $allowed, true)) {
            flash('error', 'Invalid status.');
            redirect('/documents');
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare('UPDATE certificates SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);

        flash('success', 'Document status updated.');
        redirect('/documents');
    }
}
