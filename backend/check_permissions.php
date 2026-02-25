<?php
// Script temporal para revisar permisos en la base de datos

$mysqli = new mysqli('localhost', 'root', '', 'cotizador2');

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$mysqli->set_charset('utf8');

echo "=== PERMISOS POR ROL ===\n\n";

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

if ($result) {
    $current_role = '';
    while ($row = $result->fetch_assoc()) {
        if ($current_role != $row['role']) {
            $current_role = $row['role'];
            echo "\n--- ROL: " . strtoupper($current_role) . " ---\n";
        }
        
        $access = $row['has_access'] == 1 ? '✓ PERMITIDO' : '✗ DENEGADO';
        echo sprintf("  %-20s %s\n", $row['permission_key'], $access);
    }
    
    $result->free();
} else {
    echo "Error en la consulta: " . $mysqli->error . "\n";
}

echo "\n\n=== RESUMEN POR ROL ===\n\n";

$roles = ['admin', 'supervisor', 'vendedor'];
foreach ($roles as $role) {
    $query = "
    SELECT 
        COUNT(*) as total,
        SUM(has_access) as permitidos
    FROM role_permissions
    WHERE role = '$role'
    ";
    
    $result = $mysqli->query($query);
    if ($result && $row = $result->fetch_assoc()) {
        echo sprintf("%-12s: %d/%d permisos activos\n", 
            strtoupper($role), 
            $row['permitidos'], 
            $row['total']
        );
        $result->free();
    }
}

$mysqli->close();
?>
