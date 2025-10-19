<?php

require_once 'vendor/autoload.php';

use App\HttpRequest;

echo "=== Демонстрация работы HttpRequest ===\n\n";

$httpRequest = new HttpRequest([
    'timeout' => 30,
    'user_agent' => 'DemoApp/1.0'
]);

echo "1. Тест с валидным URL:\n";
try {
    $response = $httpRequest->get('https://httpbin.org/get');
    $statusCode = $httpRequest->getStatusCode();
    echo "   Статус-код: $statusCode\n";
    echo "   Размер ответа: " . strlen($response) . " байт\n";
    echo "   Первые 100 символов: " . substr($response, 0, 100) . "...\n";
} catch (Exception $e) {
    echo "   Ошибка: " . $e->getMessage() . "\n";
}

echo "\n2. Тест с некорректным URL:\n";
try {
    $httpRequest->get('not-a-valid-url');
} catch (Exception $e) {
    echo "   Поймано исключение: " . $e->getMessage() . "\n";
}

echo "\n3. Тест с пустым URL:\n";
try {
    $httpRequest->get('');
} catch (Exception $e) {
    echo "   Поймано исключение: " . $e->getMessage() . "\n";
}

echo "\n4. Проверка опций:\n";
$options = $httpRequest->getOptions();
echo "   Текущие опции:\n";
foreach ($options as $key => $value) {
    echo "   - $key: " . (is_bool($value) ? ($value ? 'true' : 'false') : $value) . "\n";
}

echo "\n=== Демонстрация завершена ===\n";
