<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;
use App\Validator;

/**
 * Read-only JSON endpoints used by the Dashboard widgets and chatbot.
 * Session-authenticated; CSRF token required on POST endpoints.
 */
final class ApiController
{
    public function health(): void
    {
        json_response(['status' => 'ok', 'time' => date(DATE_ATOM)]);
    }

    public function stats(): void
    {
        require_login();
        $pdo = Database::connection();

        $totalResidents = (int) $pdo->query("SELECT COUNT(*) FROM residents WHERE status = 'active'")->fetchColumn();
        $pendingCerts   = (int) $pdo->query("SELECT COUNT(*) FROM certificates WHERE status IN ('pending','processing')")->fetchColumn();
        $businesses     = (int) $pdo->query("SELECT COUNT(*) FROM businesses WHERE status = 'active'")->fetchColumn();
        $activeCerts    = (int) $pdo->query("SELECT COUNT(*) FROM certificates WHERE status IN ('ready','released')")->fetchColumn();

        $genderRows = $pdo->query(
            "SELECT gender AS name, COUNT(*) AS value
               FROM residents
              WHERE status = 'active'
              GROUP BY gender"
        )->fetchAll();

        $attendanceRows = $pdo->query(
            "SELECT DATE_FORMAT(timestamp, '%a') AS day, COUNT(*) AS count
               FROM attendance
              WHERE timestamp >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
              GROUP BY DAYOFWEEK(timestamp), day
              ORDER BY MIN(timestamp)"
        )->fetchAll();

        json_response([
            'totalResidents'     => $totalResidents,
            'pendingReports'     => $pendingCerts,
            'totalBusinesses'    => $businesses,
            'activeCertificates' => $activeCerts,
            'genderData'         => $genderRows,
            'attendanceTrend'    => $attendanceRows,
        ]);
    }

    public function services(): void
    {
        $pdo = Database::connection();
        $rows = $pdo->query(
            "SELECT s.*, CONCAT_WS(' ', r.first_name, r.last_name) AS provider_name
               FROM service_listings s
          LEFT JOIN residents r ON r.id = s.provider_id
              WHERE s.is_hirable = 1
              ORDER BY s.rating DESC
              LIMIT 100"
        )->fetchAll();
        json_response($rows);
    }

    public function announcements(): void
    {
        $pdo = Database::connection();
        $rows = $pdo->query(
            'SELECT * FROM announcements ORDER BY created_at DESC LIMIT 10'
        )->fetchAll();
        json_response($rows);
    }

    public function chat(): void
    {
        require_login();
        require_csrf();

        $payload = json_input() ?: $_POST;
        $message = trim((string) ($payload['message'] ?? ''));
        $context = (string) ($payload['context'] ?? 'resident');

        $v = new Validator(['message' => $message]);
        if (!$v->validate(['message' => 'required|max:2000'])) {
            json_response(['error' => 'Message is required.'], 422);
        }

        $apiKey = $GLOBALS['app_config']['gemini']['api_key'] ?? '';
        if ($apiKey === '') {
            json_response([
                'text' => "AI assistant is not configured. Set the Gemini API key in config/config.php to enable PanipBot.",
            ]);
        }

        $system = $context === 'official'
            ? 'You are PanipOne Logistics, an AI assistant for Barangay Panipuan officials. Help with reports, analytics, and policy information.'
            : 'You are PanipOne Concierge, an AI assistant for Barangay Panipuan residents. Help with document requirements, local service recommendations, and filing reports. Keep answers helpful and professional.';

        $model = $GLOBALS['app_config']['gemini']['model'] ?? 'gemini-2.0-flash';
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);

        $body = [
            'systemInstruction' => ['parts' => [['text' => $system]]],
            'contents'          => [['role' => 'user', 'parts' => [['text' => $message]]]],
        ];

        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => json_encode($body),
            CURLOPT_TIMEOUT        => 20,
        ]);
        $response = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response === false || $status >= 400) {
            error_log('[PanipOne] Gemini error: ' . ($error !== '' ? $error : (string) $response));
            json_response(['text' => "I'm having trouble reaching the assistant right now. Please try again shortly."], 200);
        }

        $decoded = json_decode((string) $response, true);
        $text = $decoded['candidates'][0]['content']['parts'][0]['text']
            ?? 'No response from the assistant.';
        json_response(['text' => $text]);
    }
}
