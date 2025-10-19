## Установка и запуск

### Локальный запуск

1. **Запуск тестов (или в системную переменную path добавить полный путь к phpunit):**
```bash
./путь/к/phpunit

./путь/к/phpunit --testdox

./путь/к/phpunit --coverage-html coverage

./путь/к/phpunit tests/HttpRequestTest.php
```

2. **Сборка и запуск приложения:**
```bash
docker-compose up --build app
```

3. **Веб-интерфейс для демонстрации:**
http://localhost:8080

4. **Запуск тестов:**
```bash
run-tests.bat

docker-compose run --rm test

5. **Генерация отчета о покрытии:**
docker-compose run --rm coverage
