<?php
// Script para generar reporte de permisos en Markdown

$mysqli = new mysqli('localhost', 'root', '', 'cotizador2');

if ($mysqli->connect_error) {
    die("Error de conexión: " . $mysqli->connect_error);
}

$mysqli->set_charset('utf8');

$query = "
SELECT 
    role,
    permission_key,
    has_access
FROM role_permissions
ORDER BY 
    permission_key,
    FIELD(role, 'admin', 'supervisor', 'vendedor')
";

$result = $mysqli->query($query);

$permisos = [];
$roles = ['admin', 'supervisor', 'vendedor'];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $permission = $row['permission_key'];
        $role = $row['role'];
        $access = (int)$row['has_access'];
        
        if (!isset($permisos[$permission])) {
            $permisos[$permission] = [];
        }
        $permisos[$permission][$role] = $access;
    }
    $result->free();
}

// Generar reporte Markdown
$output = "# REPORTE DE PERMISOS POR ROL\n\n";
$output .= "Fecha: " . date('Y-m-d H:i:s') . "\n\n";
$output .= "## Tabla de Permisos\n\n";
$output .= "| Permiso | Admin | Supervisor | Vendedor |\n";
$output .= "|---------|-------|------------|----------|\n";

foreach ($permisos as $permission => $roleAccess) {
    $output .= "| " . $permission . " | ";
    
    foreach ($roles as $role) {
        $access = isset($roleAccess[$role]) && $roleAccess[$role] == 1 ? 'SI' : 'NO';
        $output .= $access . " | ";
    }
    
    $output .= "\n";
}

// Resumen por rol
$output .= "\n## Resumen por Rol\n\n";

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
        $output .= "### " . strtoupper($role) . "\n";
        $output .= "- Permisos activos: **{$row['permitidos']}/{$row['total']}**\n";
        
        // Listar permisos específicos
        $query2 = "SELECT permission_key, has_access FROM role_permissions WHERE role = '$role' ORDER BY permission_key";
        $result2 = $mysqli->query($query2);
        
        $permitidos = [];
        $denegados = [];
        
        while ($row2 = $result2->fetch_assoc()) {
            if ($row2['has_access'] == 1) {
                $permitidos[] = $row2['permission_key'];
            } else {
                $denegados[] = $row2['permission_key'];
            }
        }
        
        if (count($permitidos) > 0) {
            $output .= "- **Permitidos:** " . implode(', ', $permitidos) . "\n";
        }
        
        if (count($denegados) > 0) {
            $output .= "- **Denegados:** " . implode(', ', $denegados) . "\n";
        }
        
        $output .= "\n";
        
        $result->free();
        $result2->free();
    }
}

$mysqli->close();

// Guardar archivo
file_put_contents(__DIR__ . '/PERMISOS_ACTUAL.md', $output);
echo $output;
?>
