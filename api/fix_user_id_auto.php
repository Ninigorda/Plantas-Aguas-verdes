<?php
session_start();
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Acceso no permitido');
}

$email = $_POST['email'] ?? null;
$correctUserId = $_POST['correct_user_id'] ?? null;

if (!$email || !$correctUserId) {
    die('Datos incompletos');
}

echo "<h1>🔧 Corrección de User ID</h1>";

try {
    // Verificar que el email y user_id coinciden con la sesión
    if ($_SESSION['user_email'] !== $email || $_SESSION['user_id'] != $correctUserId) {
        die('❌ Error: Los datos no coinciden con tu sesión');
    }
    
    echo "<h2>Actualizando reservas...</h2>";
    
    // Buscar reservas con el email pero user_id incorrecto
    $stmt = $pdo->prepare("
        SELECT id, user_id, client_name, email, status 
        FROM reservations 
        WHERE email = ? AND user_id != ?
    ");
    $stmt->execute([$email, $correctUserId]);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($reservations) === 0) {
        echo "<p>No hay reservas para corregir.</p>";
        exit;
    }
    
    echo "<p>Encontradas <strong>" . count($reservations) . "</strong> reservas para actualizar:</p>";
    
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse; margin: 20px 0;'>";
    echo "<tr style='background: #2e7d32; color: white;'>";
    echo "<th>ID</th><th>User ID Anterior</th><th>User ID Nuevo</th><th>Email</th><th>Status</th>";
    echo "</tr>";
    
    foreach ($reservations as $r) {
        echo "<tr>";
        echo "<td>#{$r['id']}</td>";
        echo "<td style='color: red;'>{$r['user_id']}</td>";
        echo "<td style='color: green;'><strong>$correctUserId</strong></td>";
        echo "<td>{$r['email']}</td>";
        echo "<td>{$r['status']}</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Realizar la actualización
    $stmt = $pdo->prepare("
        UPDATE reservations 
        SET user_id = ? 
        WHERE email = ? AND user_id != ?
    ");
    $stmt->execute([$correctUserId, $email, $correctUserId]);
    
    $updated = $stmt->rowCount();
    
    echo "<div style='background: #4caf50; color: white; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h2>✅ ¡Corrección Exitosa!</h2>";
    echo "<p>Se actualizaron <strong>$updated</strong> reservas.</p>";
    echo "<p>Ahora todas tus reservas tienen <strong>user_id = $correctUserId</strong></p>";
    echo "</div>";
    
    // Verificar
    echo "<h2>Verificación:</h2>";
    $stmt = $pdo->prepare("
        SELECT id, user_id, client_name, email, status 
        FROM reservations 
        WHERE email = ?
        ORDER BY id DESC
    ");
    $stmt->execute([$email]);
    $allReservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr style='background: #2e7d32; color: white;'>";
    echo "<th>ID</th><th>User ID</th><th>Cliente</th><th>Status</th><th>Estado</th>";
    echo "</tr>";
    
    foreach ($allReservations as $r) {
        $isCorrect = $r['user_id'] == $correctUserId;
        $bgColor = $isCorrect ? '#e8f5e9' : '#ffebee';
        $icon = $isCorrect ? '✅' : '❌';
        
        echo "<tr style='background: $bgColor;'>";
        echo "<td>#{$r['id']}</td>";
        echo "<td><strong>{$r['user_id']}</strong></td>";
        echo "<td>{$r['client_name']}</td>";
        echo "<td>{$r['status']}</td>";
        echo "<td>$icon</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<br><div style='padding: 15px; background: #e3f2fd; border-left: 4px solid #2196f3; border-radius: 4px;'>";
    echo "<h3>📋 Próximos pasos:</h3>";
    echo "<ol>";
    echo "<li>Andá a <strong>Mis Reservas</strong></li>";
    echo "<li>Recargá la página (Ctrl+F5)</li>";
    echo "<li>Ahora deberías ver todas tus $updated reservas</li>";
    echo "<li>Intentá subir un comprobante - ahora debería funcionar</li>";
    echo "</ol>";
    echo "</div>";
    
    echo "<br><p style='text-align: center;'>";
    echo "<a href='../mis_reservas.html' style='background: #2196f3; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block;'>";
    echo "➡️ Ir a Mis Reservas";
    echo "</a>";
    echo "</p>";
    
} catch (PDOException $e) {
    echo "<div style='background: #f44336; color: white; padding: 20px; border-radius: 8px;'>";
    echo "<h2>❌ Error</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}
?>