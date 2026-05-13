<?php
declare(strict_types=1);

namespace App;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Lazy PDO singleton with safe defaults.
 *
 * Also runs idempotent migrations / seeds on first connection so the system
 * works out of the box once the schema has been imported.
 */
final class Database
{
    private static ?PDO $pdo = null;
    private static bool $seeded = false;

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $cfg = $GLOBALS['app_config']['db'] ?? [];
        $host = $cfg['host'] ?? '127.0.0.1';
        $port = (int) ($cfg['port'] ?? 3306);
        $name = $cfg['name'] ?? 'panipone';
        $user = $cfg['user'] ?? 'root';
        $pass = $cfg['pass'] ?? '';
        $charset = $cfg['charset'] ?? 'utf8mb4';

        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $host, $port, $name, $charset);

        try {
            self::$pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES {$charset} COLLATE {$charset}_unicode_ci, sql_mode='STRICT_ALL_TABLES,NO_ENGINE_SUBSTITUTION'",
            ]);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'Database connection failed. Verify config/config.php and that MySQL is running. ('
                . $e->getMessage() . ')',
                (int) $e->getCode(),
                $e
            );
        }

        self::seedIfEmpty();

        return self::$pdo;
    }

    /** Seed default users / sample data on first run. */
    private static function seedIfEmpty(): void
    {
        if (self::$seeded || !self::$pdo) {
            return;
        }
        self::$seeded = true;

        try {
            $userCount = (int) self::$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        } catch (PDOException $e) {
            // Tables not present yet — caller must run sql/schema.sql first.
            return;
        }

        if ($userCount === 0) {
            $defaults = [
                ['admin-001',   'admin@panipuan.gov',     'admin123',     'admin',     'System Administrator'],
                ['capt-001',    'captain@panipuan.gov',   'captain123',   'captain',   'Capt. Nelson David'],
                ['sec-001',     'secretary@panipuan.gov', 'secretary123', 'secretary', 'Sec. Maria Gonzales'],
                ['tanod-001',   'tanod@panipuan.gov',     'tanod123',     'tanod',     'Tanod Pedro Penduko'],
                ['kagawad-001', 'kagawad@panipuan.gov',   'kagawad123',   'kagawad',   'Kagawad Juan Dela Cruz'],
                ['res-001-user','resident@panipone.ph',   'resident123',  'resident',  'John Q. Doe'],
            ];
            $stmt = self::$pdo->prepare(
                'INSERT INTO users (id, email, password_hash, role, name) VALUES (?, ?, ?, ?, ?)'
            );
            foreach ($defaults as [$id, $email, $pass, $role, $name]) {
                $stmt->execute([$id, $email, password_hash($pass, PASSWORD_BCRYPT), $role, $name]);
            }
        }

        $residentCount = (int) self::$pdo->query('SELECT COUNT(*) FROM residents')->fetchColumn();
        if ($residentCount === 0) {
            $sample = [
                ['RES-001', 'John',  'Q.', 'Doe',    '1990-05-15', 'Male',   'Married', 'St. 4, Panipuan',     'H-101', 1, 0, 0, 0, '09123456789'],
                ['RES-002', 'Maria', 'S.', 'Santos', '1985-11-22', 'Female', 'Single',  'Main Rd, Panipuan',   'H-102', 1, 0, 0, 1, '09123333333'],
                ['RES-003', 'Leo',   'M.', 'Dizon',  '2005-02-10', 'Male',   'Single',  'Calle Uno, Panipuan', 'H-103', 0, 0, 0, 0, '09123444444'],
            ];
            $stmt = self::$pdo->prepare(
                'INSERT INTO residents
                    (id, first_name, middle_name, last_name, birth_date, gender, civil_status,
                     address, household_id, is_voter, is_senior, is_pwd, is_solo_parent, contact_number)
                 VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
            );
            foreach ($sample as $row) {
                $stmt->execute($row);
            }
        }

        $serviceCount = (int) self::$pdo->query('SELECT COUNT(*) FROM service_listings')->fetchColumn();
        if ($serviceCount === 0) {
            $services = [
                ['S-001', 'RES-001', 'Carpentry', 'Custom Furniture',  'Crafting quality tables and chairs.', 'PP',  'Available', 1, 4.9, 24],
                ['S-002', 'RES-002', 'Tutoring',  'Math & Science',    'K-12 academic support.',              'P',   'Busy',      1, 4.8, 15],
                ['S-003', 'RES-003', 'Plumbing',  'Leak & Pipework',   'Expert in leak detection.',           'PP',  'Available', 1, 4.7, 38],
            ];
            $stmt = self::$pdo->prepare(
                'INSERT INTO service_listings
                    (id, provider_id, category, skill_name, description, price_range, availability, is_hirable, rating, reviews)
                 VALUES (?,?,?,?,?,?,?,?,?,?)'
            );
            foreach ($services as $row) {
                $stmt->execute($row);
            }
        }

        $announceCount = (int) self::$pdo->query('SELECT COUNT(*) FROM announcements')->fetchColumn();
        if ($announceCount === 0) {
            $stmt = self::$pdo->prepare(
                'INSERT INTO announcements (id, title, content, type, published_by)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                'ANN-' . strtoupper(bin2hex(random_bytes(3))),
                'Welcome to PanipOne',
                'The official Barangay Panipuan portal is now live. Residents may request documents and book services online.',
                'news',
                'admin-001',
            ]);
        }
    }
}
