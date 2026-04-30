<?php

declare(strict_types=1);

namespace TikTok\BusinessApi\Api;

use TikTok\BusinessApi\ApiClient;

class BCApi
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
    public function bcAccountTransactionGet(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAccountTransactionGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $opts['bc_id'] ?? null,
            'child_bc_id' => $opts['child_bc_id'] ?? null,
            'transaction_level' => $opts['transaction_level'] ?? null,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/account/transaction/get/',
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
    public function bcAdvertiserCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAdvertiserCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/advertiser/create/',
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
    public function bcAssetAdminDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetAdminDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset/admin/delete/',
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
    public function bcAssetAdminGet(mixed $bc_id = null, mixed $asset_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcAssetAdminGet");
        }
        if ($asset_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'asset_type' when calling bcAssetAdminGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetAdminGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'child_bc_id' => $opts['child_bc_id'] ?? null,
            'asset_type' => $asset_type,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset/admin/get/',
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
    public function bcAssetAssign(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetAssign");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset/assign/',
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
    public function bcAssetGet(mixed $bc_id = null, mixed $asset_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcAssetGet");
        }
        if ($asset_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'asset_type' when calling bcAssetGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'asset_type' => $asset_type,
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
            '/open_api/v1.3/bc/asset/get/',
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
    public function bcAssetGroupCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetGroupCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset_group/create/',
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
    public function bcAssetGroupDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetGroupDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset_group/delete/',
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
    public function bcAssetGroupGet(mixed $bc_id = null, mixed $asset_group_id = null, mixed $query_entity = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcAssetGroupGet");
        }
        if ($asset_group_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'asset_group_id' when calling bcAssetGroupGet");
        }
        if ($query_entity === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'query_entity' when calling bcAssetGroupGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetGroupGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'asset_group_id' => $asset_group_id,
            'query_entity' => $query_entity,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset_group/get/',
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
    public function bcAssetGroupList(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcAssetGroupList");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetGroupList");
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
            '/open_api/v1.3/bc/asset_group/list/',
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
    public function bcAssetGroupUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetGroupUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset_group/update/',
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
    public function bcAssetMemberGet(mixed $bc_id = null, mixed $asset_type = null, mixed $asset_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcAssetMemberGet");
        }
        if ($asset_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'asset_type' when calling bcAssetMemberGet");
        }
        if ($asset_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'asset_id' when calling bcAssetMemberGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetMemberGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'asset_type' => $asset_type,
            'asset_id' => $asset_id,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset/member/get/',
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
    public function bcAssetPartnerGet(mixed $bc_id = null, mixed $asset_type = null, mixed $asset_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcAssetPartnerGet");
        }
        if ($asset_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'asset_type' when calling bcAssetPartnerGet");
        }
        if ($asset_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'asset_id' when calling bcAssetPartnerGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetPartnerGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'asset_type' => $asset_type,
            'asset_id' => $asset_id,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset/partner/get/',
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
    public function bcAssetUnassign(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcAssetUnassign");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/asset/unassign/',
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
    public function bcBillingGroupCreate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcBillingGroupCreate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/billing_group/create/',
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
    public function bcBillingGroupGet(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcBillingGroupGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcBillingGroupGet");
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
            '/open_api/v1.3/bc/billing_group/get/',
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
    public function bcBillingGroupUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcBillingGroupUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/billing_group/update/',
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
    public function bcGet(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $opts['bc_id'] ?? null,
            'scene' => $opts['scene'] ?? null,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/get/',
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
    public function bcImageUpload(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcImageUpload");
        }
        $postBody = null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [
            'bc_id' => $opts['bc_id'] ?? null,
            'image_file' => $opts['image_file'] ?? null,
        ];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/image/upload/',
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
    public function bcInvoiceUnpaidGet(mixed $bc_id = null, mixed $invoice_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcInvoiceUnpaidGet");
        }
        if ($invoice_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'invoice_type' when calling bcInvoiceUnpaidGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcInvoiceUnpaidGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'invoice_type' => $invoice_type,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/invoice/unpaid/get/',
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
    public function bcMemberDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcMemberDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/member/delete/',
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
    public function bcMemberGet(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcMemberGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcMemberGet");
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
            '/open_api/v1.3/bc/member/get/',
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
    public function bcMemberInvite(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcMemberInvite");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/member/invite/',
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
    public function bcMemberUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcMemberUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/member/update/',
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
    public function bcPartnerAdd(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcPartnerAdd");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/partner/add/',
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
    public function bcPartnerAssetDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcPartnerAssetDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/partner/asset/delete/',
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
    public function bcPartnerAssetGet(mixed $bc_id = null, mixed $partner_id = null, mixed $asset_type = null, mixed $share_type = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcPartnerAssetGet");
        }
        if ($partner_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'partner_id' when calling bcPartnerAssetGet");
        }
        if ($asset_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'asset_type' when calling bcPartnerAssetGet");
        }
        if ($share_type === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'share_type' when calling bcPartnerAssetGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcPartnerAssetGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'partner_id' => $partner_id,
            'asset_type' => $asset_type,
            'share_type' => $share_type,
            'filtering' => $opts['filtering'] ?? null,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/partner/asset/get/',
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
    public function bcPartnerDelete(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcPartnerDelete");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/partner/delete/',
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
    public function bcPartnerGet(mixed $bc_id = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcPartnerGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcPartnerGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
            'filtering' => $opts['filtering'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/partner/get/',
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
    public function bcPixelLinkGet(mixed $bc_id = null, mixed $pixel_code = null, mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($bc_id === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'bc_id' when calling bcPixelLinkGet");
        }
        if ($pixel_code === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'pixel_code' when calling bcPixelLinkGet");
        }
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcPixelLinkGet");
        }
        $postBody = null;
        $queryParams = [
            'bc_id' => $bc_id,
            'pixel_code' => $pixel_code,
            'page' => $opts['page'] ?? null,
            'page_size' => $opts['page_size'] ?? null,
        ];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/pixel/link/get/',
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
    public function bcPixelLinkUpdate(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcPixelLinkUpdate");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/pixel/link/update/',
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
    public function bcPixelTransfer(mixed $Access_Token = null, array $opts = []): mixed
    {
        if ($Access_Token === null) {
            throw new \InvalidArgumentException("Missing the required parameter 'Access_Token' when calling bcPixelTransfer");
        }
        $postBody = $opts['body'] ?? null;
        $queryParams = [];
        $headerParams = [
            'Access-Token' => $Access_Token,
        ];
        $formParams = [];

        return $this->apiClient->callApi(
            '/open_api/v1.3/bc/pixel/transfer/',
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
