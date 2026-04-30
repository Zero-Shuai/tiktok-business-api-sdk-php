<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class AuthenticationApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function oauth2AccessToken(array $opts = []): mixed
    {
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/oauth2/access_token/',
            'POST',
            [],
            $queryParams,
            $headerParams,
            $formParams,
            $postBody,
            [],
            ['application/json'],
            ['application/json']
        );
    }
    public function oauth2AdvertiserGet(mixed $app_id = null, mixed $secret = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($app_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'app_id' when calling oauth2AdvertiserGet");
        }
        if ($secret === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'secret' when calling oauth2AdvertiserGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling oauth2AdvertiserGet");
        }
        $postBody = null;
        $queryParams = [
            'app_id' => $app_id,
            'secret' => $secret,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/oauth2/advertiser/get/',
            'GET',
            [],
            $queryParams,
            $headerParams,
            $formParams,
            $postBody,
            [],
            [],
            ['application/json']
        );
    }
}
