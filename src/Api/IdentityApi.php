<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class IdentityApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function gmvMaxIdentityGet(mixed $advertiser_id = null, mixed $store_id = null, mixed $store_authorized_bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling gmvMaxIdentityGet");
        }
        if ($store_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'store_id' when calling gmvMaxIdentityGet");
        }
        if ($store_authorized_bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'store_authorized_bc_id' when calling gmvMaxIdentityGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling gmvMaxIdentityGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'store_id' => $store_id,
            'store_authorized_bc_id' => $store_authorized_bc_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/gmv_max/identity/get/',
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
    public function identityCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling identityCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/identity/create/',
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
    public function identityGet(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling identityGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling identityGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'identity_type' => $opts['identity_type'] ?? null,
            'identity_authorized_bc_id' => $opts['identity_authorized_bc_id'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/identity/get/',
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
    public function identityVideoInfo(mixed $Access_Token = null, mixed $advertiser_id = null, mixed $identity_type = null, mixed $identity_id = null, mixed $item_id = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling identityVideoInfo");
        }
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling identityVideoInfo");
        }
        if ($identity_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'identity_type' when calling identityVideoInfo");
        }
        if ($identity_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'identity_id' when calling identityVideoInfo");
        }
        if ($item_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'item_id' when calling identityVideoInfo");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'identity_type' => $identity_type,
            'identity_id' => $identity_id,
            'identity_authorized_bc_id' => $opts['identity_authorized_bc_id'] ?? null,
            'item_id' => $item_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/identity/video/info/',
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
