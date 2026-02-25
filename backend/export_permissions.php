<?php
// Script temporal para exportar permisos a JSON

$mysqli = new mysqli('localhost', 'root', '', 'cotizador2');

if ($mysqli->connect_error) {
    die(json_encode(['error' => "Error de conexión: " . $mysqli->connect_error]));
}

$mysqli->set_charset('utf8');

$query = "
SELECT 
    role,
    permission_key,
    has_access
FROM role_permissions
ORDER BY 
    FIELD(role, 'admin', 'supervisor', 'vendedor'),
    permission_key
";

$result = $mysqli->query($query);

$permissions = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $role = $row['role'];
        if (!isset($permissions[$role])) {
            $permissions[$role] = [];
        }
        $permissions[$role][$row['permission_key']] = (int)$row['has_access'];
    }
    $result->free();
}

$mysqli->close();

header('Content-Type: application/json');
echo json_encode($permissions, JSON_PRETTY_PRINT);
?>
