<?php
// Limpiar cualquier output previo
ob_start();

// Configurar sesión ANTES de iniciarla
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Lax');

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';

// Limpiar buffer y configurar headers
ob_clean();
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ERROR | E_PARSE); // Solo errores fatales, no warnings
ini_set('display_errors', 0); // No mostrar errores en pantalla

// Directorio para comprobantes
define('RECEIPT_UPLOAD_DIR', __DIR__ . '/uploads/receipts/');
if (!file_exists(RECEIPT_UPLOAD_DIR)) {
    mkdir(RECEIPT_UPLOAD_DIR, 0755, true);
}

$action = $_GET['action'] ?? '';

// Función para verificar reservas vencidas
function checkExpiredReservations() {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            UPDATE reservations 
            SET status = 'expired' 
            WHERE status IN ('pending_approval', 'confirmed') 
            AND expiry_date < NOW()
        ");
        $stmt->execute();
        
        // Enviar notificaciones de reservas expiradas
        $stmt = $pdo->prepare("
            SELECT r.*, u.email, u.name 
            FROM reservations r
            JOIN users u ON r.user_id = u.id
            WHERE r.status = 'expired' 
            AND r.expiry_notification_sent = 0
        ");
        $stmt->execute();
        $expiredReservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($expiredReservations as $reservation) {
            sendExpirationEmail($reservation);
            
            // Marcar como notificada
            $stmt = $pdo->prepare("
                UPDATE reservations 
                SET expiry_notification_sent = 1 
                WHERE id = ?
            ");
            $stmt->execute([$reservation['id']]);
        }
    } catch (PDOException $e) {
        error_log("Error checking expired reservations: " . $e->getMessage());
    }
}

// Verificar reservas vencidas al inicio
checkExpiredReservations();

// ==========================================
// GET - Obtener reservas
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    if ($action === 'user_reservations') {
        $userId = $_GET['user_id'] ?? null;
        
        error_log("=== USER RESERVATIONS ===");
        error_log("User ID solicitado: " . $userId);
        
        if (!$userId) {
            error_log("ERROR: No se proporcionó user_id");
            echo json_encode(['success' => false, 'message' => 'ID de usuario requerido']);
            exit;
        }
        
        try {
            // Obtener reservas del usuario
            $stmt = $pdo->prepare("
                SELECT * FROM reservations 
                WHERE user_id = ? 
                ORDER BY created_at DESC
            ");
            $stmt->execute([$userId]);
            $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            error_log("Reservas encontradas: " . count($reservations));
            
            // Para cada reserva, obtener sus items
            foreach ($reservations as &$reservation) {
                $stmt = $pdo->prepare("
                    SELECT * FROM reservation_items 
                    WHERE reservation_id = ?
                ");
                $stmt->execute([$reservation['id']]);
                $reservation['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
                error_log("Reserva #" . $reservation['id'] . " tiene " . count($reservation['items']) . " items");
            }
            
            error_log("=== FIN USER RESERVATIONS ===");
            
            echo json_encode([
                'success' => true,
                'reservations' => $reservations
            ]);
            
        } catch (PDOException $e) {
            error_log("Error getting reservations: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener las reservas'
            ]);
        }
        exit;
    }
    
    if ($action === 'get') {
        $id = $_GET['id'] ?? null;
        $userId = $_SESSION['user_id'] ?? null;
        
        if (!$id || !$userId) {
            echo json_encode(['success' => false, 'message' => 'Parámetros inválidos']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                SELECT * FROM reservations 
                WHERE id = ? AND user_id = ?
            ");
            $stmt->execute([$id, $userId]);
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$reservation) {
                echo json_encode(['success' => false, 'message' => 'Reserva no encontrada']);
                exit;
            }
            
            // Obtener items
            $stmt = $pdo->prepare("
                SELECT * FROM reservation_items 
                WHERE reservation_id = ?
            ");
            $stmt->execute([$id]);
            $reservation['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'success' => true,
                'reservation' => $reservation
            ]);
            
        } catch (PDOException $e) {
            error_log("Error getting reservation: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener la reserva'
            ]);
        }
        exit;
    }
    
    // NUEVO: Obtener todas las reservas (para admin)
    if ($action === 'all') {
        // Verificar que sea admin
        if (!isset($_SESSION['user_id']) || !isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Acceso no autorizado']);
            exit;
        }
        
        try {
            $stmt = $pdo->prepare("
                SELECT r.*, u.name as user_name, u.email as user_email 
                FROM reservations r
                LEFT JOIN users u ON r.user_id = u.id
                ORDER BY r.created_at DESC
            ");
            $stmt->execute();
            $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($reservations as &$reservation) {
                $stmt = $pdo->prepare("
                    SELECT * FROM reservation_items 
                    WHERE reservation_id = ?
                ");
                $stmt->execute([$reservation['id']]);
                $reservation['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
            
            echo json_encode([
                'success' => true,
                'reservations' => $reservations
            ]);
            
        } catch (PDOException $e) {
            error_log("Error getting all reservations: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error al obtener las reservas'
            ]);
        }
        exit;
    }
}

// ==========================================
// POST - Crear/actualizar reserva
// ==========================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if ($action === 'create') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        error_log("=== INICIO CREATE RESERVATION ===");
        error_log("Datos recibidos: " . print_r($data, true));
        
        // Validaciones
        if (empty($data['items'])) {
            error_log("ERROR: Carrito vacío");
            echo json_encode(['success' => false, 'message' => 'El carrito está vacío']);
            exit;
        }
        
        if (empty($data['email'])) {
            error_log("ERROR: Email vacío");
            echo json_encode(['success' => false, 'message' => 'Email requerido']);
            exit;
        }
        
        try {
            error_log("Iniciando transacción...");
            $pdo->beginTransaction();
            
            // Calcular totales
            $total = floatval($data['total']);
            $requiresDeposit = $total > DEPOSIT_THRESHOLD;
            $deposit = $requiresDeposit ? round($total * DEPOSIT_PERCENTAGE, 2) : 0;
            $expiryDate = date('Y-m-d H:i:s', strtotime('+' . RESERVATION_DAYS . ' days'));
            
            error_log("Total: $total, Deposit: $deposit, RequiresDeposit: " . ($requiresDeposit ? 'SI' : 'NO'));
            
            // ESTADOS MEJORADOS:
            // - Si requiere seña: pending_payment (esperando comprobante)
            // - Si NO requiere seña: confirmed (confirmada automáticamente)
            $status = $requiresDeposit ? 'pending_payment' : 'confirmed';
            error_log("Status inicial: $status");
            
            // IMPORTANTE: Siempre buscar el usuario por email
            // No usar $_SESSION['user_id'] directamente porque puede ser admin
            error_log("Buscando usuario por email: " . $data['email']);
            
            $stmt = $pdo->prepare("SELECT id, role FROM users WHERE email = ?");
            $stmt->execute([$data['email']]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user) {
                $userId = $user['id'];
                error_log("Usuario encontrado: ID $userId, Role: " . $user['role']);
            } else {
                error_log("Usuario no encontrado, creando nuevo...");
                // Crear usuario nuevo
                $stmt = $pdo->prepare("
                    INSERT INTO users (name, email, phone, password, role) 
                    VALUES (?, ?, ?, ?, 'client')
                ");
                $tempPassword = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
                $stmt->execute([
                    $data['client_name'],
                    $data['email'],
                    $data['phone'],
                    $tempPassword
                ]);
                $userId = $pdo->lastInsertId();
                error_log("Nuevo usuario creado: ID $userId");
            }
            
            error_log("Insertando reserva con user_id: $userId");
            
            // Crear reserva
            $stmt = $pdo->prepare("
                INSERT INTO reservations 
                (user_id, client_name, email, phone, total, deposit, status, expiry_date) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $userId,
                $data['client_name'],
                $data['email'],
                $data['phone'],
                $total,
                $deposit,
                $status,
                $expiryDate
            ]);
            
            $reservationId = $pdo->lastInsertId();
            error_log("Reserva creada con ID: $reservationId");
            
            // Agregar items
            error_log("Insertando " . count($data['items']) . " items...");
            $stmt = $pdo->prepare("
                INSERT INTO reservation_items 
                (reservation_id, product_id, product_name, quantity, unit_price) 
                VALUES (?, ?, ?, ?, ?)
            ");
            
            foreach ($data['items'] as $index => $item) {
                error_log("Item $index: " . print_r($item, true));
                $stmt->execute([
                    $reservationId,
                    $item['product_id'],
                    $item['product_name'],
                    $item['quantity'],
                    $item['price']
                ]);
            }
            
            error_log("Commit de transacción...");
            $pdo->commit();
            
            // Obtener la reserva completa
            $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ?");
            $stmt->execute([$reservationId]);
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
            
            error_log("Reserva completa obtenida: " . print_r($reservation, true));
            
            // Enviar email de confirmación
            if ($requiresDeposit) {
                sendPendingPaymentEmail($reservation);
            } else {
                sendConfirmedReservationEmail($reservation);
            }
            
            error_log("=== FIN CREATE RESERVATION EXITOSO ===");
            
            echo json_encode([
                'success' => true,
                'message' => 'Reserva creada exitosamente',
                'reservation' => $reservation
            ]);
            
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("=== ERROR PDO ===");
            error_log("Mensaje: " . $e->getMessage());
            error_log("Código: " . $e->getCode());
            error_log("Trace: " . $e->getTraceAsString());
            echo json_encode([
                'success' => false,
                'message' => 'Error al crear la reserva: ' . $e->getMessage()
            ]);
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("=== ERROR GENERAL ===");
            error_log("Mensaje: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error inesperado: ' . $e->getMessage()
            ]);
        }
        exit;
    }
    
    // NUEVO: Subir comprobante de pago
    if ($action === 'upload_receipt') {
        error_log("=== UPLOAD RECEIPT ===");
        error_log("FILES: " . print_r($_FILES, true));
        error_log("POST: " . print_r($_POST, true));
        error_log("SESSION user_id: " . ($_SESSION['user_id'] ?? 'NULL'));
        
        if (!isset($_FILES['receipt']) || !isset($_POST['reservation_id'])) {
            error_log("ERROR: Datos incompletos");
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            exit;
        }
        
        $reservationId = intval($_POST['reservation_id']);
        $file = $_FILES['receipt'];
        
        error_log("Reservation ID: $reservationId");
        
        // Validar que la reserva pertenece al usuario
        $userId = $_SESSION['user_id'] ?? null;
        error_log("User ID from session: " . ($userId ?? 'NULL'));
        
        if (!$userId) {
            error_log("ERROR: Usuario no autenticado");
            echo json_encode(['success' => false, 'message' => 'Usuario no autenticado']);
            exit;
        }
        
        try {
            // Buscar la reserva
            $stmt = $pdo->prepare("
                SELECT * FROM reservations 
                WHERE id = ?
            ");
            $stmt->execute([$reservationId]);
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
            
            error_log("Reserva encontrada: " . ($reservation ? 'SI' : 'NO'));
            if ($reservation) {
                error_log("Reserva user_id: " . $reservation['user_id'] . ", Status: " . $reservation['status']);
            }
            
            // Verificar que pertenece al usuario Y que está en estado válido
            if (!$reservation) {
                error_log("ERROR: Reserva no existe");
                echo json_encode(['success' => false, 'message' => 'Reserva no encontrada']);
                exit;
            }
            
            if ($reservation['user_id'] != $userId) {
                error_log("ERROR: Reserva no pertenece al usuario. Expected: $userId, Got: " . $reservation['user_id']);
                echo json_encode(['success' => false, 'message' => 'Esta reserva no te pertenece']);
                exit;
            }
            
            if (!in_array($reservation['status'], ['pending_payment', 'rejected'])) {
                error_log("ERROR: Estado no válido: " . $reservation['status']);
                echo json_encode(['success' => false, 'message' => 'No puedes subir comprobante en el estado actual: ' . $reservation['status']]);
                exit;
            }
            
            // Validar archivo
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'application/pdf'];
            $maxSize = 5 * 1024 * 1024; // 5MB
            
            if (!in_array($file['type'], $allowedTypes)) {
                echo json_encode(['success' => false, 'message' => 'Tipo de archivo no permitido. Solo JPG, PNG o PDF']);
                exit;
            }
            
            if ($file['size'] > $maxSize) {
                echo json_encode(['success' => false, 'message' => 'El archivo es demasiado grande. Máximo 5MB']);
                exit;
            }
            
            // Generar nombre único
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'receipt_' . $reservationId . '_' . time() . '.' . $extension;
            $filepath = RECEIPT_UPLOAD_DIR . $filename;
            
            // Mover archivo
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                // Actualizar base de datos
                $stmt = $pdo->prepare("
                    UPDATE reservations 
                    SET receipt_path = ?, 
                        receipt_uploaded_at = NOW(),
                        status = 'pending_approval'
                    WHERE id = ?
                ");
                $stmt->execute([$filename, $reservationId]);
                
                // Enviar email al usuario
                sendReceiptUploadedEmail($reservation);
                
                // Notificar a administradores (opcional)
                notifyAdminsNewReceipt($reservation);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Comprobante subido exitosamente. En breve verificaremos el pago.'
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al subir el archivo']);
            }
            
        } catch (PDOException $e) {
            error_log("Error uploading receipt: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error al procesar el comprobante'
            ]);
        }
        exit;
    }
    
    if ($action === 'update_status') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        $id = intval($data['id'] ?? 0);
        $newStatus = $data['status'] ?? '';
        $adminNotes = $data['admin_notes'] ?? '';
        
        // Verificar que sea admin
        if (!isset($_SESSION['user_id']) || !isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Acceso no autorizado']);
            exit;
        }
        
        $validStatuses = ['pending_payment', 'pending_approval', 'confirmed', 'rejected', 'expired', 'completed', 'cancelled'];
        
        if (!in_array($newStatus, $validStatuses)) {
            echo json_encode(['success' => false, 'message' => 'Estado no válido']);
            exit;
        }
        
        try {
            // Obtener reserva actual
            $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ?");
            $stmt->execute([$id]);
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$reservation) {
                echo json_encode(['success' => false, 'message' => 'Reserva no encontrada']);
                exit;
            }
            
            // Actualizar estado
            $stmt = $pdo->prepare("
                UPDATE reservations 
                SET status = ?, 
                    reviewed_by = ?,
                    reviewed_at = NOW(),
                    admin_notes = ?,
                    completed_at = CASE WHEN ? = 'completed' THEN NOW() ELSE completed_at END
                WHERE id = ?
            ");
            $stmt->execute([$newStatus, $userId, $adminNotes, $newStatus, $id]);
            
            // Enviar notificación según el nuevo estado
            if ($newStatus === 'confirmed') {
                sendPaymentApprovedEmail($reservation);
            } elseif ($newStatus === 'rejected') {
                sendPaymentRejectedEmail($reservation, $adminNotes);
            } elseif ($newStatus === 'completed') {
                sendCompletedEmail($reservation);
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Estado actualizado correctamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error updating status: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error al actualizar el estado'
            ]);
        }
        exit;
    }
    
    // NUEVO: Cancelar reserva
    if ($action === 'cancel') {
        $data = json_decode(file_get_contents('php://input'), true);
        $id = intval($data['id'] ?? 0);
        
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            echo json_encode(['success' => false, 'message' => 'Usuario no autenticado']);
            exit;
        }
        
        try {
            // Verificar que la reserva pertenece al usuario
            $stmt = $pdo->prepare("
                SELECT * FROM reservations 
                WHERE id = ? AND user_id = ? AND status NOT IN ('completed', 'cancelled', 'expired')
            ");
            $stmt->execute([$id, $userId]);
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$reservation) {
                echo json_encode(['success' => false, 'message' => 'Reserva no encontrada o no se puede cancelar']);
                exit;
            }
            
            // Cancelar reserva
            $stmt = $pdo->prepare("
                UPDATE reservations 
                SET status = 'cancelled', 
                    cancelled_at = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$id]);
            
            // Enviar email de confirmación
            sendCancelledEmail($reservation);
            
            echo json_encode([
                'success' => true,
                'message' => 'Reserva cancelada exitosamente'
            ]);
            
        } catch (PDOException $e) {
            error_log("Error cancelling reservation: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'message' => 'Error al cancelar la reserva'
            ]);
        }
        exit;
    }
}

// ==========================================
// FUNCIONES AUXILIARES
// ==========================================

// Nota: isAdmin() está definida en config.php

// ==========================================
// FUNCIONES DE EMAIL (placeholders)
// ==========================================

function sendPendingPaymentEmail($reservation) {
    // TODO: Implementar con PHPMailer
    error_log("Email: Reserva pendiente de pago - ID: " . $reservation['id']);
}

function sendConfirmedReservationEmail($reservation) {
    error_log("Email: Reserva confirmada - ID: " . $reservation['id']);
}

function sendReceiptUploadedEmail($reservation) {
    error_log("Email: Comprobante recibido - ID: " . $reservation['id']);
}

function sendPaymentApprovedEmail($reservation) {
    error_log("Email: Pago aprobado - ID: " . $reservation['id']);
}

function sendPaymentRejectedEmail($reservation, $reason) {
    error_log("Email: Pago rechazado - ID: " . $reservation['id'] . " - Razón: " . $reason);
}

function sendExpirationEmail($reservation) {
    error_log("Email: Reserva expirada - ID: " . $reservation['id']);
}

function sendCompletedEmail($reservation) {
    error_log("Email: Reserva completada - ID: " . $reservation['id']);
}

function sendCancelledEmail($reservation) {
    error_log("Email: Reserva cancelada - ID: " . $reservation['id']);
}

function notifyAdminsNewReceipt($reservation) {
    error_log("Email a admins: Nuevo comprobante - ID: " . $reservation['id']);
}

// Si llegamos aquí, la acción no es válida
echo json_encode([
    'success' => false,
    'message' => 'Acción no válida'
]);
?>