<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class ReportingApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function gmvMaxReportGet(mixed $advertiser_id = null, mixed $store_ids = null, mixed $dimensions = null, mixed $metrics = null, mixed $start_date = null, mixed $end_date = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling gmvMaxReportGet");
        }
        if ($store_ids === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'store_ids' when calling gmvMaxReportGet");
        }
        if ($dimensions === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'dimensions' when calling gmvMaxReportGet");
        }
        if ($metrics === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'metrics' when calling gmvMaxReportGet");
        }
        if ($start_date === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'start_date' when calling gmvMaxReportGet");
        }
        if ($end_date === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'end_date' when calling gmvMaxReportGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling gmvMaxReportGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'store_ids' => $this->apiClient->buildCollectionParam($store_ids, 'multi'),
            'dimensions' => $this->apiClient->buildCollectionParam($dimensions, 'multi'),
            'metrics' => $this->apiClient->buildCollectionParam($metrics, 'multi'),
            'enable_total_metrics' => $opts['enable_total_metrics'] ?? null,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'filtering' => $opts['filtering'] ?? null,
            'sort_field' => $opts['sort_field'] ?? null,
            'sort_type' => $opts['sort_type'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
            'context_info' => $opts['context_info'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/gmv_max/report/get/',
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
    public function reportIntegratedGet(mixed $report_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($report_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'report_type' when calling reportIntegratedGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling reportIntegratedGet");
        }
        $postBody = null;
        $queryParams = [
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
            'enable_total_metrics' => $opts['enable_total_metrics'] ?? null,
            'multi_adv_report_in_utc_time' => $opts['multi_adv_report_in_utc_time'] ?? null,
            'query_mode' => $opts['query_mode'] ?? null,
            'advertiser_id' => $opts['advertiser_id'] ?? null,
            'advertiser_ids' => $this->apiClient->buildCollectionParam($opts['advertiser_ids'] ?? null, 'multi'),
            'bc_id' => $opts['bc_id'] ?? null,
            'service_type' => $opts['service_type'] ?? null,
            'report_type' => $report_type,
            'data_level' => $opts['data_level'] ?? null,
            'dimensions' => $this->apiClient->buildCollectionParam($opts['dimensions'] ?? null, 'multi'),
            'metrics' => $this->apiClient->buildCollectionParam($opts['metrics'] ?? null, 'multi'),
            'start_date' => $opts['start_date'] ?? null,
            'end_date' => $opts['end_date'] ?? null,
            'query_lifetime' => $opts['query_lifetime'] ?? null,
            'order_field' => $opts['order_field'] ?? null,
            'order_type' => $opts['order_type'] ?? null,
            'filtering' => $this->apiClient->buildCollectionParam($opts['filtering'] ?? null, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/report/integrated/get/',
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
    public function reportTaskCancel(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling reportTaskCancel");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/report/task/cancel/',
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
    public function reportTaskCheck(mixed $task_id = null, mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($task_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'task_id' when calling reportTaskCheck");
        }
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling reportTaskCheck");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling reportTaskCheck");
        }
        $postBody = null;
        $queryParams = [
            'task_id' => $task_id,
            'advertiser_id' => $advertiser_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/report/task/check/',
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
    public function reportTaskCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling reportTaskCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/report/task/create/',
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
    public function smartPlusMaterialReportBreakdown(mixed $advertiser_id = null, mixed $dimensions = null, mixed $start_date = null, mixed $end_date = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling smartPlusMaterialReportBreakdown");
        }
        if ($dimensions === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'dimensions' when calling smartPlusMaterialReportBreakdown");
        }
        if ($start_date === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'start_date' when calling smartPlusMaterialReportBreakdown");
        }
        if ($end_date === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'end_date' when calling smartPlusMaterialReportBreakdown");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling smartPlusMaterialReportBreakdown");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'dimensions' => $this->apiClient->buildCollectionParam($dimensions, 'multi'),
            'metrics' => $this->apiClient->buildCollectionParam($opts['metrics'] ?? null, 'multi'),
            'start_date' => $start_date,
            'end_date' => $end_date,
            'filtering' => $opts['filtering'] ?? null,
            'sort_field' => $opts['sort_field'] ?? null,
            'sort_type' => $opts['sort_type'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/smart_plus/material_report/breakdown/',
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
    public function smartPlusMaterialReportOverview(mixed $advertiser_id = null, mixed $dimensions = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling smartPlusMaterialReportOverview");
        }
        if ($dimensions === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'dimensions' when calling smartPlusMaterialReportOverview");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling smartPlusMaterialReportOverview");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'dimensions' => $this->apiClient->buildCollectionParam($dimensions, 'multi'),
            'metrics' => $this->apiClient->buildCollectionParam($opts['metrics'] ?? null, 'multi'),
            'start_date' => $opts['start_date'] ?? null,
            'end_date' => $opts['end_date'] ?? null,
            'query_lifetime' => $opts['query_lifetime'] ?? null,
            'filtering' => $opts['filtering'] ?? null,
            'sort_field' => $opts['sort_field'] ?? null,
            'sort_type' => $opts['sort_type'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/smart_plus/material_report/overview/',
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
