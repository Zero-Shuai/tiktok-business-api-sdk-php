<?php

declare(strict_types=1);

namespace TikTok\BusinessApi;

use JsonSerializable;
use TikTok\BusinessApi\Model\Model;

class ApiClient
{
    private string $basePath;
    private $transport;
    private array $defaultHeaders = [
        'Business-SDK' => '1',
        'SDK-Language' => 'Php',
        'SDK-Version' => '0.1.0',
    ];

    public function __construct(string $basePath = 'https://business-api.tiktok.com', ?callable $transport = null)
    {
        $this->basePath = rtrim($basePath, '/');
        $this->transport = $transport;
    }

    public function buildCollectionParam(mixed $param, string $collectionFormat): mixed
    {
        if ($param === null || !is_array($param)) {
            return $param;
        }
        return $collectionFormat === 'multi' ? $param : implode($this->collectionDelimiter($collectionFormat), $param);
    }

    public function callApi(
        string $path,
        string $method,
        array $pathParams = [],
        array $queryParams = [],
        array $headerParams = [],
        array $formParams = [],
        mixed $postBody = null,
        array $authNames = [],
        array $contentTypes = [],
        array $accepts = [],
        mixed $returnType = null
    ): mixed {
        $request = [
            'url' => $this->buildUrl($path, $pathParams),
            'path' => $path,
            'method' => strtoupper($method),
            'query' => $this->normalizeParams($queryParams),
            'headers' => array_merge($this->defaultHeaders, $this->normalizeParams($headerParams)),
            'form' => $this->normalizeParams($formParams),
            'body' => $this->normalizeBody($postBody),
            'contentTypes' => $contentTypes,
            'accepts' => $accepts,
            'authNames' => $authNames,
            'returnType' => $returnType,
        ];

        $response = $this->transport
            ? ($this->transport)($request)
            : $this->send($request);

        $status = (int)($response['status'] ?? 0);
        $body = (string)($response['body'] ?? '');
        $headers = is_array($response['headers'] ?? null) ? $response['headers'] : [];

        if ($status >= 400) {
            throw new ApiException('TikTok Business API request failed with HTTP status ' . $status, $status, $headers, $body);
        }

        if ($body === '') {
            return null;
        }

        $decoded = json_decode($body, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $body;
    }

    private function buildUrl(string $path, array $pathParams): string
    {
        $path = '/' . ltrim($path, '/');
        foreach ($pathParams as $name => $value) {
            $path = str_replace('{' . $name . '}', rawurlencode((string)$value), $path);
        }
        return $this->basePath . $path;
    }

    private function normalizeParams(array $params): array
    {
        $normalized = [];
        foreach ($params as $name => $value) {
            if ($value === null) {
                continue;
            }
            $normalized[$name] = $value instanceof JsonSerializable ? $value->jsonSerialize() : $value;
        }
        return $normalized;
    }

    private function normalizeBody(mixed $body): mixed
    {
        if ($body instanceof Model) {
            return $body->toArray();
        }
        if ($body instanceof JsonSerializable) {
            return $body->jsonSerialize();
        }
        return $body;
    }

    private function collectionDelimiter(string $collectionFormat): string
    {
        return match ($collectionFormat) {
            'ssv' => ' ',
            'tsv' => "\t",
            'pipes' => '|',
            default => ',',
        };
    }

    private function send(array $request): array
    {
        if (!function_exists('curl_init')) {
            throw new ApiException('No transport configured and ext-curl is unavailable.');
        }

        $url = $request['url'];
        if ($request['query']) {
            $url .= '?' . http_build_query($request['query']);
        }

        $headers = [];
        foreach ($request['headers'] as $name => $value) {
            $headers[] = $name . ': ' . (is_array($value) ? implode(',', $value) : $value);
        }
        if ($request['accepts']) {
            $headers[] = 'Accept: ' . $request['accepts'][0];
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $request['method']);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        if ($request['body'] !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request['body'], JSON_UNESCAPED_SLASHES));
            curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge($headers, ['Content-Type: application/json']));
        } elseif ($request['form']) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($request['form']));
        }

        $body = curl_exec($ch);
        if ($body === false) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new ApiException($error);
        }

        $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);

        return ['status' => $status, 'headers' => [], 'body' => (string)$body];
    }
}
