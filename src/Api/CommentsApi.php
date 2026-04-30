<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class CommentsApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function blockedwordCheck(mixed $advertiser_id = null, mixed $blocked_words = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling blockedwordCheck");
        }
        if ($blocked_words === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'blocked_words' when calling blockedwordCheck");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling blockedwordCheck");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'blocked_words' => $this->apiClient->buildCollectionParam($blocked_words, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/blockedword/check/',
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
    public function blockedwordCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling blockedwordCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/blockedword/create/',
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
    public function blockedwordDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling blockedwordDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/blockedword/delete/',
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
    public function blockedwordList(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling blockedwordList");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling blockedwordList");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'page_info' => $opts['page_info'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/blockedword/list/',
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
    public function blockedwordTaskCheck(mixed $task_id = null, mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($task_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'task_id' when calling blockedwordTaskCheck");
        }
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling blockedwordTaskCheck");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling blockedwordTaskCheck");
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
            '/open_api/v1.3/blockedword/task/check/',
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
    public function blockedwordTaskCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling blockedwordTaskCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/blockedword/task/create/',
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
    public function blockedwordUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling blockedwordUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/blockedword/update/',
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
    public function commentDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling commentDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/comment/delete/',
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
    public function commentList(mixed $advertiser_id = null, mixed $start_time = null, mixed $end_time = null, mixed $search_field = null, mixed $search_value = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling commentList");
        }
        if ($start_time === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'start_time' when calling commentList");
        }
        if ($end_time === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'end_time' when calling commentList");
        }
        if ($search_field === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'search_field' when calling commentList");
        }
        if ($search_value === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'search_value' when calling commentList");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling commentList");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'start_time' => $start_time,
            'end_time' => $end_time,
            'sort_field' => $opts['sort_field'] ?? null,
            'sort_type' => $opts['sort_type'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
            'comment_type' => $this->apiClient->buildCollectionParam($opts['comment_type'] ?? null, 'multi'),
            'comment_status' => $this->apiClient->buildCollectionParam($opts['comment_status'] ?? null, 'multi'),
            'search_field' => $search_field,
            'search_value' => $search_value,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/comment/list/',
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
    public function commentPost(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling commentPost");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/comment/post/',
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
    public function commentReference(mixed $advertiser_id = null, mixed $comment_id = null, mixed $comment_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling commentReference");
        }
        if ($comment_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'comment_id' when calling commentReference");
        }
        if ($comment_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'comment_type' when calling commentReference");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling commentReference");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'comment_id' => $comment_id,
            'comment_type' => $comment_type,
            'original_comment_id' => $opts['original_comment_id'] ?? null,
            'app' => $opts['app'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/comment/reference/',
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
    public function commentStatusUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling commentStatusUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/comment/status/update/',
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
    public function commentTaskCheck(mixed $task_id = null, mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($task_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'task_id' when calling commentTaskCheck");
        }
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling commentTaskCheck");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling commentTaskCheck");
        }
        $postBody = null;
        $queryParams = [
            'task_id' => $task_id,
            'advertiser_id' => $advertiser_id,
            'source' => $opts['source'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/comment/task/check/',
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
    public function commentTaskCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling commentTaskCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/comment/task/create/',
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
