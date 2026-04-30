<?php

declare(strict_types=1);

namespace TikTok\BusinessApi;

class ApiException extends \RuntimeException
{
    private int $statusCode;
    private array $responseHeaders;
    private string $responseBody;

    public function __construct(
        string $message,
        int $statusCode = 0,
        array $responseHeaders = [],
        string $responseBody = '',
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $statusCode, $previous);
        $this->statusCode = $statusCode;
        $this->responseHeaders = $responseHeaders;
        $this->responseBody = $responseBody;
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getResponseHeaders(): array
    {
        return $this->responseHeaders;
    }

    public function getResponseBody(): string
    {
        return $this->responseBody;
    }
}
