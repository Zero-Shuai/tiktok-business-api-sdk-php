<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class AccountManagementApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function advertiserInfo(mixed $advertiser_ids = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_ids === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_ids' when calling advertiserInfo");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling advertiserInfo");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_ids' => $this->apiClient->buildCollectionParam($advertiser_ids, 'multi'),
            'fields' => $this->apiClient->buildCollectionParam($opts['fields'] ?? null, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/advertiser/info/',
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
    public function advertiserUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling advertiserUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/advertiser/update/',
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
    public function pangleAudiencePackageGet(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling pangleAudiencePackageGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling pangleAudiencePackageGet");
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
            '/open_api/v1.3/pangle_audience_package/get/',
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
    public function pangleBlockListGet(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling pangleBlockListGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling pangleBlockListGet");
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
            '/open_api/v1.3/pangle_block_list/get/',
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
    public function pangleBlockListUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling pangleBlockListUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/pangle_block_list/update/',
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
    public function termCheck(mixed $advertiser_id = null, mixed $term_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling termCheck");
        }
        if ($term_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'term_type' when calling termCheck");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling termCheck");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'term_type' => $term_type,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/term/check/',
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
    public function termConfirm(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling termConfirm");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/term/confirm/',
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
    public function termGet(mixed $advertiser_id = null, mixed $term_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling termGet");
        }
        if ($term_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'term_type' when calling termGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling termGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'term_type' => $term_type,
            'lang' => $opts['lang'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/term/get/',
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
