<?php
session_start();

require_once 'config.php';

function showResult($message, $isSuccess = true) {
    $color = $isSuccess ? 'success' : 'danger';
    echo "<!DOCTYPE html>
    <html lang='ru'>
    <head>
        <meta charset='UTF-8'>
        <title>Результат</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head>
    <body class='bg-light'>
        <div class='container mt-5'>
            <div class='alert alert-$color text-center' role='alert'>
                <h4>" . htmlspecialchars($message) . "</h4>
                <a href='form.html' class='btn btn-outline-primary mt-3'>Вернуться к форме</a>
            </div>
        </div>
    </body>
    </html>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    showResult('Неверный метод запроса.', false);
}

$patient_name = trim($_POST['patient_name'] ?? '');
$date_of_birth = $_POST['date_of_birth'] ?? '';
$symptoms = trim($_POST['symptoms'] ?? '');
$desired_date_time = $_POST['desired_date_time'] ?? '';

$errors = [];

if (empty($patient_name)) {
    $errors[] = "ФИО пациента обязательно для заполнения.";
}


if (empty($date_of_birth)) {
    $errors[] = "Дата рождения обязательна.";
} else {
    $dob = DateTime::createFromFormat('Y-m-d', $date_of_birth);
    if (!$dob || $dob->format('Y-m-d') !== $date_of_birth) {
        $errors[] = "Некорректный формат даты рождения.";
    }
}

if (empty($symptoms)) {
    $errors[] = "Укажите пожалуйста ваши симптомы, чтобы мы могли вам помочь лучшим образом =)";
}

if (empty($desired_date_time)) {
    $errors[] = "Желаемая дата и время обязательны.";
} else {
    $dt = DateTime::createFromFormat('Y-m-d\TH:i', $desired_date_time);
    if (!$dt) {
        $errors[] = "Некорректный формат желаемой даты и времени.";
    } else {
        $desired_date_time_db = $dt->format('Y-m-d H:i:s');
    }
}

if (!empty($errors)) {
    $errorList = implode('<br>', array_map('htmlspecialchars', $errors));
    showResult("Ошибки ввода:$errorList", false);
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO appointments (patient_name, date_of_birth, symptoms, desired_date_time)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([
        $patient_name,
        $date_of_birth,
        $symptoms,
        $desired_date_time_db
    ]);

    showResult("Запись на диагностику успешно создана!");
} catch (PDOException $e) {
    error_log("Ошибка БД: " . $e->getMessage());
    showResult("Произошла ошибка при сохранении данных. Попробуйте позже.", false);
}
?>