<?php
require_once 'includes/db.php';
$result = $db->query("SHOW TABLES");
while ($row = $result->fetch_row()) {
    echo "Table: " . $row[0] . "\n";
    $columns = $db->query("SHOW COLUMNS FROM " . $row[0]);
    while ($col = $columns->fetch_assoc()) {
        echo "  - " . $col['Field'] . " (" . $col['Type'] . ")\n";
    }
}
?>
