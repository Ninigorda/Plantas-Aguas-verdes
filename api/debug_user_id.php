<?php
session_start();
require_once __DIR__ . '/config.php';

echo "<h1>🔍 Debug: User ID vs Reservas</h1>";

echo "<h2>1. Sesión actual:</h2>";
echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
echo "<tr><th>Variable</th><th>Valor</th></tr>";
echo "<tr><td>user_id</td><td><strong>" . ($_SESSION['user_id'] ?? 'NULL') . "</strong></td></tr>";
echo "<tr><td>user_name</td><td>" . ($_SESSION['user_name'] ?? 'NULL') . "</td></tr>";
echo "<tr><td>user_email</td><td>" . ($_SESSION['user_email'] ?? 'NULL') . "</td></tr>";
echo "<tr><td>user_role</td><td>" . ($_SESSION['user_role'] ?? 'NULL') . "</td></tr>";
echo "</table>";

$currentUserId = $_SESSION['user_id'] ?? null;

if (!$currentUserId) {
    echo "<p style='color: red;'>❌ No hay sesión activa. Debes estar logueado.</p>";
    exit;
}

echo "<h2>2. Reservas en la base de datos:</h2>";

try {
    $stmt = $pdo->query("
        SELECT r.id, r.user_id, r.client_name, r.email, r.status, r.created_at,
               u.name as user_name, u.email as user_email
        FROM reservations r
        LEFT JOIN users u ON r.user_id = u.id
        ORDER BY r.id DESC
        LIMIT 10
    ");
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr style='background: #2e7d32; color: white;'>";
    echo "<th>Reserva ID</th><th>User ID</th><th>Usuario (BD)</th><th>Email (BD)</th><th>Cliente (reserva)</th><th>Email (reserva)</th><th>Status</th><th>¿Es tuya?</th>";
    echo "</tr>";
    
    foreach ($reservations as $r) {
        $isMine = $r['user_id'] == $currentUserId;
        $bgColor = $isMine ? '#e8f5e9' : '#ffebee';
        $checkMark = $isMine ? '✅ SÍ' : '❌ NO';
        
        echo "<tr style='background: $bgColor;'>";
        echo "<td><strong>#{$r['id']}</strong></td>";
        echo "<td><strong>{$r['user_id']}</strong></td>";
        echo "<td>{$r['user_name']}</td>";
        echo "<td>{$r['user_email']}</td>";
        echo "<td>{$r['client_name']}</td>";
        echo "<td>{$r['email']}</td>";
        echo "<td>{$r['status']}</td>";
        echo "<td><strong>$checkMark</strong></td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<br><h2>3. Diagnóstico:</h2>";
    
    // Contar cuántas reservas son del usuario actual
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM reservations WHERE user_id = ?");
    $stmt->execute([$currentUserId]);
    $myCount = $stmt->fetch()['count'];
    
    echo "<p>Estás logueado como <strong>user_id = $currentUserId</strong></p>";
    echo "<p>Tenés <strong>$myCount</strong> reservas con ese user_id</p>";
    
    // Ver si hay reservas con tu email pero otro user_id
    $myEmail = $_SESSION['user_email'] ?? '';
    if ($myEmail) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM reservations WHERE email = ? AND user_id != ?");
        $stmt->execute([$myEmail, $currentUserId]);
        $wrongUserIdCount = $stmt->fetch()['count'];
        
        if ($wrongUserIdCount > 0) {
            echo "<div style='background: #fff3cd; padding: 15px; border-radius: 8px; margin: 20px 0;'>";
            echo "<h3>⚠️ PROBLEMA ENCONTRADO:</h3>";
            echo "<p>Hay <strong>$wrongUserIdCount</strong> reservas con tu email (<strong>$myEmail</strong>) pero con un user_id diferente.</p>";
            echo "<p>Esto puede pasar si:</p>";
            echo "<ul>";
            echo "<li>Creaste las reservas estando logueado como admin</li>";
            echo "<li>Se creó un usuario duplicado</li>";
            echo "<li>El sistema asignó mal el user_id</li>";
            echo "</ul>";
            echo "<p><strong>Solución:</strong> Ejecutar el script de corrección para actualizar el user_id de esas reservas.</p>";
            echo "</div>";
            
            // Mostrar las reservas problemáticas
            echo "<h3>Reservas con tu email pero user_id incorrecto:</h3>";
            $stmt = $pdo->prepare("
                SELECT id, user_id, client_name, email, status 
                FROM reservations 
                WHERE email = ? AND user_id != ?
                ORDER BY id DESC
            ");
            $stmt->execute([$myEmail, $currentUserId]);
            $wrongReservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
            echo "<tr style='background: #ff9800; color: white;'>";
            echo "<th>ID</th><th>User ID Actual</th><th>User ID Correcto</th><th>Email</th><th>Status</th>";
            echo "</tr>";
            
            foreach ($wrongReservations as $wr) {
                echo "<tr>";
                echo "<td>#{$wr['id']}</td>";
                echo "<td style='color: red;'><strong>{$wr['user_id']}</strong></td>";
                echo "<td style='color: green;'><strong>$currentUserId</strong></td>";
                echo "<td>{$wr['email']}</td>";
                echo "<td>{$wr['status']}</td>";
                echo "</tr>";
            }
            
            echo "</table>";
            
            echo "<br><form method='POST' action='fix_user_id_auto.php' style='margin: 20px 0;'>";
            echo "<input type='hidden' name='email' value='$myEmail'>";
            echo "<input type='hidden' name='correct_user_id' value='$currentUserId'>";
            echo "<button type='submit' style='background: #4caf50; color: white; padding: 12px 24px; border: none; border-radius: 8px; font-size: 16px; cursor: pointer;'>";
            echo "🔧 Corregir Automáticamente";
            echo "</button>";
            echo "</form>";
        } else {
            echo "<div style='background: #e8f5e9; padding: 15px; border-radius: 8px;'>";
            echo "<h3>✅ Todo está bien</h3>";
            echo "<p>Todas tus reservas tienen el user_id correcto.</p>";
            echo "</div>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>