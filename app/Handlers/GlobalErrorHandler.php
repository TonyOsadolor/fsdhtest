<?php

namespace App\Handlers;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use Throwable;
use Closure;

class GlobalErrorHandler
{
    /**
     * Execute a function within a try-catch block.
     *
     * @param Closure $callback The logic to execute
     * @param string $errorLogMessage Custom message for logs
     * @return mixed
     */
    public static function handle(Closure $callback, string $errorLogMessage = 'System Error')
    {
        try {
            return $callback();
        } catch (Throwable $e) {

            $errorCode = $e->getCode() ?: 500;
            $errorMsg = self::errorMssage($e);

            Log::error($errorLogMessage, [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'status' => false,
                'message' => $errorMsg,
                'details' => config('app.debug') ? $e->getMessage() : null
            ], $errorCode);
        }
    }

    /**
     * Extract a user-friendly error message from an exception.
     * @param Throwable $e
     * @return string
     */
    protected static function errorMssage(Throwable $e): string
    {
        $message = $e->getMessage();
        $code = $e->getCode();

        if ($code === 500) {
            return "An unexpected error occurred, please try again later or contact Support.";
        }

        if (empty($message)) {
            return "An unexpected error occurred, please try again later.";
        }

        return $message;
    }
}
