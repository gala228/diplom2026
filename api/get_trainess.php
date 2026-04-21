<?php
header('Content-Type: application/json');
require_once '../config/database.php';

try {
    // Получаем всех стажёров
    $stmt = $pdo->query("SELECT * FROM стажеры ORDER BY id_стажера");
    $trainees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Для каждого стажёра подгружаем курсы и аттестации
    foreach ($trainees as &$t) {
        $traineeId = $t['id_стажера'];

        // Добавляем поле mentorId для удобства фронтенда
        $t['mentorId'] = $t['id_наставника'];

        // --- Курсы (прохождение обучения) ---
        $stmtCourses = $pdo->prepare("
            SELECT ob.название, po.Статус, po.Дата_начала, po.Дата_окончания
            FROM прохождение_обучения po
            JOIN обучающие_блоки ob ON po.id_блока = ob.id_блока
            WHERE po.id_стажера = ?
        ");
        $stmtCourses->execute([$traineeId]);
        $courses = $stmtCourses->fetchAll(PDO::FETCH_ASSOC);

        // Форматируем курсы в вид [{ name, progress }]
        $formattedCourses = [];
        foreach ($courses as $c) {
            $progress = ($c['Статус'] === 'завершено') ? 100 : 0;
            $formattedCourses[] = ['name' => $c['название'], 'progress' => $progress];
        }
        $t['courses'] = $formattedCourses;

        // --- Аттестации ---
        $stmtAtt = $pdo->prepare("
            SELECT Дата, Результат, комментарий
            FROM аттестация
            WHERE id_стажера = ?
            ORDER BY Дата DESC
        ");
        $stmtAtt->execute([$traineeId]);
        $attestations = $stmtAtt->fetchAll(PDO::FETCH_ASSOC);
        $t['attestations'] = $attestations;
    }

    echo json_encode($trainees);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>