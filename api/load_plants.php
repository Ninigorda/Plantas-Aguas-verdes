<?php
/**
 * Script para cargar todas las plantas automáticamente
 * con imágenes de Unsplash
 * 
 * EJECUTAR UNA SOLA VEZ desde: http://localhost/tu-proyecto/api/load_plants.php
 */

require_once __DIR__ . '/config.php';

echo "<h1>🌿 Carga Automática de Plantas</h1>";
echo "<p>Este script va a cargar todas las plantas con sus imágenes automáticas.</p>";

// Datos de las plantas
$plantas = [
    ['nombre' => 'Violeta africana', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 3500],
    ['nombre' => 'Philodendro Birkin', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 8500],
    ['nombre' => 'Anthurium', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 6500],
    ['nombre' => 'Bromelia roja', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 5500],
    ['nombre' => 'Gomero mini', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 4500],
    ['nombre' => 'Marginata tricolor', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 7000],
    ['nombre' => 'Syngonium', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 3800],
    ['nombre' => 'Dracena rubra', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 6200],
    ['nombre' => 'Chamaedorea', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 5800],
    ['nombre' => 'Marginata', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 6500],
    ['nombre' => 'Oreja de elefante', 'categoria' => 'Exterior', 'temporada' => 'Primavera-Verano', 'precio' => 9500],
    ['nombre' => 'Sansevieria', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 4200],
    ['nombre' => 'Pandurata', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 12000],
    ['nombre' => 'Alocasia dragon', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 11500],
    ['nombre' => 'Monstera', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 8900],
    ['nombre' => 'Estrella federal', 'categoria' => 'Interior', 'temporada' => 'Invierno', 'precio' => 4500],
    ['nombre' => 'Calathea', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 5200],
    ['nombre' => 'Croton', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 6800],
    ['nombre' => 'Hypoestes', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 2800],
    ['nombre' => 'Asplenium', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 4800],
    ['nombre' => 'Nidularium', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 5200],
    ['nombre' => 'Fitonia', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 2500],
    ['nombre' => 'Orquídea Dendrobium', 'categoria' => 'Interior', 'temporada' => 'Primavera', 'precio' => 8500],
    ['nombre' => 'Palmito', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 7500],
    ['nombre' => 'Aphelandra', 'categoria' => 'Interior', 'temporada' => 'Verano', 'precio' => 5800],
    ['nombre' => 'Alocasia Wentii', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 10500],
    ['nombre' => 'Dieffenbachia', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 4500],
    ['nombre' => 'Calathea fasciata', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 6200],
    ['nombre' => 'Nolina', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 8900],
    ['nombre' => 'Lucky bamboo', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 3200],
    ['nombre' => 'Strelitzia nicolai', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 15000],
    ['nombre' => 'Palo de agua', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 7800],
    ['nombre' => 'Aglaonema', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 5500],
    ['nombre' => 'Pothos', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 3500],
    ['nombre' => 'Cordatum', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 4200],
    ['nombre' => 'Peperomia', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 3200],
    ['nombre' => 'Alocasia low rider', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 9800],
    ['nombre' => 'Calathea macoyana', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 6500],
    ['nombre' => 'Alocasia cucullata', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 8500],
    ['nombre' => 'Alocasia imperial red', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 12500],
    ['nombre' => 'Sansevieria enana', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 3500],
    ['nombre' => 'Ficus Audrey', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 11000],
    ['nombre' => 'Raphis', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 13500],
    ['nombre' => 'Alocasia Frydek', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 14500],
    ['nombre' => 'Lavanda stoechas', 'categoria' => 'Exterior', 'temporada' => 'Primavera', 'precio' => 4500],
    ['nombre' => 'Cissus', 'categoria' => 'Interior', 'temporada' => 'Primavera-Verano', 'precio' => 4800],
    ['nombre' => 'Orquídea Phalaenopsis', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 7500],
    ['nombre' => 'Zamioculca', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 6800],
    ['nombre' => 'Aralia', 'categoria' => 'Interior', 'temporada' => 'Todo el año', 'precio' => 7200],
    ['nombre' => 'Rosa del desierto', 'categoria' => 'Exterior', 'temporada' => 'Primavera-Verano', 'precio' => 8500],
];

// Función para generar URL de imagen de Unsplash
function getPlantImageUrl($nombre) {
    $search = urlencode($nombre . " plant");
    return "https://source.unsplash.com/800x800/?{$search}";
}

echo "<h2>Procesando plantas...</h2>";
echo "<table border='1' cellpadding='8' style='border-collapse: collapse; width: 100%;'>";
echo "<tr style='background: #2e7d32; color: white;'>";
echo "<th>Planta</th><th>Categoría</th><th>Temporada</th><th>Precio</th><th>Imagen</th><th>Estado</th>";
echo "</tr>";

$insertados = 0;
$errores = 0;

foreach ($plantas as $planta) {
    $imageUrl = getPlantImageUrl($planta['nombre']);
    
    try {
        // Verificar si ya existe
        $stmt = $pdo->prepare("SELECT id FROM products WHERE name = ?");
        $stmt->execute([$planta['nombre']]);
        
        if ($stmt->fetch()) {
            echo "<tr style='background: #fff3cd;'>";
            echo "<td>{$planta['nombre']}</td>";
            echo "<td>{$planta['categoria']}</td>";
            echo "<td>{$planta['temporada']}</td>";
            echo "<td>\${$planta['precio']}</td>";
            echo "<td><img src='{$imageUrl}' style='width: 50px; height: 50px; object-fit: cover; border-radius: 4px;'></td>";
            echo "<td>⚠️ Ya existe</td>";
            echo "</tr>";
            continue;
        }
        
        // Insertar planta
        $stmt = $pdo->prepare("
            INSERT INTO products (name, description, category, season, price, image, stock_available)
            VALUES (?, ?, ?, ?, ?, ?, 1)
        ");
        
        $descripcion = "Hermosa planta de {$planta['categoria']}. Disponible en {$planta['temporada']}.";
        
        $stmt->execute([
            $planta['nombre'],
            $descripcion,
            $planta['categoria'],
            $planta['temporada'],
            $planta['precio'],
            $imageUrl
        ]);
        
        echo "<tr style='background: #e8f5e9;'>";
        echo "<td><strong>{$planta['nombre']}</strong></td>";
        echo "<td>{$planta['categoria']}</td>";
        echo "<td>{$planta['temporada']}</td>";
        echo "<td>\${$planta['precio']}</td>";
        echo "<td><img src='{$imageUrl}' style='width: 50px; height: 50px; object-fit: cover; border-radius: 4px;'></td>";
        echo "<td>✅ Insertado</td>";
        echo "</tr>";
        
        $insertados++;
        
    } catch (PDOException $e) {
        echo "<tr style='background: #ffebee;'>";
        echo "<td>{$planta['nombre']}</td>";
        echo "<td colspan='4'>Error: {$e->getMessage()}</td>";
        echo "<td>❌ Error</td>";
        echo "</tr>";
        $errores++;
    }
}

echo "</table>";

echo "<div style='padding: 2rem; background: #e8f5e9; border-radius: 8px; margin: 2rem 0;'>";
echo "<h2>✅ Proceso Completado</h2>";
echo "<p><strong>Plantas insertadas:</strong> $insertados</p>";
echo "<p><strong>Errores:</strong> $errores</p>";
echo "<p><strong>Total procesadas:</strong> " . count($plantas) . "</p>";
echo "</div>";

echo "<div style='padding: 1.5rem; background: #e3f2fd; border-radius: 8px; margin: 2rem 0;'>";
echo "<h3>📋 Próximos pasos:</h3>";
echo "<ol>";
echo "<li>Ir al catálogo del sitio y verificar que las plantas se ven correctamente</li>";
echo "<li>Desde el panel admin, podés editar descripciones más detalladas</li>";
echo "<li>Las imágenes se cargan automáticamente de Unsplash</li>";
echo "<li><strong>NO ejecutes este script de nuevo</strong> o tendrás plantas duplicadas</li>";
echo "</ol>";
echo "</div>";

echo "<p style='text-align: center; margin: 2rem 0;'>";
echo "<a href='../catalogo.html' style='background: #2e7d32; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 8px; display: inline-block;'>";
echo "🌿 Ver Catálogo";
echo "</a>";
echo "</p>";

?>