<?php

namespace App\Helpers;

class TextStringHelper
{
    // General Messages
    public const GENERAL_SUCCESS_MESSAGE = 'Success';
    public const GENERAL_ERROR_MESSAGE = 'An error occurred. Please try again later.';

    // Http Client Messages
    public const HTTP_CLIENT_SUCCESS_MESSAGE = 'Request successfully processed.';
    public const HTTP_CLIENT_FAILURE_MESSAGE = 'Request failed. Please try again later.';
    public const HTTP_CLIENT_UNAUTHORIZED_MESSAGE = 'Unauthorized access. Please check your credentials.';
    public const HTTP_CLIENT_FORBIDDEN_MESSAGE = 'Forbidden. You do not have permission to access this resource.';
    public const HTTP_CLIENT_NOT_FOUND_MESSAGE = 'Resource not found. Please check the URL and try again.';
    public const HTTP_CLIENT_SERVER_ERROR_MESSAGE = 'Server error. Please try again later.';
}