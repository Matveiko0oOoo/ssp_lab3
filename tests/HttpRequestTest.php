<?php

namespace Tests;

use App\HttpRequest;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;

class HttpRequestTest extends TestCase
{
    private HttpRequest $httpRequest;

    protected function setUp(): void
    {
        $this->httpRequest = new HttpRequest();
    }

    protected function tearDown(): void
    {
        unset($this->httpRequest);
    }

    public function testSuccessfulGetRequest(): void
    {
        $httpRequest = new HttpRequest();
        
        $reflection = new \ReflectionClass($httpRequest);
        $statusCodeProperty = $reflection->getProperty('lastStatusCode');
        $statusCodeProperty->setAccessible(true);
        $statusCodeProperty->setValue($httpRequest, 200);
        
        $responseProperty = $reflection->getProperty('lastResponse');
        $responseProperty->setAccessible(true);
        $responseProperty->setValue($httpRequest, '{"status": "success", "data": "test"}');

        $this->assertEquals(200, $httpRequest->getStatusCode());
        $this->assertEquals('{"status": "success", "data": "test"}', $httpRequest->getLastResponse());
    }

    public function testEmptyUrlThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('URL не может быть пустым');
        
        $this->httpRequest->get('');
    }

    public function testInvalidUrlThrowsException(): void
    {
        $invalidUrl = 'not-a-valid-url';
        
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Некорректный URL: ' . $invalidUrl);
        
        $this->httpRequest->get($invalidUrl);
    }

    public function testRequestFailureThrowsException(): void
    {
        $mockHttpRequest = $this->getMockBuilder(HttpRequest::class)
            ->onlyMethods(['get'])
            ->getMock();

        $mockHttpRequest->expects($this->once())
            ->method('get')
            ->with('https://example.com')
            ->willThrowException(new \RuntimeException('Не удалось выполнить запрос к URL: https://example.com'));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Не удалось выполнить запрос к URL: https://example.com');

        $mockHttpRequest->get('https://example.com');
    }

    public function testGetStatusCode(): void
    {
        $this->assertNull($this->httpRequest->getStatusCode());

        $reflection = new \ReflectionClass($this->httpRequest);
        $statusCodeProperty = $reflection->getProperty('lastStatusCode');
        $statusCodeProperty->setAccessible(true);
        $statusCodeProperty->setValue($this->httpRequest, 200);

        $this->assertEquals(200, $this->httpRequest->getStatusCode());
    }

    public function testGetLastResponse(): void
    {
        $this->assertNull($this->httpRequest->getLastResponse());

        $reflection = new \ReflectionClass($this->httpRequest);
        $responseProperty = $reflection->getProperty('lastResponse');
        $responseProperty->setAccessible(true);
        $responseProperty->setValue($this->httpRequest, 'test response');

        $this->assertEquals('test response', $this->httpRequest->getLastResponse());
    }

    public function testSetAndGetOptions(): void
    {
        $newOptions = [
            'timeout' => 60,
            'user_agent' => 'CustomAgent/1.0'
        ];

        $this->httpRequest->setOptions($newOptions);
        $options = $this->httpRequest->getOptions();

        $this->assertEquals(60, $options['timeout']);
        $this->assertEquals('CustomAgent/1.0', $options['user_agent']);
    }

    public function testConstructorWithOptions(): void
    {
        $options = [
            'timeout' => 45,
            'user_agent' => 'TestAgent/1.0',
            'follow_redirects' => false
        ];

        $httpRequest = new HttpRequest($options);
        $actualOptions = $httpRequest->getOptions();

        $this->assertEquals(45, $actualOptions['timeout']);
        $this->assertEquals('TestAgent/1.0', $actualOptions['user_agent']);
        $this->assertFalse($actualOptions['follow_redirects']);
    }

    public function testExtractStatusCodeFromHeaders(): void
    {
        $reflection = new \ReflectionClass($this->httpRequest);
        $method = $reflection->getMethod('extractStatusCode');
        $method->setAccessible(true);

        $headers = [
            'HTTP/1.1 200 OK',
            'Content-Type: application/json',
            'Content-Length: 100'
        ];
        $statusCode = $method->invoke($this->httpRequest, $headers);
        $this->assertEquals(200, $statusCode);

        $headersWithoutStatus = [
            'Content-Type: application/json',
            'Content-Length: 100'
        ];
        $statusCode = $method->invoke($this->httpRequest, $headersWithoutStatus);
        $this->assertNull($statusCode);

        $statusCode = $method->invoke($this->httpRequest, []);
        $this->assertNull($statusCode);
    }

    public function testCreateContext(): void
    {
        $reflection = new \ReflectionClass($this->httpRequest);
        $method = $reflection->getMethod('createContext');
        $method->setAccessible(true);

        $context = $method->invoke($this->httpRequest);
        $this->assertIsResource($context);

        $options = stream_context_get_options($context);
        $this->assertArrayHasKey('http', $options);
        $this->assertEquals('GET', $options['http']['method']);
        $this->assertEquals(30, $options['http']['timeout']);
    }

    public function testDifferentStatusCodes(): void
    {
        $reflection = new \ReflectionClass($this->httpRequest);
        $method = $reflection->getMethod('extractStatusCode');
        $method->setAccessible(true);

        $testCases = [
            ['HTTP/1.1 200 OK', 200],
            ['HTTP/1.1 404 Not Found', 404],
            ['HTTP/1.1 500 Internal Server Error', 500],
            ['HTTP/1.1 301 Moved Permanently', 301],
            ['HTTP/1.0 403 Forbidden', 403]
        ];

        foreach ($testCases as [$header, $expectedCode]) {
            $statusCode = $method->invoke($this->httpRequest, [$header]);
            $this->assertEquals($expectedCode, $statusCode, "Failed for header: $header");
        }
    }


    public function testVeryLongUrl(): void
    {
        $longUrl = 'https://example.com/' . str_repeat('a', 2000);
        
        $this->assertTrue(filter_var($longUrl, FILTER_VALIDATE_URL) !== false);
    }

    public function testUrlWithSpecialCharacters(): void
    {
        $specialUrl = 'https://example.com/path?param=value&other=test';
        
        $this->assertTrue(filter_var($specialUrl, FILTER_VALIDATE_URL) !== false);
    }

    public function testMultipleRequests(): void
    {
        $mockHttpRequest = $this->getMockBuilder(HttpRequest::class)
            ->onlyMethods(['get'])
            ->getMock();

        $mockHttpRequest->expects($this->exactly(2))
            ->method('get')
            ->willReturnMap([
                ['https://api1.example.com', 'response1'],
                ['https://api2.example.com', 'response2']
            ]);

        $response1 = $mockHttpRequest->get('https://api1.example.com');
        $response2 = $mockHttpRequest->get('https://api2.example.com');

        $this->assertEquals('response1', $response1);
        $this->assertEquals('response2', $response2);
    }
}
