<?php
$mysqli = new mysqli('localhost', 'root', '', 'cotizador2');
mysqli_set_charset($mysqli, 'utf8');

$result = $mysqli->query("
SELECT role, permission_key, has_access 
FROM role_permissions 
ORDER BY permission_key, FIELD(role, 'admin', 'supervisor', 'vendedor')
");

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

file_put_contents('permissions_data.json', json_encode($data, JSON_PRETTY_PRINT));
echo json_encode($data, JSON_PRETTY_PRINT);
