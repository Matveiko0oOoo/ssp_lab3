<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHPUnit Testing Lab - HttpRequest Demo</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
        }
        .demo-section {
            margin: 20px 0;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .demo-section h2 {
            color: #2c3e50;
            margin-top: 0;
        }
        .code-block {
            background-color: #2d3748;
            color: #e2e8f0;
            padding: 15px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            overflow-x: auto;
            margin: 10px 0;
        }
        .success {
            color: #27ae60;
            font-weight: bold;
        }
        .error {
            color: #e74c3c;
            font-weight: bold;
        }
        .info {
            color: #3498db;
            font-weight: bold;
        }
        .btn {
            background-color: #3498db;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
        }
        .btn:hover {
            background-color: #2980b9;
        }
        .btn-success {
            background-color: #27ae60;
        }
        .btn-success:hover {
            background-color: #229954;
        }
        .btn-danger {
            background-color: #e74c3c;
        }
        .btn-danger:hover {
            background-color: #c0392b;
        }
        .status {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            font-weight: bold;
        }
        .status.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .status.info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>PHPUnit Pashkavets - HttpRequest Demo</h1>
        
        <div class="demo-section">
            <h2>Демонстрация работы</h2>
            <p>Нажмите кнопки ниже для демонстрации различных сценариев работы HttpRequest:</p>
            
            <button class="btn btn-success" onclick="testValidRequest()">✅ Тест валидного запроса</button>
            <button class="btn btn-danger" onclick="testInvalidUrl()">❌ Тест некорректного URL</button>
            <button class="btn btn-danger" onclick="testEmptyUrl()">❌ Тест пустого URL</button>
            <button class="btn" onclick="showOptions()">Показать опции</button>
            
            <div id="demo-results"></div>
        </div>

    <script>
        function testValidRequest() {
            showResult('info', 'Выполняется валидный запрос...');
            
            fetch('demo.php')
                .then(response => response.text())
                .then(data => {
                    showResult('success', '✅ Валидный запрос выполнен успешно!');
                    showCodeBlock('Результат:', data);
                })
                .catch(error => {
                    showResult('error', '❌ Ошибка при выполнении запроса: ' + error.message);
                });
        }

        function testInvalidUrl() {
            showResult('error', '❌ Тест некорректного URL: "not-a-valid-url"');
            showCodeBlock('Ожидаемое исключение:', 'InvalidArgumentException: Некорректный URL: not-a-valid-url');
        }

        function testEmptyUrl() {
            showResult('error', '❌ Тест пустого URL: ""');
            showCodeBlock('Ожидаемое исключение:', 'InvalidArgumentException: URL не может быть пустым');
        }

        function showOptions() {
            const options = {
                'timeout': 30,
                'user_agent': 'HttpRequest/1.0',
                'follow_redirects': true,
                'max_redirects': 5
            };
            
            showResult('info', '⚙️ Текущие опции HttpRequest:');
            showCodeBlock('Опции:', JSON.stringify(options, null, 2));
        }

        function showResult(type, message) {
            const resultsDiv = document.getElementById('demo-results');
            const statusDiv = document.createElement('div');
            statusDiv.className = `status ${type}`;
            statusDiv.textContent = message;
            resultsDiv.appendChild(statusDiv);
        }

        function showCodeBlock(title, content) {
            const resultsDiv = document.getElementById('demo-results');
            const titleDiv = document.createElement('div');
            titleDiv.innerHTML = `<strong>${title}</strong>`;
            resultsDiv.appendChild(titleDiv);
            
            const codeDiv = document.createElement('div');
            codeDiv.className = 'code-block';
            codeDiv.textContent = content;
            resultsDiv.appendChild(codeDiv);
        }
    </script>
</body>
</html>
