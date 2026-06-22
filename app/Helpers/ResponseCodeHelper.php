<?php

namespace App\Helpers;

use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ResponseCodeHelper
{
    /**
     * Get a valid HTTP status code from a Throwable.
     */
    public static function getValidStatusCode(Throwable $e): int
    {
        // 1. Get the raw code
        $code = $e->getCode();

        // 2. Check if it's a dedicated HttpException (like 404, 403, 422)
        // These usually have a getStatusCode() method.
        if (method_exists($e, 'getStatusCode')) {
            $code = $e->getStatusCode();
        }

        // 3. Validation: Is it a valid integer AND within the standard HTTP range?
        // We check Symfony's internal list of status texts to be 100% sure.
        if (is_int($code) && isset(Response::$statusTexts[$code])) {
            return $code;
        }

        // 4. Fallback: If it's a string (SQLSTATE 23000), 0, or a weird number, return 500
        return Response::HTTP_INTERNAL_SERVER_ERROR;
    }
}
