<?php
/**
 * Script para resetear la contraseña del administrador
 * Ejecutar este archivo una sola vez desde el navegador: http://localhost/vivero/api/fix_admin_password.php
 */

require_once __DIR__ . '/config.php';

// Contraseña deseada
$newPassword = 'admin123';

// Generar hash
$passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

try {
    // Verificar si existe el usuario admin
    $stmt = $pdo->prepare("SELECT id, email FROM users WHERE email = 'admin@vivero.com'");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        // Actualizar contraseña
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = 'admin@vivero.com'");
        $stmt->execute([$passwordHash]);
        
        echo "✅ Contraseña actualizada exitosamente<br><br>";
        echo "Email: admin@vivero.com<br>";
        echo "Contraseña: admin123<br><br>";
        echo "Hash generado: " . $passwordHash . "<br><br>";
        echo "<a href='../admin_login.html'>Ir al panel de administración</a>";
    } else {
        // Crear usuario admin si no existe
        $stmt = $pdo->prepare("
            INSERT INTO users (name, email, phone, password, role) 
            VALUES ('Administrador', 'admin@vivero.com', '1170603043', ?, 'admin')
        ");
        $stmt->execute([$passwordHash]);
        
        echo "✅ Usuario administrador creado exitosamente<br><br>";
        echo "Email: admin@vivero.com<br>";
        echo "Contraseña: admin123<br><br>";
        echo "Hash generado: " . $passwordHash . "<br><br>";
        echo "<a href='../admin_login.html'>Ir al panel de administración</a>";
    }
    
    // Verificar que funcione
    echo "<hr>";
    echo "<h3>Verificación:</h3>";
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = 'admin@vivero.com'");
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user && password_verify('admin123', $user['password'])) {
        echo "✅ Verificación exitosa: La contraseña es correcta<br>";
        echo "ID: " . $user['id'] . "<br>";
        echo "Rol: " . $user['role'] . "<br>";
    } else {
        echo "❌ Error: La verificación falló<br>";
    }
    
    echo "<br><br><strong>IMPORTANTE: Elimina este archivo después de usarlo por seguridad</strong>";
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>