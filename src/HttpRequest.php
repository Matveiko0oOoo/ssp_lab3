<?php

namespace App;

class HttpRequest
{
    private ?int $lastStatusCode = null;
    private ?string $lastResponse = null;
    private array $options = [];

    public function __construct(array $options = [])
    {
        $this->options = array_merge([
            'timeout' => 30,
            'user_agent' => 'HttpRequest/1.0',
            'follow_redirects' => true,
            'max_redirects' => 5
        ], $options);
    }

    public function get(string $url): string|false
    {
        if (empty($url)) {
            throw new \InvalidArgumentException('URL не может быть пустым');
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException('Некорректный URL: ' . $url);
        }

        $context = $this->createContext();
        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            throw new \RuntimeException('Не удалось выполнить запрос к URL: ' . $url);
        }

        $this->lastResponse = $response;
        $this->lastStatusCode = $this->extractStatusCode($http_response_header ?? []);

        return $response;
    }

    public function getStatusCode(): ?int
    {
        return $this->lastStatusCode;
    }

    public function getLastResponse(): ?string
    {
        return $this->lastResponse;
    }

    public function setOptions(array $options): void
    {
        $this->options = array_merge($this->options, $options);
    }

    public function getOptions(): array
    {
        return $this->options;
    }

    private function createContext()
    {
        $httpOptions = [
            'method' => 'GET',
            'timeout' => $this->options['timeout'],
            'user_agent' => $this->options['user_agent'],
            'follow_location' => $this->options['follow_redirects'] ? 1 : 0,
            'max_redirects' => $this->options['max_redirects']
        ];

        return stream_context_create([
            'http' => $httpOptions
        ]);
    }

    private function extractStatusCode(array $headers): ?int
    {
        foreach ($headers as $header) {
            if (preg_match('/HTTP\/\d\.\d\s+(\d+)/', $header, $matches)) {
                return (int) $matches[1];
            }
        }
        return null;
    }
}
