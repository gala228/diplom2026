<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$traineeId = $data['traineeId'] ?? 0;
$courseName = $data['courseName'] ?? '';
$status = $data['status'] ?? 'в процессе'; // 'завершено' или 'в процессе'

if (!$traineeId || empty($courseName)) {
    http_response_code(400);
    echo json_encode(['error' => 'Недостаточно данных']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id_блока FROM обучающие_блоки WHERE название = ?");
    $stmt->execute([$courseName]);
    $block = $stmt->fetch();
    if (!$block) {
        http_response_code(404);
        echo json_encode(['error' => 'Курс не найден']);
        exit;
    }
    $blockId = $block['id_блока'];

    $stmt = $pdo->prepare("SELECT id_записи FROM прохождение_обучения WHERE id_стажера = ? AND id_блока = ?");
    $stmt->execute([$traineeId, $blockId]);
    $record = $stmt->fetch();

    if ($record) {
        $sql = "UPDATE прохождение_обучения SET Статус = :status, Дата_окончания = IF(:status = 'завершено', CURDATE(), NULL) WHERE id_записи = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':status' => $status, ':id' => $record['id_записи']]);
    } else {
        $sql = "INSERT INTO прохождение_обучения (id_стажера, id_блока, Дата_начала, Статус) VALUES (?, ?, CURDATE(), ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$traineeId, $blockId, $status]);
    }

    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>