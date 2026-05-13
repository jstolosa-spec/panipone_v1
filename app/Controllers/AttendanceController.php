<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\Validator;

final class AttendanceController
{
    private const ALLOWED_ROLES = ['admin', 'captain', 'tanod'];

    public function index(): void
    {
        require_role(self::ALLOWED_ROLES);
        $pdo = Database::connection();

        $logs = $pdo->query(
            "SELECT a.id, a.personnel_id, a.timestamp, a.type, a.verification_method,
                    u.name AS personnel_name, u.role AS personnel_role
               FROM attendance a
          LEFT JOIN users u ON u.id = a.personnel_id
              ORDER BY a.timestamp DESC
              LIMIT 100"
        )->fetchAll();

        $presentToday = (int) $pdo->query(
            "SELECT COUNT(DISTINCT personnel_id)
               FROM attendance
              WHERE DATE(timestamp) = CURDATE()
                AND type = 'IN'"
        )->fetchColumn();

        $totalStaff = (int) $pdo->query(
            "SELECT COUNT(*) FROM users WHERE role IN ('admin','captain','secretary','tanod','kagawad')"
        )->fetchColumn();

        render('attendance/index', [
            'title'        => 'Attendance — PanipOne',
            'active'       => 'attendance',
            'logs'         => $logs,
            'presentToday' => $presentToday,
            'totalStaff'   => $totalStaff,
        ]);
    }

    /**
     * Record a simulated IN/OUT punch from the IoT camera or test buttons.
     * Open endpoint so the ESP32 device can post directly; rate-limited per session.
     */
    public function record(): void
    {
        require_csrf();

        $payload = json_input() ?: $_POST;
        $personnelId = trim((string) ($payload['personnel_id'] ?? ''));
        $type = strtoupper(trim((string) ($payload['type'] ?? 'IN')));
        $method = trim((string) ($payload['verification_method'] ?? 'facial_recognition'));

        if ($personnelId === '' && is_logged_in()) {
            $personnelId = current_user()['id'];
        }

        $v = new Validator(['personnel_id' => $personnelId, 'type' => $type]);
        if (!$v->validate([
            'personnel_id' => 'required|max:64',
            'type'         => 'required|in:IN,OUT',
        ])) {
            json_response(['error' => $v->firstError() ?? 'Invalid payload'], 422);
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'INSERT INTO attendance (personnel_id, type, verification_method) VALUES (?, ?, ?)'
        );
        $stmt->execute([$personnelId, $type, $method !== '' ? $method : 'facial_recognition']);

        json_response([
            'status'  => 'success',
            'message' => "Logged {$type} for {$personnelId}",
            'id'      => (int) $pdo->lastInsertId(),
        ]);
    }

    public function logs(): void
    {
        require_role(self::ALLOWED_ROLES);
        $pdo = Database::connection();
        $logs = $pdo->query(
            "SELECT a.id, a.personnel_id, a.timestamp, a.type, a.verification_method,
                    u.name AS personnel_name
               FROM attendance a
          LEFT JOIN users u ON u.id = a.personnel_id
              ORDER BY a.timestamp DESC
              LIMIT 100"
        )->fetchAll();
        json_response($logs);
    }
}
