<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class CatalogApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function catalogAvailableCountryGet(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogAvailableCountryGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogAvailableCountryGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/available_country/get/',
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
    public function catalogCapitalize(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogCapitalize");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/capitalize/',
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
    public function catalogCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/create/',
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
    public function catalogDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/delete/',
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
    public function catalogEventsourceBind(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogEventsourceBind");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/eventsource/bind/',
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
    public function catalogEventsourceBindGet(mixed $catalog_id = null, mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($catalog_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'catalog_id' when calling catalogEventsourceBindGet");
        }
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogEventsourceBindGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogEventsourceBindGet");
        }
        $postBody = null;
        $queryParams = [
            'catalog_id' => $catalog_id,
            'bc_id' => $bc_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/eventsource_bind/get/',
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
    public function catalogEventsourceUnbind(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogEventsourceUnbind");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/eventsource/unbind/',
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
    public function catalogFeedCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogFeedCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/feed/create/',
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
    public function catalogFeedDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogFeedDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/feed/delete/',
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
    public function catalogFeedGet(mixed $catalog_id = null, mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($catalog_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'catalog_id' when calling catalogFeedGet");
        }
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogFeedGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogFeedGet");
        }
        $postBody = null;
        $queryParams = [
            'catalog_id' => $catalog_id,
            'feed_id' => $opts['feed_id'] ?? null,
            'bc_id' => $bc_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/feed/get/',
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
    public function catalogFeedLog(mixed $bc_id = null, mixed $catalog_id = null, mixed $feed_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogFeedLog");
        }
        if ($catalog_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'catalog_id' when calling catalogFeedLog");
        }
        if ($feed_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'feed_id' when calling catalogFeedLog");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogFeedLog");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'catalog_id' => $catalog_id,
            'feed_id' => $feed_id,
            'context_info' => $opts['context_info'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/feed/log/',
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
    public function catalogFeedUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogFeedUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/feed/update/',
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
    public function catalogGet(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogGet");
        }
        $postBody = null;
        $queryParams = [
            'catalog_id' => $opts['catalog_id'] ?? null,
            'bc_id' => $bc_id,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/get/',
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
    public function catalogLexiconGet(mixed $catalog_id = null, mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($catalog_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'catalog_id' when calling catalogLexiconGet");
        }
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogLexiconGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogLexiconGet");
        }
        $postBody = null;
        $queryParams = [
            'catalog_id' => $catalog_id,
            'bc_id' => $bc_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/lexicon/get/',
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
    public function catalogLocationCurrencyGet(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogLocationCurrencyGet");
        }
        $postBody = null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/location_currency/get/',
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
    public function catalogOverview(mixed $catalog_id = null, mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($catalog_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'catalog_id' when calling catalogOverview");
        }
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogOverview");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogOverview");
        }
        $postBody = null;
        $queryParams = [
            'catalog_id' => $catalog_id,
            'bc_id' => $bc_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/overview/',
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
    public function catalogProductDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogProductDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/product/delete/',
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
    public function catalogProductFile(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogProductFile");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/product/file/',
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
    public function catalogProductLog(mixed $bc_id = null, mixed $catalog_id = null, mixed $feed_log_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogProductLog");
        }
        if ($catalog_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'catalog_id' when calling catalogProductLog");
        }
        if ($feed_log_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'feed_log_id' when calling catalogProductLog");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogProductLog");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'catalog_id' => $catalog_id,
            'feed_log_id' => $feed_log_id,
            'advertiser_id' => $opts['advertiser_id'] ?? null,
            'language' => $opts['language'] ?? null,
            'context_info' => $opts['context_info'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/product/log/',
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
    public function catalogSetDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogSetDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/set/delete/',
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
    public function catalogSetGet(mixed $catalog_id = null, mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($catalog_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'catalog_id' when calling catalogSetGet");
        }
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogSetGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogSetGet");
        }
        $postBody = null;
        $queryParams = [
            'catalog_id' => $catalog_id,
            'bc_id' => $bc_id,
            'product_set_id' => $opts['product_set_id'] ?? null,
            'return_product_count' => $opts['return_product_count'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/set/get/',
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
    public function catalogSetProductGet(mixed $bc_id = null, mixed $catalog_id = null, mixed $product_set_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogSetProductGet");
        }
        if ($catalog_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'catalog_id' when calling catalogSetProductGet");
        }
        if ($product_set_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'product_set_id' when calling catalogSetProductGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogSetProductGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'catalog_id' => $catalog_id,
            'product_set_id' => $product_set_id,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/set/product/get/',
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
    public function catalogSetUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogSetUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/set/update/',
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
    public function catalogUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/update/',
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
    public function catalogVideoDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogVideoDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/video/delete/',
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
    public function catalogVideoGet(mixed $bc_id = null, mixed $catalog_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling catalogVideoGet");
        }
        if ($catalog_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'catalog_id' when calling catalogVideoGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling catalogVideoGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'catalog_id' => $catalog_id,
            'catalog_video_ids' => $this->apiClient->buildCollectionParam($opts['catalog_video_ids'] ?? null, 'multi'),
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/catalog/video/get/',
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
