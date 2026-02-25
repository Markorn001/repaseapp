<?php
/**
 * Script de Verificación de Permisos
 * Valida que cada rol tenga los permisos correctos según la especificación
 */

$mysqli = new mysqli('localhost', 'root', '', 'cotizador2');

if ($mysqli->connect_error) {
    die("❌ Error de conexión: " . $mysqli->connect_error . "\n");
}

$mysqli->set_charset('utf8');

echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║       VERIFICACIÓN DE PERMISOS - COTIZADOR SYSTEM         ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

// Configuración esperada según la especificación
$expected_permissions = [
    'admin' => [
        'dashboard' => 1,
        'quotations' => 1,
        'orders' => 1,
        'inventory' => 1,
        'exit_passes' => 1,
        'brands' => 1,
        'clients' => 1,
        'suppliers' => 1,
        'settings' => 1,
    ],
    'supervisor' => [
        'dashboard' => 1,
        'quotations' => 1,
        'orders' => 1,
        'inventory' => 1,
        'exit_passes' => 1,
        'brands' => 1,
        'clients' => 1,
        'suppliers' => 1,
        'settings' => 0,
    ],
    'vendedor' => [
        'dashboard' => 1,
        'quotations' => 1,
        'orders' => 1,
        'inventory' => 1,
        'exit_passes' => 1,
        'brands' => 0,
        'clients' => 1,
        'suppliers' => 0,
        'settings' => 0,
    ],
];

$errors = [];
$warnings = [];

// Verificar cada rol
foreach ($expected_permissions as $role => $permissions) {
    echo "🔍 Verificando rol: " . strtoupper($role) . "\n";
    echo str_repeat('-', 60) . "\n";
    
    $active = 0;
    $total = count($permissions);
    
    foreach ($permissions as $permission_key => $expected_access) {
        $query = "SELECT has_access FROM role_permissions WHERE role = ? AND permission_key = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('ss', $role, $permission_key);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $actual_access = (int)$row['has_access'];
            
            $status_icon = $expected_access == 1 ? '✓' : '✗';
            $expected_text = $expected_access == 1 ? 'SI' : 'NO';
            $actual_text = $actual_access == 1 ? 'SI' : 'NO';
            
            if ($actual_access == $expected_access) {
                echo "  ✅ {$permission_key}: {$status_icon} {$expected_text}\n";
                if ($actual_access == 1) $active++;
            } else {
                echo "  ❌ {$permission_key}: Esperado {$expected_text}, encontrado {$actual_text}\n";
                $errors[] = "Rol '{$role}' - Permiso '{$permission_key}': Esperado {$expected_text}, encontrado {$actual_text}";
            }
        } else {
            echo "  ⚠️  {$permission_key}: NO EXISTE EN BD\n";
            $warnings[] = "Rol '{$role}' - Permiso '{$permission_key}': No existe en la base de datos";
        }
        
        $stmt->close();
    }
    
    echo "\n  📊 Resumen: {$active}/{$total} permisos activos\n\n";
}

// Verificar permisos no esperados
echo "🔍 Verificando permisos no esperados...\n";
echo str_repeat('-', 60) . "\n";

$query = "SELECT DISTINCT role, permission_key FROM role_permissions";
$result = $mysqli->query($query);

$unexpected = false;
while ($row = $result->fetch_assoc()) {
    $role = $row['role'];
    $permission = $row['permission_key'];
    
    if (!isset($expected_permissions[$role])) {
        echo "  ⚠️  Rol no esperado: {$role}\n";
        $warnings[] = "Rol '{$role}' existe en BD pero no está en la especificación";
        $unexpected = true;
    } elseif (!isset($expected_permissions[$role][$permission])) {
        echo "  ⚠️  Permiso no esperado: {$role} -> {$permission}\n";
        $warnings[] = "Permiso '{$permission}' para rol '{$role}' existe en BD pero no está en la especificación";
        $unexpected = true;
    }
}

if (!$unexpected) {
    echo "  ✅ No se encontraron permisos inesperados\n";
}
echo "\n";

// Resumen final
echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║                    RESUMEN DE VERIFICACIÓN                ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

if (count($errors) == 0 && count($warnings) == 0) {
    echo "✅ ✅ ✅ TODOS LOS PERMISOS ESTÁN CORRECTOS ✅ ✅ ✅\n\n";
    echo "La configuración de permisos coincide exactamente con la especificación.\n";
    echo "El sistema está listo para producción.\n";
} else {
    if (count($errors) > 0) {
        echo "❌ ERRORES ENCONTRADOS: " . count($errors) . "\n";
        echo str_repeat('-', 60) . "\n";
        foreach ($errors as $error) {
            echo "  • {$error}\n";
        }
        echo "\n";
    }
    
    if (count($warnings) > 0) {
        echo "⚠️  ADVERTENCIAS: " . count($warnings) . "\n";
        echo str_repeat('-', 60) . "\n";
        foreach ($warnings as $warning) {
            echo "  • {$warning}\n";
        }
        echo "\n";
    }
    
    echo "💡 RECOMENDACIÓN:\n";
    if (count($errors) > 0) {
        echo "  Ejecuta el script SQL para resetear permisos:\n";
        echo "  mysql -u root cotizador2 < backend/database/create_permissions_table.sql\n";
    }
}

echo "\n";

$mysqli->close();
?>
