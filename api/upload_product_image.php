<?php
/**
 * API para subir imágenes de productos
 * Este archivo maneja la carga de imágenes desde el panel de administrador
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Configuración
define('UPLOAD_DIR', '../uploads/products/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_TYPES', ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp']);

// Crear directorio si no existe
if (!file_exists(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

/**
 * Validar y sanitizar nombre de archivo
 */
function sanitizeFileName($filename) {
    // Obtener extensión
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    // Generar nombre único
    $newName = uniqid('product_', true) . '.' . $ext;
    
    return $newName;
}

/**
 * Validar tipo de archivo
 */
function validateFileType($file) {
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file);
    finfo_close($finfo);
    
    return in_array($mimeType, ALLOWED_TYPES);
}

/**
 * Procesar subida de imagen
 */
function handleUpload() {
    // Verificar que se envió un archivo
    if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
        return [
            'success' => false,
            'message' => 'No se recibió ningún archivo'
        ];
    }
    
    $file = $_FILES['image'];
    
    // Verificar errores de subida
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [
            'success' => false,
            'message' => 'Error al subir el archivo: ' . $file['error']
        ];
    }
    
    // Validar tamaño
    if ($file['size'] > MAX_FILE_SIZE) {
        return [
            'success' => false,
            'message' => 'El archivo es muy grande. Máximo ' . (MAX_FILE_SIZE / 1024 / 1024) . 'MB'
        ];
    }
    
    // Validar tipo MIME
    if (!validateFileType($file['tmp_name'])) {
        return [
            'success' => false,
            'message' => 'Tipo de archivo no permitido. Solo JPG, PNG, GIF y WebP'
        ];
    }
    
    // Generar nombre seguro
    $newFileName = sanitizeFileName($file['name']);
    $uploadPath = UPLOAD_DIR . $newFileName;
    
    // Mover archivo
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        // Retornar ruta relativa desde la raíz del sitio
        $relativePath = 'uploads/products/' . $newFileName;
        
        return [
            'success' => true,
            'message' => 'Imagen subida exitosamente',
            'image_path' => $relativePath,
            'file_name' => $newFileName
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Error al guardar el archivo en el servidor'
        ];
    }
}

/**
 * Eliminar imagen
 */
function handleDelete() {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['image_path'])) {
        return [
            'success' => false,
            'message' => 'No se especificó la ruta de la imagen'
        ];
    }
    
    $imagePath = $data['image_path'];
    
    // Validar que la ruta esté dentro del directorio permitido
    $fullPath = '../' . $imagePath;
    
    if (!file_exists($fullPath)) {
        return [
            'success' => false,
            'message' => 'El archivo no existe'
        ];
    }
    
    if (!unlink($fullPath)) {
        return [
            'success' => false,
            'message' => 'Error al eliminar el archivo'
        ];
    }
    
    return [
        'success' => true,
        'message' => 'Imagen eliminada exitosamente'
    ];
}

// Procesar petición
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'upload':
        $response = handleUpload();
        break;
        
    case 'delete':
        $response = handleDelete();
        break;
        
    default:
        $response = [
            'success' => false,
            'message' => 'Acción no válida'
        ];
        break;
}

echo json_encode($response);