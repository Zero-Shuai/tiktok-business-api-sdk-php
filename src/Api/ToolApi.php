<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class ToolApi
{
    private ApiClient $apiClient;

    public function __construct(?ApiClient $apiClient = null)
    {
        $this->apiClient = $apiClient ?? new ApiClient();
    }

    public function searchRegion(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling searchRegion");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling searchRegion");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'language' => $opts['language'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/search/region/',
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
    public function toolActionCategory(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolActionCategory");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolActionCategory");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'special_industries' => $this->apiClient->buildCollectionParam($opts['special_industries'] ?? null, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/action_category/',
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
    public function toolBidRecommend(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolBidRecommend");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/bid/recommend/',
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
    public function toolBrandSafetyPartnerAuthorizeStatus(mixed $partner = null, mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($partner === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'partner' when calling toolBrandSafetyPartnerAuthorizeStatus");
        }
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolBrandSafetyPartnerAuthorizeStatus");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolBrandSafetyPartnerAuthorizeStatus");
        }
        $postBody = null;
        $queryParams = [
            'partner' => $partner,
            'advertiser_id' => $advertiser_id,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/brand_safety/partner/authorize/status/',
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
    public function toolCarrier(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolCarrier");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolCarrier");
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
            '/open_api/v1.3/tool/carrier/',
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
    public function toolContextualTagGet(mixed $advertiser_id = null, mixed $objective_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolContextualTagGet");
        }
        if ($objective_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'objective_type' when calling toolContextualTagGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolContextualTagGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'objective_type' => $objective_type,
            'region_codes' => $this->apiClient->buildCollectionParam($opts['region_codes'] ?? null, 'multi'),
            'brand_safety_type' => $opts['brand_safety_type'] ?? null,
            'rf_campaign_type' => $opts['rf_campaign_type'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/contextual_tag/get/',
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
    public function toolContextualTagInfo(mixed $advertiser_id = null, mixed $contextual_tag_ids = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolContextualTagInfo");
        }
        if ($contextual_tag_ids === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'contextual_tag_ids' when calling toolContextualTagInfo");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolContextualTagInfo");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'contextual_tag_ids' => $this->apiClient->buildCollectionParam($contextual_tag_ids, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/contextual_tag/info/',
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
    public function toolDeviceModel(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolDeviceModel");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolDeviceModel");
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
            '/open_api/v1.3/tool/device_model/',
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
    public function toolDiagnosisSearchHealth(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolDiagnosisSearchHealth");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolDiagnosisSearchHealth");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'adgroup_id' => $opts['adgroup_id'] ?? null,
            'ad_ids' => $this->apiClient->buildCollectionParam($opts['ad_ids'] ?? null, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/diagnosis/search/health/',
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
    public function toolHashtagGet(mixed $advertiser_id = null, mixed $keyword_ids = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolHashtagGet");
        }
        if ($keyword_ids === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'keyword_ids' when calling toolHashtagGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolHashtagGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'keyword_ids' => $this->apiClient->buildCollectionParam($keyword_ids, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/hashtag/get/',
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
    public function toolHashtagRecommend(mixed $advertiser_id = null, mixed $keywords = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolHashtagRecommend");
        }
        if ($keywords === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'keywords' when calling toolHashtagRecommend");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolHashtagRecommend");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'keywords' => $this->apiClient->buildCollectionParam($keywords, 'multi'),
            'operator' => $opts['operator'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/hashtag/recommend/',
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
    public function toolInterestCategory(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolInterestCategory");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolInterestCategory");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'version' => $opts['version'] ?? null,
            'placements' => $this->apiClient->buildCollectionParam($opts['placements'] ?? null, 'multi'),
            'special_industries' => $this->apiClient->buildCollectionParam($opts['special_industries'] ?? null, 'multi'),
            'language' => $opts['language'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/interest_category/',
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
    public function toolInterestKeywordGet(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolInterestKeywordGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolInterestKeywordGet");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'filtering' => $opts['filtering'] ?? null,
            'keyword_query' => $this->apiClient->buildCollectionParam($opts['keyword_query'] ?? null, 'multi'),
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/interest_keyword/get/',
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
    public function toolInterestKeywordRecommend(mixed $advertiser_id = null, mixed $keyword = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolInterestKeywordRecommend");
        }
        if ($keyword === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'keyword' when calling toolInterestKeywordRecommend");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolInterestKeywordRecommend");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'keyword' => $keyword,
            'language' => $opts['language'] ?? null,
            'limit' => $opts['limit'] ?? null,
            'mode' => $opts['mode'] ?? null,
            'audience_type' => $opts['audience_type'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/interest_keyword/recommend/',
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
    public function toolLanguage(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolLanguage");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolLanguage");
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
            '/open_api/v1.3/tool/language/',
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
    public function toolOpenUrl(mixed $advertiser_id = null, mixed $url = null, mixed $url_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolOpenUrl");
        }
        if ($url === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'url' when calling toolOpenUrl");
        }
        if ($url_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'url_type' when calling toolOpenUrl");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolOpenUrl");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'url' => $url,
            'url_type' => $url_type,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/open_url/',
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
    public function toolOsVersion(mixed $advertiser_id = null, mixed $os_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolOsVersion");
        }
        if ($os_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'os_type' when calling toolOsVersion");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolOsVersion");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'os_type' => $os_type,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/os_version/',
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
    public function toolPhoneRegionCode(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolPhoneRegionCode");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolPhoneRegionCode");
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
            '/open_api/v1.3/tool/phone_region_code/',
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
    public function toolRegion(mixed $advertiser_id = null, mixed $placements = null, mixed $objective_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolRegion");
        }
        if ($placements === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'placements' when calling toolRegion");
        }
        if ($objective_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'objective_type' when calling toolRegion");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolRegion");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'placements' => $this->apiClient->buildCollectionParam($placements, 'multi'),
            'objective_type' => $objective_type,
            'promotion_target_type' => $opts['promotion_target_type'] ?? null,
            'operating_system' => $opts['operating_system'] ?? null,
            'brand_safety_type' => $opts['brand_safety_type'] ?? null,
            'brand_safety_partner' => $opts['brand_safety_partner'] ?? null,
            'level_range' => $opts['level_range'] ?? null,
            'rf_campaign_type' => $opts['rf_campaign_type'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/region/',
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
    public function toolTargetingInfo(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolTargetingInfo");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/targeting/info/',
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
    public function toolTargetingList(mixed $advertiser_id = null, mixed $location_ids = null, mixed $scene = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolTargetingList");
        }
        if ($location_ids === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'location_ids' when calling toolTargetingList");
        }
        if ($scene === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'scene' when calling toolTargetingList");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolTargetingList");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'location_ids' => $this->apiClient->buildCollectionParam($location_ids, 'multi'),
            'scene' => $scene,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/targeting/list/',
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
    public function toolTargetingSearch(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolTargetingSearch");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/targeting/search/',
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
    public function toolTimezone(mixed $advertiser_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolTimezone");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolTimezone");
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
            '/open_api/v1.3/tool/timezone/',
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
    public function toolUrlValidate(mixed $advertiser_id = null, mixed $url = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolUrlValidate");
        }
        if ($url === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'url' when calling toolUrlValidate");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolUrlValidate");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'url' => $url,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/url_validate/',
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
    public function toolVboStatus(mixed $advertiser_id = null, mixed $objective_type = null, mixed $promotion_type = null, mixed $placements = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($advertiser_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'advertiser_id' when calling toolVboStatus");
        }
        if ($objective_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'objective_type' when calling toolVboStatus");
        }
        if ($promotion_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'promotion_type' when calling toolVboStatus");
        }
        if ($placements === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'placements' when calling toolVboStatus");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling toolVboStatus");
        }
        $postBody = null;
        $queryParams = [
            'advertiser_id' => $advertiser_id,
            'objective_type' => $objective_type,
            'promotion_type' => $promotion_type,
            'placements' => $this->apiClient->buildCollectionParam($placements, 'multi'),
            'pixel_id' => $opts['pixel_id'] ?? null,
            'app_id' => $opts['app_id'] ?? null,
            'optimization_event' => $opts['optimization_event'] ?? null,
            'ios14_quota_type' => $opts['ios14_quota_type'] ?? null,
            'app_promotion_type' => $opts['app_promotion_type'] ?? null,
            'store_id' => $opts['store_id'] ?? null,
            'campaign_app_profile_page_state' => $opts['campaign_app_profile_page_state'] ?? null,
            'is_smart_performance_campaign' => $opts['is_smart_performance_campaign'] ?? null,
            'budget_optimize_on' => $opts['budget_optimize_on'] ?? null,
            'campaign_type' => $opts['campaign_type'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/tool/vbo_status/',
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
