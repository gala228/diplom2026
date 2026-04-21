<?php
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Метод не разрешён']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$id = $data['id'] ?? 0;
$fullName = $data['fullName'] ?? '';
$startDate = $data['startDate'] ?? '';
$mentorId = $data['mentorId'] ?? null;
$notes = $data['notes'] ?? '';

if (!$id || empty($fullName) || empty($startDate)) {
    http_response_code(400);
    echo json_encode(['error' => 'ID, ФИО и дата начала обязательны']);
    exit;
}

try {
    $sql = "UPDATE стажеры SET ФИО = :fullName, Дата_начала_стажировки = :startDate, id_наставника = :mentorId, примечания = :notes WHERE id_стажера = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':fullName' => $fullName,
        ':startDate' => $startDate,
        ':mentorId' => $mentorId,
        ':notes' => $notes,
        ':id' => $id
    ]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>