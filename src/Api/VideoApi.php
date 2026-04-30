<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class VideoApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function gmvMaxVideoGet(mixed $advertiser_id = null, mixed $store_id = null, mixed $store_authorized_bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling gmvMaxVideoGet");
        }
        if ($store_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'store_id' when calling gmvMaxVideoGet");
        }
        if ($store_authorized_bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'store_authorized_bc_id' when calling gmvMaxVideoGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling gmvMaxVideoGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'store_id' => $store_id,
            'store_authorized_bc_id' => $store_authorized_bc_id,
            'spu_id_list' => $this->apiClient->buildCollectionParam($opts['spu_id_list'] ?? null, 'multi'),
            'identity_list' => $this->apiClient->buildCollectionParam($opts['identity_list'] ?? null, 'multi'),
            'need_auth_code_video' => $opts['need_auth_code_video'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
            'custom_posts_eligible' => $opts['custom_posts_eligible'] ?? null,
            'sort_field' => $opts['sort_field'] ?? null,
            'sort_type' => $opts['sort_type'] ?? null,
            'keyword' => $opts['keyword'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/gmv_max/video/get/',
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
