<?php
require_once __DIR__ . '/config.php';

echo "<h1>🔧 Corregir User ID de Reservas</h1>";

try {
    // Buscar reservas con user_id = 1 (admin) que pertenecen a juan perez
    $stmt = $pdo->query("
        SELECT id, email, client_name 
        FROM reservations 
        WHERE user_id = 1 
        AND email = 'brune.pelozo.12@gmail.com'
    ");
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($reservations) === 0) {
        echo "<p>No hay reservas para corregir.</p>";
    } else {
        echo "<p>Encontradas " . count($reservations) . " reservas para corregir:</p>";
        
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse; margin-bottom: 20px;'>";
        echo "<tr style='background: #ffc107; color: black;'>";
        echo "<th>Reserva ID</th><th>Cliente</th><th>Email</th><th>User ID Actual</th><th>User ID Correcto</th>";
        echo "</tr>";
        
        foreach ($reservations as $r) {
            echo "<tr>";
            echo "<td>#{$r['id']}</td>";
            echo "<td>{$r['client_name']}</td>";
            echo "<td>{$r['email']}</td>";
            echo "<td style='color: red;'><strong>1 (admin)</strong></td>";
            echo "<td style='color: green;'><strong>2 (juan perez)</strong></td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        // Actualizar las reservas
        $stmt = $pdo->prepare("
            UPDATE reservations 
            SET user_id = 2 
            WHERE user_id = 1 
            AND email = 'brune.pelozo.12@gmail.com'
        ");
        $stmt->execute();
        
        $updated = $stmt->rowCount();
        
        echo "<div style='padding: 20px; background: #4caf50; color: white; border-radius: 8px; margin: 20px 0;'>";
        echo "<h2>✅ ¡Corrección Exitosa!</h2>";
        echo "<p>Se actualizaron <strong>{$updated}</strong> reservas.</p>";
        echo "<p>Ahora todas las reservas de <strong>brune.pelozo.12@gmail.com</strong> tienen <strong>user_id = 2</strong></p>";
        echo "</div>";
        
        // Verificar
        echo "<h2>Verificación:</h2>";
        $stmt = $pdo->query("
            SELECT id, user_id, client_name, email 
            FROM reservations 
            WHERE email = 'brune.pelozo.12@gmail.com' 
            ORDER BY id DESC
        ");
        $updated_reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr style='background: #2e7d32; color: white;'>";
        echo "<th>ID</th><th>User ID</th><th>Cliente</th><th>Email</th><th>Estado</th>";
        echo "</tr>";
        
        foreach ($updated_reservations as $r) {
            $style = $r['user_id'] == 2 ? 'color: green; font-weight: bold;' : 'color: red;';
            $icon = $r['user_id'] == 2 ? '✅' : '❌';
            echo "<tr>";
            echo "<td>#{$r['id']}</td>";
            echo "<td style='{$style}'>{$icon} {$r['user_id']}</td>";
            echo "<td>{$r['client_name']}</td>";
            echo "<td>{$r['email']}</td>";
            echo "<td>" . ($r['user_id'] == 2 ? '<strong>✅ CORRECTO</strong>' : '<strong>❌ INCORRECTO</strong>') . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        echo "<br><div style='padding: 15px; background: #e3f2fd; border-left: 4px solid #2196f3; border-radius: 4px;'>";
        echo "<h3>📋 Próximos pasos:</h3>";
        echo "<ol>";
        echo "<li>Cerrá esta pestaña</li>";
        echo "<li>Andá a <strong>Mis Reservas</strong> en el sitio</li>";
        echo "<li>Recargá la página (Ctrl+F5)</li>";
        echo "<li>¡Ahora deberías ver tus {$updated} reservas!</li>";
        echo "</ol>";
        echo "</div>";
    }
    
} catch (PDOException $e) {
    echo "<div style='padding: 20px; background: #f44336; color: white; border-radius: 8px;'>";
    echo "<h2>❌ Error</h2>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}
?>