<?php
// country.php — display countries with images in a responsive grid

$title = "Countries";
include __DIR__ . '/includes/header.inc';
include __DIR__ . '/includes/db_connect.inc';

$sql = "SELECT countryid, countryname, description, image, caption
        FROM country
        ORDER BY countryname ASC";

$result = $mysqli->query($sql);

if ($result === false) {
    echo "<p>Query failed: " . htmlspecialchars($mysqli->error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</p>";
} elseif ($result->num_rows === 0) {
    echo "<p>No countries found.</p>";
} else {
    // Grid container (inline styles keep W3C validation happy without editing header.inc)
    echo '<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;align-items:start;">';

    while ($row = $result->fetch_assoc()) {
        $name = htmlspecialchars($row['countryname'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $desc = htmlspecialchars($row['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $alt  = htmlspecialchars($row['caption'],   ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        // URL-encode the filename for the src attribute
        $src  = 'images/' . rawurlencode($row['image']);

        echo '<article style="border:1px solid #ddd;border-radius:12px;padding:12px;box-shadow:0 1px 3px rgba(0,0,0,.08);background:#fff;">';

        // Image
        echo '<figure style="margin:0 0 8px 0;">';
        echo '<img src="' . $src . '" alt="' . $alt . '" style="display:block;width:100%;height:160px;object-fit:cover;border-radius:8px;">';
        echo '<figcaption style="margin-top:6px;font-weight:600;">' . $name . '</figcaption>';
        echo '</figure>';

        // Text content
        echo '<p style="margin:.25rem 0 0;color:#444;font-size:.95rem;line-height:1.4;">' . $desc . '</p>';

        // Optional small metadata row (ID)
        echo '<p style="margin:.5rem 0 0;font-size:.85rem;color:#666;">ID: ' . htmlspecialchars($row['countryid'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';

        echo '</article>';
    }

    echo '</div>';

    $result->free();
}

$mysqli->close();
include __DIR__ . '/includes/footer.inc';
