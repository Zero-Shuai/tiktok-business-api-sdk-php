<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class RecommendToolApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function toolTargetingCategoryRecommend(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolTargetingCategoryRecommend");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/targeting_category/recommend/',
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
