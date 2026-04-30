<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use TikTok\BusinessApi\Api\CampaignCreationApi;
use TikTok\BusinessApi\Api\AdAcoApi;
use TikTok\BusinessApi\Api\ToolApi;
use TikTok\BusinessApi\ApiClient;
use TikTok\BusinessApi\Model\CampaignCreateBody;

$failures = 0;

function assertSameValue(mixed $expected, mixed $actual, string $message): void
{
    global $failures;

    if ($expected !== $actual) {
        $failures++;
        fwrite(STDERR, "FAIL: {$message}\nExpected: " . var_export($expected, true) . "\nActual: " . var_export($actual, true) . "\n");
    }
}

function assertTrueValue(bool $condition, string $message): void
{
    global $failures;

    if (!$condition) {
        $failures++;
        fwrite(STDERR, "FAIL: {$message}\n");
    }
}

$captured = [];
$client = new ApiClient('https://example.test', function (array $request) use (&$captured): array {
    $captured = $request;

    return [
        'status' => 200,
        'headers' => ['content-type' => 'application/json'],
        'body' => '{"code":0,"message":"OK"}',
    ];
});

$toolApi = new ToolApi($client);
$result = $toolApi->searchRegion('12345', 'token-value', ['language' => 'en']);

assertSameValue('/open_api/v1.3/search/region/', $captured['path'], 'ToolApi preserves endpoint path');
assertSameValue('GET', $captured['method'], 'ToolApi preserves HTTP method');
assertSameValue('12345', $captured['query']['advertiser_id'], 'ToolApi sends required query parameter');
assertSameValue('en', $captured['query']['language'], 'ToolApi sends optional query parameter');
assertSameValue('token-value', $captured['headers']['Access-Token'], 'ToolApi sends access token header');
assertSameValue(0, $result['code'], 'ApiClient decodes JSON responses');

try {
    $toolApi->searchRegion(null, 'token-value');
    assertTrueValue(false, 'ToolApi rejects missing required parameters');
} catch (InvalidArgumentException $exception) {
    assertTrueValue(str_contains($exception->getMessage(), 'advertiser_id'), 'ToolApi names missing required parameter');
}

$body = new CampaignCreateBody([
    'advertiser_id' => '12345',
    'campaign_name' => 'Spring Sale',
    'objective_type' => 'TRAFFIC',
]);

assertSameValue('Spring Sale', $body->campaign_name, 'Model exposes data as properties');
assertSameValue('TRAFFIC', $body->toArray()['objective_type'], 'Model serializes to arrays');

$campaignApi = new CampaignCreationApi($client);
$campaignApi->campaignCreate('token-value', ['body' => $body]);

assertSameValue('POST', $captured['method'], 'Campaign create uses POST');
assertSameValue('token-value', $captured['headers']['Access-Token'], 'Campaign create sends access token');
assertSameValue('Spring Sale', $captured['body']['campaign_name'], 'Campaign create serializes model body');

$adAcoApi = new AdAcoApi($client);
$adAcoApi->adAcoGet('12345', ['adgroup-1', 'adgroup-2'], 'token-value');

assertSameValue(['adgroup-1', 'adgroup-2'], $captured['query']['adgroup_ids'], 'Required collection query parameters are preserved');

if ($failures > 0) {
    fwrite(STDERR, "{$failures} test assertion(s) failed.\n");
    exit(1);
}

fwrite(STDOUT, "All PHP SDK tests passed.\n");
