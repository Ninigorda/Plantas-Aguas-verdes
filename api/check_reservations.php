<?php
require_once __DIR__ . '/config.php';

echo "<h1>🔍 Verificar Reservas en Base de Datos</h1>";

try {
    // Ver todas las reservas
    $stmt = $pdo->query("SELECT id, user_id, client_name, email, total, status, created_at FROM reservations ORDER BY id DESC LIMIT 10");
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h2>Últimas 10 Reservas:</h2>";
    
    if (count($reservations) === 0) {
        echo "<p style='color: red;'>❌ No hay reservas en la base de datos</p>";
    } else {
        echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
        echo "<tr style='background: #2e7d32; color: white;'>";
        echo "<th>ID</th><th>User ID</th><th>Cliente</th><th>Email</th><th>Total</th><th>Status</th><th>Fecha</th>";
        echo "</tr>";
        
        foreach ($reservations as $r) {
            $userIdColor = $r['user_id'] ? 'black' : 'red';
            echo "<tr>";
            echo "<td><strong>#{$r['id']}</strong></td>";
            echo "<td style='color: {$userIdColor};'><strong>" . ($r['user_id'] ?? 'NULL') . "</strong></td>";
            echo "<td>{$r['client_name']}</td>";
            echo "<td>{$r['email']}</td>";
            echo "<td>\${$r['total']}</td>";
            echo "<td>{$r['status']}</td>";
            echo "<td>" . date('d/m/Y H:i', strtotime($r['created_at'])) . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
    
    // Ver usuarios
    echo "<br><h2>Usuarios en el sistema:</h2>";
    $stmt = $pdo->query("SELECT id, name, email, role FROM users ORDER BY id");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
    echo "<tr style='background: #2e7d32; color: white;'>";
    echo "<th>ID</th><th>Nombre</th><th>Email</th><th>Role</th>";
    echo "</tr>";
    
    foreach ($users as $u) {
        echo "<tr>";
        echo "<td><strong>{$u['id']}</strong></td>";
        echo "<td>{$u['name']}</td>";
        echo "<td>{$u['email']}</td>";
        echo "<td>{$u['role']}</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    // Verificar si la última reserva tiene items
    if (count($reservations) > 0) {
        $lastReservation = $reservations[0];
        echo "<br><h2>Items de la última reserva (#{$lastReservation['id']}):</h2>";
        
        $stmt = $pdo->prepare("SELECT * FROM reservation_items WHERE reservation_id = ?");
        $stmt->execute([$lastReservation['id']]);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (count($items) === 0) {
            echo "<p style='color: red;'>❌ Esta reserva NO tiene items</p>";
        } else {
            echo "<table border='1' cellpadding='8' style='border-collapse: collapse;'>";
            echo "<tr style='background: #2e7d32; color: white;'>";
            echo "<th>Producto</th><th>Cantidad</th><th>Precio Unit.</th><th>Subtotal</th>";
            echo "</tr>";
            
            foreach ($items as $item) {
                $subtotal = $item['quantity'] * $item['unit_price'];
                echo "<tr>";
                echo "<td>{$item['product_name']}</td>";
                echo "<td>{$item['quantity']}</td>";
                echo "<td>\${$item['unit_price']}</td>";
                echo "<td>\$" . number_format($subtotal, 2) . "</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        }
    }
    
    echo "<br><hr>";
    echo "<h3>📊 Resumen:</h3>";
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM reservations");
    $count = $stmt->fetch()['count'];
    echo "<p>Total de reservas: <strong>{$count}</strong></p>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM reservations WHERE user_id IS NULL");
    $nullCount = $stmt->fetch()['count'];
    if ($nullCount > 0) {
        echo "<p style='color: red;'>⚠️ Reservas con user_id NULL: <strong>{$nullCount}</strong></p>";
    }
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>