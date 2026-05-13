<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\Validator;

final class ResidentsController
{
    private const ALLOWED_ROLES = ['admin', 'captain', 'secretary'];

    public function index(): void
    {
        require_role(self::ALLOWED_ROLES);

        $search = trim((string) ($_GET['q'] ?? ''));
        $pdo = Database::connection();

        if ($search !== '') {
            $like = '%' . $search . '%';
            $stmt = $pdo->prepare(
                "SELECT * FROM residents
                  WHERE id LIKE :q
                     OR CONCAT_WS(' ', first_name, middle_name, last_name) LIKE :q
                     OR address LIKE :q
                     OR contact_number LIKE :q
                  ORDER BY last_name, first_name
                  LIMIT 200"
            );
            $stmt->execute(['q' => $like]);
        } else {
            $stmt = $pdo->query('SELECT * FROM residents ORDER BY last_name, first_name LIMIT 200');
        }

        render('residents/index', [
            'title'     => 'Residents — PanipOne',
            'active'    => 'residents',
            'residents' => $stmt->fetchAll(),
            'search'    => $search,
        ]);
    }

    public function create(): void
    {
        require_role(self::ALLOWED_ROLES);
        require_csrf();

        $input = [
            'first_name'     => trim((string) ($_POST['first_name'] ?? '')),
            'middle_name'    => trim((string) ($_POST['middle_name'] ?? '')),
            'last_name'      => trim((string) ($_POST['last_name'] ?? '')),
            'birth_date'     => trim((string) ($_POST['birth_date'] ?? '')),
            'gender'         => trim((string) ($_POST['gender'] ?? '')),
            'civil_status'   => trim((string) ($_POST['civil_status'] ?? '')),
            'address'        => trim((string) ($_POST['address'] ?? '')),
            'contact_number' => trim((string) ($_POST['contact_number'] ?? '')),
            'is_voter'       => isset($_POST['is_voter']) ? 1 : 0,
            'is_senior'      => isset($_POST['is_senior']) ? 1 : 0,
            'is_pwd'         => isset($_POST['is_pwd']) ? 1 : 0,
            'is_solo_parent' => isset($_POST['is_solo_parent']) ? 1 : 0,
        ];

        $v = new Validator($input);
        $ok = $v->validate([
            'first_name'     => 'required|max:120',
            'last_name'      => 'required|max:120',
            'middle_name'    => 'max:120',
            'birth_date'     => 'date',
            'gender'         => 'in:Male,Female,Other',
            'civil_status'   => 'in:Single,Married,Widowed,Separated,Divorced',
            'address'        => 'max:255',
            'contact_number' => 'max:32|regex:/^[0-9+\-\s()]*$/',
        ]);

        if (!$ok) {
            keep_old($input);
            flash('error', $v->firstError() ?? 'Please review the form.');
            redirect('/residents');
        }

        $id = uid('RES');
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO residents
                (id, first_name, middle_name, last_name, birth_date, gender, civil_status,
                 address, contact_number, is_voter, is_senior, is_pwd, is_solo_parent)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)'
        );
        $stmt->execute([
            $id,
            $input['first_name'],
            $input['middle_name'] !== '' ? $input['middle_name'] : null,
            $input['last_name'],
            $input['birth_date'] !== '' ? $input['birth_date'] : null,
            $input['gender'] !== '' ? $input['gender'] : null,
            $input['civil_status'] !== '' ? $input['civil_status'] : null,
            $input['address'] !== '' ? $input['address'] : null,
            $input['contact_number'] !== '' ? $input['contact_number'] : null,
            $input['is_voter'],
            $input['is_senior'],
            $input['is_pwd'],
            $input['is_solo_parent'],
        ]);

        flash('success', "Resident {$input['first_name']} {$input['last_name']} added.");
        redirect('/residents');
    }
}
