<?php
header("Content-Type: application/json; charset=utf-8");

require_once 'config/Auth.php';
require_once 'models/SettingsModel.php';

$database = new Database();
$db = $database->getConnection();

$auth = new Auth();
$apiKey = $_SERVER['HTTP_X_API_KEY'] ?? null;

if (!$apiKey) {
    http_response_code(401);
    echo json_encode(['error' => 'Отсутствующий API-ключ']);
    exit;
}



if (!$auth->validateApiKey($apiKey)) {
    http_response_code(401);
    echo json_encode(['error' => 'Неверный или отсутствующий API-ключ']);
    exit;
}

$requestMethod = $_SERVER['REQUEST_METHOD'];
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pathParts = explode('/', trim($requestUri, '/'));
$resource = $pathParts[1] ?? null;
$idOrKey = $pathParts[2] ?? null;

if ($resource !== 'api' || ($pathParts[2] ?? null) !== 'settings') {
    http_response_code(404);
    echo json_encode(['error' => 'Маршрут не найден']);
    exit;
}

$settingsIdOrKey = $pathParts[3] ?? null;
$model = new SettingsModel($db);

try {
    switch ($requestMethod) {
        case 'GET':
            if ($settingsIdOrKey) {
                // GET /api/settings/{id_or_key}
                $setting = $model->getByIdOrKey($settingsIdOrKey);
                if ($setting) {
                    http_response_code(200);
                    echo json_encode($setting);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Настройка не найдена']);
                }
            } else {
                // GET /api/settings
                $settings = $model->getAll();
                http_response_code(200);
                echo json_encode($settings);
            }
            break;

        case 'POST':
            $input = json_decode(file_get_contents('php://input'), true);
            if (!isset($input['setting_key']) || !isset($input['setting_value'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Необходимы поля: setting_key, setting_value']);
                break;
            }

            if ($model->keyExists($input['setting_key'])) {
                http_response_code(409);
                echo json_encode(['error' => 'Ключ уже существует']);
                break;
            }

            if ($model->create($input['setting_key'], $input['setting_value'])) {
                http_response_code(201);
                echo json_encode(['message' => 'Настройка создана']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Ошибка при создании']);
            }
            break;

        case 'PUT':
            // PUT /api/settings/{id}
            if (!$settingsIdOrKey || !is_numeric($settingsIdOrKey)) {
                http_response_code(400);
                echo json_encode(['error' => 'Требуется числовой ID для обновления']);
                break;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            if (!isset($input['setting_value'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Требуется поле setting_value']);
                break;
            }

            if ($model->update($settingsIdOrKey, $input['setting_value'])) {
                http_response_code(200);
                echo json_encode(['message' => 'Настройка обновлена']);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Настройка не найдена']);
            }
            break;

        case 'DELETE':
            // DELETE /api/settings/{id}
            if (!$settingsIdOrKey || !is_numeric($settingsIdOrKey)) {
                http_response_code(400);
                echo json_encode(['error' => 'Требуется числовой ID для удаления']);
                break;
            }

            if ($model->delete($settingsIdOrKey)) {
                http_response_code(200);
                echo json_encode(['message' => 'Настройка удалена']);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Настройка не найдена']);
            }
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Метод не поддерживается']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Внутренняя ошибка сервера: ' . $e->getMessage()]);
}
?>