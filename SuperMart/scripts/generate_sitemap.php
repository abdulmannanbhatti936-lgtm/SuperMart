<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/db.php';

echo "Generating Sitemap...\n";

$xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>');

// Add Static Pages
$static_pages = ['index.php', 'pages/shop.php', 'pages/login.php', 'pages/register.php'];
foreach ($static_pages as $page) {
    $url = $xml->addChild('url');
    $url->addChild('loc', BASE_URL . $page);
    $url->addChild('priority', '0.8');
}

// Add Dynamic Product Pages
try {
    $stmt = $pdo->query("SELECT slug FROM products");
    while ($row = $stmt->fetch()) {
        $url = $xml->addChild('url');
        $url->addChild('loc', BASE_URL . 'product/' . $row['slug']);
        $url->addChild('priority', '1.0');
    }

    // Add Dynamic Category Pages
    $stmt = $pdo->query("SELECT slug FROM categories");
    while ($row = $stmt->fetch()) {
        $url = $xml->addChild('url');
        $url->addChild('loc', BASE_URL . 'category/' . $row['slug']);
        $url->addChild('priority', '0.9');
    }

    $xml->asXML(dirname(__DIR__) . '/sitemap.xml');
    echo "Sitemap generated successfully at " . dirname(__DIR__) . "/sitemap.xml\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>