#!/usr/bin/env python3
"""Generate the PHP SDK surface from the existing JavaScript SDK files."""

from __future__ import annotations

import re
from pathlib import Path


ROOT = Path(__file__).resolve().parents[2]
PHP_ROOT = ROOT / "php_sdk"
SRC = PHP_ROOT / "src"
JS_SRC = ROOT / "js_sdk" / "src"


def write(path: Path, content: str) -> None:
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(content, encoding="utf-8")


def php_name(name: str) -> str:
    name = re.sub(r"\W", "_", name)
    if re.match(r"^\d", name):
        name = "_" + name
    return name


def php_literal(value: str) -> str:
    return "'" + value.replace("\\", "\\\\").replace("'", "\\'") + "'"


def convert_expr(expr: str) -> str:
    expr = expr.strip()
    if expr in {"", "null"}:
        return "null"
    match = re.fullmatch(r"this\.apiClient\.buildCollectionParam\(opts\['([^']+)'\], '([^']+)'\)", expr)
    if match:
        return f"$this->apiClient->buildCollectionParam($opts[{php_literal(match.group(1))}] ?? null, {php_literal(match.group(2))})"
    match = re.fullmatch(r"this\.apiClient\.buildCollectionParam\(([A-Za-z_$][\w$]*), '([^']+)'\)", expr)
    if match:
        return f"$this->apiClient->buildCollectionParam(${php_name(match.group(1))}, {php_literal(match.group(2))})"
    match = re.fullmatch(r"opts\['([^']+)'\]", expr)
    if match:
        return f"$opts[{php_literal(match.group(1))}] ?? null"
    match = re.fullmatch(r"'([^']*)'", expr)
    if match:
        return php_literal(match.group(1))
    match = re.fullmatch(r"[A-Za-z_$][\w$]*", expr)
    if match:
        return "$" + php_name(expr)
    return "null"


def parse_object(block: str) -> list[tuple[str, str]]:
    body = block.strip()
    if not body:
        return []

    entries: list[tuple[str, str]] = []
    pattern = re.compile(r"'([^']+)'\s*:\s*(.*?)(?=,\s*'[^']+'\s*:|$)", re.S)
    for match in pattern.finditer(body):
        entries.append((match.group(1), convert_expr(match.group(2).strip().rstrip(","))))
    return entries


def format_array(name: str, entries: list[tuple[str, str]], indent: str = "        ") -> str:
    if not entries:
        return f"{indent}${name} = [];\n"
    lines = [f"{indent}${name} = ["]
    for key, expr in entries:
        lines.append(f"{indent}    {php_literal(key)} => {expr},")
    lines.append(f"{indent}];")
    return "\n".join(lines) + "\n"


def extract_brace_block(text: str, start: int) -> tuple[str, int]:
    depth = 0
    for idx in range(start, len(text)):
        char = text[idx]
        if char == "{":
            depth += 1
        elif char == "}":
            depth -= 1
            if depth == 0:
                return text[start + 1 : idx], idx + 1
    raise ValueError("unclosed block")


def generate_core() -> None:
    write(
        SRC / "ApiException.php",
        """<?php

declare(strict_types=1);

namespace TikTok\\BusinessApi;

class ApiException extends \\RuntimeException
{
    private int $statusCode;
    private array $responseHeaders;
    private string $responseBody;

    public function __construct(
        string $message,
        int $statusCode = 0,
        array $responseHeaders = [],
        string $responseBody = '',
        ?\\Throwable $previous = null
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
""",
    )
    write(
        SRC / "ApiClient.php",
        """<?php

declare(strict_types=1);

namespace TikTok\\BusinessApi;

use JsonSerializable;
use TikTok\\BusinessApi\\Model\\Model;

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
            'tsv' => \"\\t\",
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
""",
    )
    write(
        SRC / "Model" / "Model.php",
        """<?php

declare(strict_types=1);

namespace TikTok\\BusinessApi\\Model;

use ArrayAccess;
use JsonSerializable;

class Model implements ArrayAccess, JsonSerializable
{
    protected array $data = [];

    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    public static function constructFromObject(array|object|null $data, ?self $obj = null): static
    {
        $instance = $obj ?? new static();
        if ($data !== null) {
            foreach ((array)$data as $key => $value) {
                $instance->data[$key] = $value;
            }
        }
        return $instance;
    }

    public function __get(string $name): mixed
    {
        return $this->data[$name] ?? null;
    }

    public function __set(string $name, mixed $value): void
    {
        $this->data[$name] = $value;
    }

    public function toArray(): array
    {
        return $this->data;
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }

    public function offsetExists(mixed $offset): bool
    {
        return array_key_exists($offset, $this->data);
    }

    public function offsetGet(mixed $offset): mixed
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if ($offset === null) {
            $this->data[] = $value;
            return;
        }
        $this->data[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        unset($this->data[$offset]);
    }
}
""",
    )


def generate_models() -> None:
    for js_file in sorted((JS_SRC / "model").glob("*.js")):
        class_name = js_file.stem
        if class_name == "Model":
            continue
        write(
            SRC / "Model" / f"{class_name}.php",
            f"""<?php

declare(strict_types=1);

namespace TikTok\\BusinessApi\\Model;

class {class_name} extends Model
{{
}}
""",
        )


def generate_api_file(js_file: Path) -> None:
    text = js_file.read_text(encoding="utf-8")
    class_name = js_file.stem
    methods: list[str] = []

    for match in re.finditer(r"^\s{4}([A-Za-z_]\w*)\(([^)]*)\)\s*\{", text, re.M):
        method_name = match.group(1)
        if method_name == "constructor":
            continue
        block, _ = extract_brace_block(text, match.end() - 1)
        call_match = re.search(r"callApi\(\s*'([^']+)'\s*,\s*'([^']+)'", block)
        if not call_match:
            continue

        params = [p.strip() for p in match.group(2).split(",") if p.strip() and p.strip() != "callback"]
        has_opts = "opts" in params
        signature_parts = []
        for param in params:
            if param == "opts":
                signature_parts.append("array $opts = []")
            else:
                signature_parts.append(f"mixed ${php_name(param)} = null")
        if not has_opts:
            signature_parts.append("array $opts = []")

        required = list(dict.fromkeys(re.findall(r"required parameter '([^']+)'", block)))
        query = re.search(r"let queryParams = \{(.*?)\};", block, re.S)
        headers = re.search(r"let headerParams = \{(.*?)\};", block, re.S)
        form = re.search(r"let formParams = \{(.*?)\};", block, re.S)
        post_body = "$opts['body'] ?? null" if "let postBody = opts['body'];" in block else "null"
        content_types = "['application/json']" if "let contentTypes = ['application/json'];" in block else "[]"
        accepts = "['application/json']" if "let accepts = ['application/json'];" in block else "[]"

        body_lines = [f"    public function {method_name}(" + ", ".join(signature_parts) + "): mixed", "    {"]
        for required_name in required:
            var = "$" + php_name(required_name)
            body_lines.append(f"        if ({var} === null) {{")
            body_lines.append(f"            throw new \\InvalidArgumentException(\"Missing the required parameter '{required_name}' when calling {method_name}\");")
            body_lines.append("        }")
        body_lines.append(f"        $postBody = {post_body};")
        body_lines.append(format_array("queryParams", parse_object(query.group(1) if query else ""), "        ").rstrip())
        body_lines.append(format_array("headerParams", parse_object(headers.group(1) if headers else ""), "        ").rstrip())
        body_lines.append(format_array("formParams", parse_object(form.group(1) if form else ""), "        ").rstrip())
        body_lines.append("")
        body_lines.append("        return $this->apiClient->callApi(")
        body_lines.append(f"            {php_literal(call_match.group(1))},")
        body_lines.append(f"            {php_literal(call_match.group(2))},")
        body_lines.append("            [],")
        body_lines.append("            $queryParams,")
        body_lines.append("            $headerParams,")
        body_lines.append("            $formParams,")
        body_lines.append("            $postBody,")
        body_lines.append("            [],")
        body_lines.append(f"            {content_types},")
        body_lines.append(f"            {accepts}")
        body_lines.append("        );")
        body_lines.append("    }")
        methods.append("\n".join(body_lines))

    write(
        SRC / "Api" / f"{class_name}.php",
        f"""<?php

declare(strict_types=1);

namespace TikTok\\BusinessApi\\Api;

use TikTok\\BusinessApi\\ApiClient;

class {class_name}
{{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {{
        $this->apiClient = $apiClient ?? new ApiClient();
    }}

{chr(10).join(methods)}
}}
""",
    )


def generate_apis() -> None:
    for js_file in sorted((JS_SRC / "api").glob("*.js")):
        generate_api_file(js_file)


def generate_readme() -> None:
    write(
        PHP_ROOT / "README.md",
        """# TikTok Business API SDK for PHP

This package is generated from the JavaScript SDK surface in `../js_sdk/src`.
It provides PHP API classes under `TikTok\\BusinessApi\\Api`, model classes under
`TikTok\\BusinessApi\\Model`, and a shared `ApiClient`.

## Install

Requires PHP 8.0+, `ext-json`, and `ext-curl`.

```bash
composer install
```

For local path usage from another project:

```json
{
  "repositories": [{"type": "path", "url": "../tiktok-business-api-sdk/php_sdk"}],
  "require": {"zero-shuai/tiktok-business-api-sdk-php": "*"}
}
```

After publishing to Packagist:

```bash
composer require zero-shuai/tiktok-business-api-sdk-php
```

## Example

```php
use TikTok\\BusinessApi\\Api\\ToolApi;
use TikTok\\BusinessApi\\ApiClient;

$api = new ToolApi(new ApiClient());
$response = $api->searchRegion('ADVERTISER_ID', 'ACCESS_TOKEN', [
    'language' => 'en',
]);
```

Set credentials from environment variables or your secret manager. Do not commit
real access tokens, advertiser IDs, app secrets, or account data.

## Test

```bash
composer test
```
""",
    )


def main() -> None:
    generate_core()
    generate_models()
    generate_apis()
    generate_readme()


if __name__ == "__main__":
    main()
