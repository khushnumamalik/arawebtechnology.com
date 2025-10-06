<?php
header("Content-Type: application/xml; charset=utf-8");

$baseUrl = "https://arawebtechnologies.com"; // No trailing slash

echo "\n<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\" ";
echo "xmlns:xsi=\"http://www.w3.org/2001/XMLSchema-instance\" ";
echo "xsi:schemaLocation=\"http://www.sitemaps.org/schemas/sitemap/0.9 ";
echo "http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd\">\n";


// Homepage
// Homepage
echo "<url>\n";
echo "  <loc>$baseUrl/</loc>\n";
echo "  <priority>1.0</priority>\n";
echo "  <lastmod>" . date('Y-m-d') . "</lastmod>\n";
echo "</url>\n";

// Static pages
$staticPages = glob("*.{php,html}", GLOB_BRACE);
$exclude = ['sitemap.php', 'header.php', 'footer.php'];

foreach ($staticPages as $file) {
    if (in_array($file, $exclude)) continue;
    $url = "$baseUrl/" . urlencode($file);
    $lastmod = date('Y-m-d', filemtime($file));
    echo "<url>\n";
    echo "  <loc>$url</loc>\n";
    echo "  <priority>0.6</priority>\n";
    echo "  <lastmod>$lastmod</lastmod>\n";
    echo "</url>\n";
}

// Dynamic blog pages
require 'admin/include/db-config.php'; // Ensure this file sets up $conn (MySQLi)

$query = "SELECT b_category, b_url, created_date FROM blog";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $category = htmlspecialchars($row['b_category']);
        $blog_url = htmlspecialchars($row['b_url']);
        $lastmod = !empty($row['created_date']) ? date('Y-m-d', strtotime($row['created_date'])) : date('Y-m-d');
        $finalUrl = "$baseUrl/blog/$category/$blog_url";
        echo "<url><loc>$finalUrl</loc><priority>0.8</priority></url>\n";
    }
}

echo "</urlset>";
?>
