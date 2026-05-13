<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\Validator;

final class BlotterController
{
    private const ALLOWED_ROLES = ['admin', 'captain', 'secretary', 'tanod'];

    public function index(): void
    {
        require_role(self::ALLOWED_ROLES);
        $pdo = Database::connection();

        $search = trim((string) ($_GET['q'] ?? ''));
        if ($search !== '') {
            $like = '%' . $search . '%';
            $stmt = $pdo->prepare(
                "SELECT * FROM blotters
                  WHERE id LIKE :q
                     OR complainant LIKE :q
                     OR respondent_name LIKE :q
                     OR incident_type LIKE :q
                     OR location LIKE :q
                  ORDER BY created_at DESC
                  LIMIT 200"
            );
            $stmt->execute(['q' => $like]);
        } else {
            $stmt = $pdo->query('SELECT * FROM blotters ORDER BY created_at DESC LIMIT 200');
        }
        $reports = $stmt->fetchAll();

        $stats = [
            'active'   => (int) $pdo->query("SELECT COUNT(*) FROM blotters WHERE status IN ('new','ongoing')")->fetchColumn(),
            'resolved' => (int) $pdo->query("SELECT COUNT(*) FROM blotters WHERE status = 'resolved' AND MONTH(created_at) = MONTH(CURDATE())")->fetchColumn(),
            'closed'   => (int) $pdo->query("SELECT COUNT(*) FROM blotters WHERE status = 'closed'")->fetchColumn(),
        ];

        render('blotter/index', [
            'title'   => 'Blotter — PanipOne',
            'active'  => 'blotter',
            'reports' => $reports,
            'stats'   => $stats,
            'search'  => $search,
        ]);
    }

    public function create(): void
    {
        require_role(self::ALLOWED_ROLES);
        require_csrf();

        $input = [
            'complainant'     => trim((string) ($_POST['complainant'] ?? '')),
            'respondent_name' => trim((string) ($_POST['respondent_name'] ?? '')),
            'incident_type'   => trim((string) ($_POST['incident_type'] ?? '')),
            'description'     => trim((string) ($_POST['description'] ?? '')),
            'location'        => trim((string) ($_POST['location'] ?? '')),
            'incident_date'   => trim((string) ($_POST['incident_date'] ?? '')),
        ];

        $v = new Validator($input);
        if (!$v->validate([
            'complainant'     => 'required|max:190',
            'respondent_name' => 'required|max:190',
            'incident_type'   => 'required|max:120',
            'location'        => 'max:255',
            'incident_date'   => 'date',
        ])) {
            keep_old($input);
            flash('error', $v->firstError() ?? 'Please review the form.');
            redirect('/blotter');
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO blotters
                (id, complainant, respondent_name, incident_type, description, location, incident_date, status)
             VALUES (?,?,?,?,?,?,?, "new")'
        );
        $stmt->execute([
            uid('CASE'),
            $input['complainant'],
            $input['respondent_name'],
            $input['incident_type'],
            $input['description'] !== '' ? $input['description'] : null,
            $input['location'] !== '' ? $input['location'] : null,
            $input['incident_date'] !== '' ? $input['incident_date'] : null,
        ]);

        flash('success', 'Incident filed.');
        redirect('/blotter');
    }

    public function updateStatus(string $id): void
    {
        require_role(self::ALLOWED_ROLES);
        require_csrf();

        $status = trim((string) ($_POST['status'] ?? ''));
        if (!in_array($status, ['new', 'ongoing', 'resolved', 'closed'], true)) {
            flash('error', 'Invalid status.');
            redirect('/blotter');
        }
        $pdo = Database::connection();
        $stmt = $pdo->prepare('UPDATE blotters SET status = ? WHERE id = ?');
        $stmt->execute([$status, $id]);
        flash('success', 'Case status updated.');
        redirect('/blotter');
    }
}
