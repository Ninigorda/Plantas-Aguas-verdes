<?php
/**
 * Script para limpiar las URLs de Unsplash y poner placeholders temporales
 * Ejecutar una sola vez: http://localhost/tu-proyecto/api/clear_unsplash_urls.php
 */

require_once __DIR__ . '/config.php';

echo "<!DOCTYPE html>
<html lang='es'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Limpiar URLs de Unsplash</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            background: #f5f5f5;
        }
        h1 { color: #2e7d32; }
        .info-box {
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1.5rem 0;
            border-left: 4px solid;
        }
        .success { background: #e8f5e9; border-color: #4caf50; }
        .warning { background: #fff3cd; border-color: #ff9800; }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin: 2rem 0;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: #2e7d32;
            color: white;
        }
        .btn {
            background: #2e7d32;
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 8px;
            display: inline-block;
            margin: 0.5rem;
        }
    </style>
</head>
<body>";

echo "<h1>🧹 Limpiar URLs de Unsplash</h1>";

try {
    // Contar cuántas plantas tienen URLs de Unsplash
    $stmt = $pdo->query("
        SELECT COUNT(*) as count 
        FROM products 
        WHERE image LIKE '%unsplash%'
    ");
    $count = $stmt->fetch()['count'];
    
    echo "<div class='info-box warning'>";
    echo "<h2>📊 Análisis</h2>";
    echo "<p>Encontradas <strong>$count</strong> plantas con URLs de Unsplash.</p>";
    echo "<p>Estas URLs no funcionan bien y serán reemplazadas con un placeholder temporal.</p>";
    echo "<p><strong>Después podrás subir las imágenes reales desde el panel de administración.</strong></p>";
    echo "</div>";
    
    if ($count > 0) {
        // Obtener todas las plantas con Unsplash
        $stmt = $pdo->query("
            SELECT id, name, category, image 
            FROM products 
            WHERE image LIKE '%unsplash%'
            ORDER BY name
        ");
        $plants = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo "<h2>Plantas a actualizar:</h2>";
        echo "<table>";
        echo "<thead><tr>";
        echo "<th>ID</th><th>Nombre</th><th>Categoría</th><th>Estado</th>";
        echo "</tr></thead>";
        echo "<tbody>";
        
        $updated = 0;
        
        foreach ($plants as $plant) {
            // Usar un placeholder genérico (data URL de una imagen pequeña)
            // O simplemente null para que el frontend muestre el placeholder
            $placeholderImage = null;
            
            $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE id = ?");
            $stmt->execute([$placeholderImage, $plant['id']]);
            
            echo "<tr>";
            echo "<td>{$plant['id']}</td>";
            echo "<td><strong>{$plant['name']}</strong></td>";
            echo "<td>{$plant['category']}</td>";
            echo "<td>✅ Limpiado</td>";
            echo "</tr>";
            
            $updated++;
        }
        
        echo "</tbody></table>";
        
        echo "<div class='info-box success'>";
        echo "<h2>✅ Proceso Completado</h2>";
        echo "<p><strong>$updated</strong> plantas actualizadas.</p>";
        echo "<p>Ahora todas las plantas mostrarán un placeholder hasta que subas sus imágenes reales.</p>";
        echo "</div>";
    }
    
    echo "<div class='info-box' style='background: #e3f2fd; border-left: 4px solid #2196f3;'>";
    echo "<h3>📋 Próximos Pasos</h3>";
    echo "<ol>";
    echo "<li><strong>Recargá tu catálogo</strong> (Ctrl + F5) - verás placeholders 🌿</li>";
    echo "<li><strong>Andá al panel de administración</strong></li>";
    echo "<li><strong>Editá cada planta</strong> y subí su imagen real</li>";
    echo "<li>Las imágenes se guardarán en <code>uploads/products/</code></li>";
    echo "</ol>";
    echo "</div>";
    
    echo "<div style='text-align: center; margin: 2rem 0;'>";
    echo "<a href='../catalogo.html' class='btn'>🌿 Ver Catálogo</a>";
    echo "<a href='../admin.html' class='btn' style='background: #1976d2;'>⚙️ Panel Admin</a>";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "<div class='info-box' style='background: #ffebee; border-left: 4px solid #f44336;'>";
    echo "<h2>❌ Error</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div>";
}

echo "</body></html>";
?>