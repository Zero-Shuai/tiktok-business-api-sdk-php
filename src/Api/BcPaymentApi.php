<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class BcPaymentApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function advertiserBalanceGet(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling advertiserBalanceGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling advertiserBalanceGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'child_bc_id' => $opts['child_bc_id'] ?? null,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/advertiser/balance/get/',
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
    public function advertiserTransactionGet(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling advertiserTransactionGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling advertiserTransactionGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/advertiser/transaction/get/',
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
    public function bcBalanceGet(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcBalanceGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcBalanceGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'child_bc_id' => $opts['child_bc_id'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/balance/get/',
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
    public function bcTransactionGet(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcTransactionGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcTransactionGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'filtering' => $opts['filtering'] ?? null,
            'start_date' => $opts['start_date'] ?? null,
            'end_date' => $opts['end_date'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/transaction/get/',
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
    public function bcTransfer(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcTransfer");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/transfer/',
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
