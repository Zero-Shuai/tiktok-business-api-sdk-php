<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class APPManagementApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function appCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling appCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/app/create/',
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
    public function appInfo(mixed $advertiser_id = null, mixed $app_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling appInfo");
        }
        if ($app_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'app_id' when calling appInfo");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling appInfo");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'app_id' => $app_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/app/info/',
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
    public function appList(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling appList");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling appList");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'app_platform_ids' => $this->apiClient->buildCollectionParam($opts['app_platform_ids'] ?? null, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/app/list/',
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
    public function appOptimizationEvent(mixed $app_id = null, mixed $advertiser_id = null, mixed $optimization_goal = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($app_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'app_id' when calling appOptimizationEvent");
        }
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling appOptimizationEvent");
        }
        if ($optimization_goal === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'optimization_goal' when calling appOptimizationEvent");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling appOptimizationEvent");
        }
        $postBody = null;
        $queryParams = [
            'app_id' => $app_id,
            'advertiser_id' => $advertiser_id,
            'placement' => $this->apiClient->buildCollectionParam($opts['placement'] ?? null, 'multi'),
            'placement_type' => $opts['placement_type'] ?? null,
            'optimization_goal' => $optimization_goal,
            'objective' => $opts['objective'] ?? null,
            'available_only' => $opts['available_only'] ?? null,
            'is_skan' => $opts['is_skan'] ?? null,
            'app_promotion_type' => $opts['app_promotion_type'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/app/optimization_event/',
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
    public function appOptimizationEventRetargeting(mixed $app_id = null, mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($app_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'app_id' when calling appOptimizationEventRetargeting");
        }
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling appOptimizationEventRetargeting");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling appOptimizationEventRetargeting");
        }
        $postBody = null;
        $queryParams = [
            'app_id' => $app_id,
            'advertiser_id' => $advertiser_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/app/optimization_event/retargeting/',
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
    public function appUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling appUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/app/update/',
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
}
