<?php
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Метод не разрешён']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$fullName = $data['fullName'] ?? '';
$startDate = $data['startDate'] ?? '';
$mentorId = $data['mentorId'] ?? null;
$notes = $data['notes'] ?? '';

if (empty($fullName) || empty($startDate)) {
    http_response_code(400);
    echo json_encode(['error' => 'ФИО и дата начала обязательны']);
    exit;
}

try {
    $sql = "INSERT INTO стажеры (ФИО, Дата_начала_стажировки, id_наставника, примечания) 
            VALUES (:fullName, :startDate, :mentorId, :notes)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':fullName' => $fullName,
        ':startDate' => $startDate,
        ':mentorId' => $mentorId,
        ':notes' => $notes
    ]);
    $newId = $pdo->lastInsertId();
    echo json_encode(['success' => true, 'id' => $newId]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
