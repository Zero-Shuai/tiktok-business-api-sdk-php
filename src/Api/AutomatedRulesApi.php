<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class AutomatedRulesApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function optimizerRuleBatchBind(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling optimizerRuleBatchBind");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/optimizer/rule/batch_bind/',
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
    public function optimizerRuleCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling optimizerRuleCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/optimizer/rule/create/',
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
    public function optimizerRuleGet(mixed $advertiser_id = null, mixed $rule_ids = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling optimizerRuleGet");
        }
        if ($rule_ids === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'rule_ids' when calling optimizerRuleGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling optimizerRuleGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'rule_ids' => $this->apiClient->buildCollectionParam($rule_ids, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/optimizer/rule/get/',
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
    public function optimizerRuleList(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling optimizerRuleList");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling optimizerRuleList");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'filtering' => $opts['filtering'] ?? null,
            'tzone' => $opts['tzone'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/optimizer/rule/list/',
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
    public function optimizerRuleResultGet(mixed $advertiser_id = null, mixed $result_detail = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling optimizerRuleResultGet");
        }
        if ($result_detail === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'result_detail' when calling optimizerRuleResultGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling optimizerRuleResultGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'result_detail' => $this->apiClient->buildCollectionParam($result_detail, 'multi'),
            'lang' => $opts['lang'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/optimizer/rule/result/get/',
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
    public function optimizerRuleResultList(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling optimizerRuleResultList");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling optimizerRuleResultList");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'filtering' => $opts['filtering'] ?? null,
            'lang' => $opts['lang'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/optimizer/rule/result/list/',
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
    public function optimizerRuleUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling optimizerRuleUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/optimizer/rule/update/',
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
