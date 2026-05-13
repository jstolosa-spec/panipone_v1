<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class DashboardController
{
    public function index(): void
    {
        require_login();
        $pdo = Database::connection();

        $totalResidents  = (int) $pdo->query("SELECT COUNT(*) FROM residents WHERE status = 'active'")->fetchColumn();
        $pendingCerts    = (int) $pdo->query("SELECT COUNT(*) FROM certificates WHERE status IN ('pending','processing')")->fetchColumn();
        $activeBusiness  = (int) $pdo->query("SELECT COUNT(*) FROM businesses WHERE status = 'active'")->fetchColumn();
        $activeBlotters  = (int) $pdo->query("SELECT COUNT(*) FROM blotters WHERE status IN ('new','ongoing')")->fetchColumn();
        $providerCount   = (int) $pdo->query("SELECT COUNT(*) FROM service_listings WHERE is_hirable = 1")->fetchColumn();

        $genderStats = $pdo->query(
            "SELECT gender, COUNT(*) AS total
               FROM residents
              WHERE status = 'active'
              GROUP BY gender"
        )->fetchAll();

        $weeklyAttendance = $pdo->query(
            "SELECT DATE_FORMAT(timestamp, '%a') AS day, COUNT(*) AS total
               FROM attendance
              WHERE timestamp >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
              GROUP BY DAYOFWEEK(timestamp), day
              ORDER BY MIN(timestamp)"
        )->fetchAll();

        $recentBlotters = $pdo->query(
            "SELECT id, complainant, incident_type, location, status, created_at
               FROM blotters
              ORDER BY created_at DESC
              LIMIT 5"
        )->fetchAll();

        $announcements = $pdo->query(
            "SELECT id, title, content, type, created_at
               FROM announcements
              ORDER BY created_at DESC
              LIMIT 5"
        )->fetchAll();

        render('dashboard', [
            'title'           => 'Dashboard — PanipOne',
            'active'          => 'dashboard',
            'totalResidents'  => $totalResidents,
            'pendingCerts'    => $pendingCerts,
            'activeBusiness'  => $activeBusiness,
            'activeBlotters'  => $activeBlotters,
            'providerCount'   => $providerCount,
            'genderStats'     => $genderStats,
            'weeklyAttendance'=> $weeklyAttendance,
            'recentBlotters'  => $recentBlotters,
            'announcements'   => $announcements,
        ]);
    }
}
