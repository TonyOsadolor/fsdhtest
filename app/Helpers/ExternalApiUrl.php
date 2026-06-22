<?php

namespace App\Helpers;

class ExternalApiUrl
{
    // FSDH API Base URL
    public const FSDH_BASE_URL = 'https://dev-fsdh360.fsdhmb.com/api';
    public const FSDH_AUTH_URL = 'https://dev-auth.fsdhmb.com/connect/token';

    // FSDH API Endpoints
    public const FSDH_DYNAMIC_VA_ENDPOINT = '/v1/virtualaccounts/dynamic';
}