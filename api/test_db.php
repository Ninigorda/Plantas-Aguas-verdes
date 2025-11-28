<?php
/**
 * Script de diagnóstico para el sistema de reservas
 * Ejecutar desde: http://localhost/vivero/api/test_db.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>🔍 Diagnóstico del Sistema</h1>";
echo "<hr>";

// 1. Verificar archivo config
echo "<h2>1. Config.php</h2>";
if (file_exists(__DIR__ . '/config.php')) {
    echo "✅ config.php existe<br>";
    require_once __DIR__ . '/config.php';
    echo "✅ config.php cargado<br>";
} else {
    echo "❌ config.php NO encontrado<br>";
    die();
}

// 2. Verificar conexión a BD
echo "<h2>2. Conexión a Base de Datos</h2>";
try {
    echo "Host: " . DB_HOST . "<br>";
    echo "Database: " . DB_NAME . "<br>";
    echo "User: " . DB_USER . "<br>";
    
    if (isset($pdo)) {
        echo "✅ Conexión PDO establecida<br>";
    } else {
        echo "❌ Variable \$pdo no definida<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// 3. Verificar tablas
echo "<h2>3. Tablas de la Base de Datos</h2>";
try {
    // Verificar tabla users
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Tabla 'users' existe<br>";
        
        // Contar usuarios
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
        $result = $stmt->fetch();
        echo "  → " . $result['count'] . " usuarios registrados<br>";
    } else {
        echo "❌ Tabla 'users' NO existe<br>";
    }
    
    // Verificar tabla products
    $stmt = $pdo->query("SHOW TABLES LIKE 'products'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Tabla 'products' existe<br>";
        
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM products");
        $result = $stmt->fetch();
        echo "  → " . $result['count'] . " productos<br>";
    } else {
        echo "❌ Tabla 'products' NO existe<br>";
    }
    
    // Verificar tabla reservations
    $stmt = $pdo->query("SHOW TABLES LIKE 'reservations'");
    if ($stmt->rowCount() > 0) {
        echo "✅ Tabla 'reservations' existe<br>";
        
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM reservations");
        $result = $stmt->fetch();
        echo "  → " . $result['count'] . " reservas<br>";
        
        // Verificar estructura
        echo "<br><strong>Estructura de 'reservations':</strong><br>";
        $stmt = $pdo->query("DESCRIBE reservations");
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Default</th></tr>";
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ Tabla 'reservations' NO existe<br>";
    }
    
    // Verificar tabla reservation_items
    $stmt = $pdo->query("SHOW TABLES LIKE 'reservation_items'");
    if ($stmt->rowCount() > 0) {
        echo "<br>✅ Tabla 'reservation_items' existe<br>";
        
        // Verificar estructura
        echo "<br><strong>Estructura de 'reservation_items':</strong><br>";
        $stmt = $pdo->query("DESCRIBE reservation_items");
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Campo</th><th>Tipo</th><th>Null</th><th>Default</th></tr>";
        while ($row = $stmt->fetch()) {
            echo "<tr>";
            echo "<td>" . $row['Field'] . "</td>";
            echo "<td>" . $row['Type'] . "</td>";
            echo "<td>" . $row['Null'] . "</td>";
            echo "<td>" . ($row['Default'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ Tabla 'reservation_items' NO existe<br>";
    }
    
} catch (PDOException $e) {
    echo "❌ Error consultando tablas: " . $e->getMessage() . "<br>";
}

// 4. Verificar sesión
echo "<h2>4. Sesión PHP</h2>";
session_start();
if (session_status() === PHP_SESSION_ACTIVE) {
    echo "✅ Sesión activa<br>";
    if (isset($_SESSION['user_id'])) {
        echo "  → User ID en sesión: " . $_SESSION['user_id'] . "<br>";
        echo "  → Role: " . ($_SESSION['user_role'] ?? 'N/A') . "<br>";
    } else {
        echo "  → No hay usuario en sesión<br>";
    }
} else {
    echo "❌ Sesión NO activa<br>";
}

// 5. Verificar constantes
echo "<h2>5. Constantes del Sistema</h2>";
echo "DEPOSIT_THRESHOLD: " . (defined('DEPOSIT_THRESHOLD') ? DEPOSIT_THRESHOLD : '❌ NO DEFINIDA') . "<br>";
echo "DEPOSIT_PERCENTAGE: " . (defined('DEPOSIT_PERCENTAGE') ? DEPOSIT_PERCENTAGE : '❌ NO DEFINIDA') . "<br>";
echo "RESERVATION_DAYS: " . (defined('RESERVATION_DAYS') ? RESERVATION_DAYS : '❌ NO DEFINIDA') . "<br>";
echo "WHATSAPP_NUMBER: " . (defined('WHATSAPP_NUMBER') ? WHATSAPP_NUMBER : '❌ NO DEFINIDA') . "<br>";
echo "MERCADOPAGO_LINK: " . (defined('MERCADOPAGO_LINK') ? MERCADOPAGO_LINK : '❌ NO DEFINIDA') . "<br>";

// 6. Test de INSERT
echo "<h2>6. Test de Reserva (Simulación)</h2>";
try {
    // Simular datos de una reserva
    $testData = [
        'user_id' => 1, // Asumiendo que existe
        'client_name' => 'Test Usuario',
        'email' => 'test@test.com',
        'phone' => '1234567890',
        'total' => 5000,
        'deposit' => 0,
        'status' => 'confirmed',
        'expiry_date' => date('Y-m-d H:i:s', strtotime('+4 days'))
    ];
    
    echo "Intentando INSERT de prueba...<br>";
    echo "<pre>" . print_r($testData, true) . "</pre>";
    
    $stmt = $pdo->prepare("
        INSERT INTO reservations 
        (user_id, client_name, email, phone, total, deposit, status, expiry_date) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    echo "✅ Prepared statement creado<br>";
    echo "<strong>NOTA: No se ejecutará el INSERT de prueba para no crear datos basura</strong><br>";
    
} catch (PDOException $e) {
    echo "❌ Error en test de INSERT: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h2>📝 Conclusión</h2>";
echo "<p>Si todos los checks están en ✅, la base de datos está correctamente configurada.</p>";
echo "<p><strong>Próximo paso:</strong> Intentar crear una reserva real desde el sitio y revisar los logs.</p>";
echo "<p><strong>Logs de PHP:</strong> Buscar en /var/log/php_errors.log o similar</p>";

?>