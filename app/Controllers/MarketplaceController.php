<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Database;

final class MarketplaceController
{
    public function index(): void
    {
        require_login();
        $pdo = Database::connection();

        $category = trim((string) ($_GET['category'] ?? 'All'));
        $params = [];
        $sql = "SELECT s.*, CONCAT_WS(' ', r.first_name, r.last_name) AS provider_name
                  FROM service_listings s
             LEFT JOIN residents r ON r.id = s.provider_id
                 WHERE s.is_hirable = 1";
        if ($category !== '' && $category !== 'All') {
            $sql .= ' AND s.category = :cat';
            $params['cat'] = $category;
        }
        $sql .= ' ORDER BY s.rating DESC, s.created_at DESC LIMIT 100';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $services = $stmt->fetchAll();

        $categories = $pdo->query(
            "SELECT category, COUNT(*) AS total
               FROM service_listings
              WHERE is_hirable = 1
              GROUP BY category
              ORDER BY total DESC"
        )->fetchAll();

        render('marketplace/index', [
            'title'           => 'Marketplace — PanipOne',
            'active'          => 'marketplace',
            'services'        => $services,
            'categories'      => $categories,
            'activeCategory'  => $category,
        ]);
    }
}
