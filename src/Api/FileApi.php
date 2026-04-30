<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class FileApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function adImageUpload(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling adImageUpload");
        }
        $postBody = null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [
            'advertiser_id' => $opts['advertiser_id'] ?? null,
            'file_id' => $opts['file_id'] ?? null,
            'file_name' => $opts['file_name'] ?? null,
            'image_file' => $opts['image_file'] ?? null,
            'image_signature' => $opts['image_signature'] ?? null,
            'image_url' => $opts['image_url'] ?? null,
            'upload_type' => $opts['upload_type'] ?? null,
        ];

        return $this->apiClient->callApi(
            '/open_api/v1.3/file/image/ad/upload/',
            'POST',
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
    public function adVideoInfo(mixed $advertiser_id = null, mixed $video_ids = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling adVideoInfo");
        }
        if ($video_ids === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'video_ids' when calling adVideoInfo");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling adVideoInfo");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'video_ids' => $this->apiClient->buildCollectionParam($video_ids, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/file/video/ad/info/',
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
    public function adVideoSearch(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling adVideoSearch");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling adVideoSearch");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/file/video/ad/search/',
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
    public function adVideoUpload(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling adVideoUpload");
        }
        $postBody = null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [
            'advertiser_id' => $opts['advertiser_id'] ?? null,
            'auto_bind_enabled' => $opts['auto_bind_enabled'] ?? null,
            'auto_fix_enabled' => $opts['auto_fix_enabled'] ?? null,
            'file_id' => $opts['file_id'] ?? null,
            'file_name' => $opts['file_name'] ?? null,
            'flaw_detect' => $opts['flaw_detect'] ?? null,
            'is_third_party' => $opts['is_third_party'] ?? null,
            'upload_type' => $opts['upload_type'] ?? null,
            'video_file' => $opts['video_file'] ?? null,
            'video_id' => $opts['video_id'] ?? null,
            'video_signature' => $opts['video_signature'] ?? null,
            'video_url' => $opts['video_url'] ?? null,
        ];

        return $this->apiClient->callApi(
            '/open_api/v1.3/file/video/ad/upload/',
            'POST',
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
    public function fileImageAdInfo(mixed $advertiser_id = null, mixed $image_ids = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling fileImageAdInfo");
        }
        if ($image_ids === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'image_ids' when calling fileImageAdInfo");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling fileImageAdInfo");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'image_ids' => $this->apiClient->buildCollectionParam($image_ids, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/file/image/ad/info/',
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
