# TikTok Business API SDK for PHP

This package is generated from the JavaScript SDK surface in `../js_sdk/src`.
It provides PHP API classes under `TikTok\BusinessApi\Api`, model classes under
`TikTok\BusinessApi\Model`, and a shared `ApiClient`.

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
use TikTok\BusinessApi\Api\ToolApi;
use TikTok\BusinessApi\ApiClient;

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
