<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class StoreApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function gmvMaxExclusiveAuthorizationCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling gmvMaxExclusiveAuthorizationCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/gmv_max/exclusive_authorization/create/',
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
    public function gmvMaxExclusiveAuthorizationGet(mixed $advertiser_id = null, mixed $store_id = null, mixed $store_authorized_bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling gmvMaxExclusiveAuthorizationGet");
        }
        if ($store_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'store_id' when calling gmvMaxExclusiveAuthorizationGet");
        }
        if ($store_authorized_bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'store_authorized_bc_id' when calling gmvMaxExclusiveAuthorizationGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling gmvMaxExclusiveAuthorizationGet");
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
            '/open_api/v1.3/gmv_max/exclusive_authorization/get/',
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
    public function gmvMaxStoreList(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling gmvMaxStoreList");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling gmvMaxStoreList");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/gmv_max/store/list/',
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
    public function gmvMaxStoreShopAdUsageCheck(mixed $advertiser_id = null, mixed $store_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling gmvMaxStoreShopAdUsageCheck");
        }
        if ($store_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'store_id' when calling gmvMaxStoreShopAdUsageCheck");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling gmvMaxStoreShopAdUsageCheck");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'store_id' => $store_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/gmv_max/store/shop_ad_usage_check/',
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
