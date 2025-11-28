<?php
// Configurar sesión ANTES de iniciarla
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Lax');

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

// Verificar que sea admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Acceso denegado']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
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
    } catch (PDOException $e) {
        error_log("Error checking expired reservations: " . $e->getMessage());
    }
}

// Verificar reservas vencidas
checkExpiredReservations();

try {
    if ($method === 'GET') {
        switch ($action) {
            case 'reservations':
                $status = $_GET['status'] ?? 'all';
                $search = $_GET['search'] ?? '';
                $date = $_GET['date'] ?? '';
                
                $sql = "
                    SELECT r.*, u.name as user_name, u.email as user_email, u.phone as user_phone
                    FROM reservations r
                    LEFT JOIN users u ON r.user_id = u.id
                    WHERE 1=1
                ";
                $params = [];
                
                if ($status !== 'all') {
                    $sql .= " AND r.status = ?";
                    $params[] = $status;
                }
                
                if ($search) {
                    $sql .= " AND (r.client_name LIKE ? OR r.email LIKE ? OR r.phone LIKE ? OR r.id = ?)";
                    $searchTerm = "%$search%";
                    $params[] = $searchTerm;
                    $params[] = $searchTerm;
                    $params[] = $searchTerm;
                    $params[] = $search; // Buscar por ID exacto también
                }
                
                if ($date) {
                    $sql .= " AND DATE(r.created_at) = ?";
                    $params[] = $date;
                }
                
                $sql .= " ORDER BY 
                    CASE r.status
                        WHEN 'pending_approval' THEN 1
                        WHEN 'pending_payment' THEN 2
                        WHEN 'confirmed' THEN 3
                        WHEN 'rejected' THEN 4
                        WHEN 'expired' THEN 5
                        WHEN 'completed' THEN 6
                        WHEN 'cancelled' THEN 7
                        ELSE 8
                    END,
                    r.created_at DESC";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                // Para cada reserva, obtener sus items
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
                break;
                
            case 'stats':
                $stats = [
                    'pending_approval' => 0,
                    'pending_payment' => 0,
                    'confirmed' => 0,
                    'expiring' => 0,
                    'expired' => 0,
                    'completed' => 0,
                    'total_today' => 0,
                    'total_revenue' => 0
                ];
                
                // Pendientes de aprobación (con comprobante subido)
                $stmt = $pdo->query("
                    SELECT COUNT(*) as count 
                    FROM reservations 
                    WHERE status = 'pending_approval'
                ");
                $stats['pending_approval'] = $stmt->fetch()['count'];
                
                // Pendientes de pago (sin comprobante)
                $stmt = $pdo->query("
                    SELECT COUNT(*) as count 
                    FROM reservations 
                    WHERE status = 'pending_payment'
                ");
                $stats['pending_payment'] = $stmt->fetch()['count'];
                
                // Confirmadas (listas para retiro)
                $stmt = $pdo->query("
                    SELECT COUNT(*) as count 
                    FROM reservations 
                    WHERE status = 'confirmed'
                ");
                $stats['confirmed'] = $stmt->fetch()['count'];
                
                // Por vencer (próximas 24 horas)
                $stmt = $pdo->query("
                    SELECT COUNT(*) as count 
                    FROM reservations 
                    WHERE status IN ('confirmed', 'pending_approval') 
                    AND expiry_date BETWEEN NOW() AND DATE_ADD(NOW(), INTERVAL 24 HOUR)
                ");
                $stats['expiring'] = $stmt->fetch()['count'];
                
                // Vencidas
                $stmt = $pdo->query("
                    SELECT COUNT(*) as count 
                    FROM reservations 
                    WHERE status = 'expired'
                ");
                $stats['expired'] = $stmt->fetch()['count'];
                
                // Completadas
                $stmt = $pdo->query("
                    SELECT COUNT(*) as count 
                    FROM reservations 
                    WHERE status = 'completed'
                ");
                $stats['completed'] = $stmt->fetch()['count'];
                
                // Total del día
                $stmt = $pdo->query("
                    SELECT COALESCE(SUM(total), 0) as total 
                    FROM reservations 
                    WHERE DATE(created_at) = CURDATE()
                ");
                $stats['total_today'] = $stmt->fetch()['total'];
                
                // Ingresos totales
                $stmt = $pdo->query("
                    SELECT COALESCE(SUM(total), 0) as total 
                    FROM reservations 
                    WHERE status = 'completed'
                ");
                $stats['total_revenue'] = $stmt->fetch()['total'];
                
                echo json_encode([
                    'success' => true,
                    'stats' => $stats
                ]);
                break;
                
            case 'users':
                $stmt = $pdo->query("
                    SELECT u.*, 
                        (SELECT COUNT(*) FROM reservations WHERE user_id = u.id) as total_reservations,
                        (SELECT COUNT(*) FROM reservations WHERE user_id = u.id AND status = 'completed') as completed_reservations
                    FROM users u
                    WHERE role = 'client'
                    ORDER BY created_at DESC
                ");
                $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo json_encode([
                    'success' => true,
                    'users' => $users
                ]);
                break;
                
            default:
                throw new Exception('Acción no válida');
        }
    } elseif ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        switch ($action) {
            case 'update_reservation_status':
                $id = (int)$data['id'];
                $newStatus = $data['status'];
                $adminNotes = $data['notes'] ?? '';
                
                $validStatuses = ['pending_payment', 'pending_approval', 'confirmed', 'rejected', 'expired', 'completed', 'cancelled'];
                
                if (!in_array($newStatus, $validStatuses)) {
                    throw new Exception('Estado no válido');
                }
                
                // Obtener reserva actual
                $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ?");
                $stmt->execute([$id]);
                $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$reservation) {
                    throw new Exception('Reserva no encontrada');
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
                $stmt->execute([
                    $newStatus, 
                    $_SESSION['user_id'], 
                    $adminNotes, 
                    $newStatus, 
                    $id
                ]);
                
                // TODO: Enviar email según el nuevo estado
                // if ($newStatus === 'confirmed') sendPaymentApprovedEmail($reservation);
                // if ($newStatus === 'rejected') sendPaymentRejectedEmail($reservation, $adminNotes);
                // if ($newStatus === 'completed') sendCompletedEmail($reservation);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Estado actualizado correctamente'
                ]);
                break;
                
            case 'extend_reservation':
                $id = (int)$data['id'];
                $days = (int)$data['days'];
                
                if ($days < 1 || $days > 30) {
                    throw new Exception('Los días deben estar entre 1 y 30');
                }
                
                $stmt = $pdo->prepare("
                    UPDATE reservations 
                    SET expiry_date = DATE_ADD(expiry_date, INTERVAL ? DAY),
                        status = CASE 
                            WHEN status = 'expired' THEN 'confirmed' 
                            ELSE status 
                        END
                    WHERE id = ?
                ");
                $stmt->execute([$days, $id]);
                
                echo json_encode([
                    'success' => true,
                    'message' => "Plazo extendido por $days día(s)"
                ]);
                break;
                
            case 'delete_reservation':
                $id = (int)$data['id'];
                
                // Eliminar items primero
                $stmt = $pdo->prepare("DELETE FROM reservation_items WHERE reservation_id = ?");
                $stmt->execute([$id]);
                
                // Eliminar reserva
                $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
                $stmt->execute([$id]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Reserva eliminada'
                ]);
                break;
                
            case 'approve_payment':
                $id = (int)$data['id'];
                $notes = $data['notes'] ?? '';
                
                $stmt = $pdo->prepare("
                    UPDATE reservations 
                    SET status = 'confirmed',
                        reviewed_by = ?,
                        reviewed_at = NOW(),
                        admin_notes = ?
                    WHERE id = ? AND status = 'pending_approval'
                ");
                $stmt->execute([$_SESSION['user_id'], $notes, $id]);
                
                if ($stmt->rowCount() === 0) {
                    throw new Exception('Reserva no encontrada o no está pendiente de aprobación');
                }
                
                // TODO: Enviar email de aprobación
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Pago aprobado exitosamente'
                ]);
                break;
                
            case 'reject_payment':
                $id = (int)$data['id'];
                $reason = $data['reason'] ?? 'Comprobante no válido';
                
                $stmt = $pdo->prepare("
                    UPDATE reservations 
                    SET status = 'rejected',
                        reviewed_by = ?,
                        reviewed_at = NOW(),
                        admin_notes = ?
                    WHERE id = ? AND status = 'pending_approval'
                ");
                $stmt->execute([$_SESSION['user_id'], $reason, $id]);
                
                if ($stmt->rowCount() === 0) {
                    throw new Exception('Reserva no encontrada o no está pendiente de aprobación');
                }
                
                // TODO: Enviar email de rechazo
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Comprobante rechazado'
                ]);
                break;
                
            default:
                throw new Exception('Acción no válida');
        }
    } else {
        throw new Exception('Método no permitido');
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>