<?php

namespace App\Services\V1\HttpClient;

use App\Contracts\V1\HttpClient\HttpClientServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Helpers\ResponseCodeHelper;
use Illuminate\Support\Facades\DB;
use App\Helpers\TextStringHelper;
use App\Helpers\ExternalApiUrl;

class HttpClientService implements HttpClientServiceInterface
{
    /**
     * Basic Url for the mother system API.
     * @var string
     */
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = ExternalApiUrl::FSDH_BASE_URL;
    }

    /**
     * Send a GET Request to the specified URL with optional query parameters and headers.
     * @param string $url The URL to send the GET request to.
     * @param ?array $queryParams Optional query parameters to include in the request.
     * @param ?array $headers Optional headers to include in the request.
     * @return array The response from the GET request.
     * @throws \Exception If the request fails or an error occurs.
     */
    public function get(string $url, ?array $queryParams = [], ?array $headers = [], bool $withToken = false): array
    {
        try {
            $token = $withToken ? $this->getAuthToken() : null;
            if ($token) {$headers['Authorization'] = 'Bearer ' . $token;}

            $fullUrl = $this->baseUrl . $url;
            $response = Http::withHeaders($headers)->get($fullUrl, $queryParams);

            if ($response->successful() && ($response->status() === 200 || $response->status() === 201)) {

                return [
                    'status' => true,
                    'message' => $response->json()['message'] ?? TextStringHelper::HTTP_CLIENT_SUCCESS_MESSAGE,
                    'responseData' => $response->json(),
                ];
            } else {
                $errMsg = $response->json()['message'] ?? TextStringHelper::HTTP_CLIENT_FAILURE_MESSAGE;
                return [
                    'status' => false,
                    'statusCode' => $response->status(),
                    'errorCode' => $response->json()['errorCode'] ?? null,
                    'message' => $errMsg,
                ];
            }
        } catch (\Exception $e) {
            $errMsg = $e->getMessage() ?: TextStringHelper::HTTP_CLIENT_FAILURE_MESSAGE;
            throw new \Exception($errMsg, ResponseCodeHelper::getValidStatusCode($e));
        }
    }

    /**
     * Send a POST Request to the specified URL with optional data and headers.
     * @param string $url The URL to send the POST request to.
     * @param array $data Optional data to include in the request body.
     * @param array $headers Optional headers to include in the request.
     * @return array The response from the POST request.
     * @throws \Exception If the request fails or an error occurs.
     */
    public function post(string $url, ?array $data = [], ?array $headers = [], bool $withToken = false): array
    {
        try {
            $token = $withToken ? $this->getAuthToken() : null;
            if ($token) {$headers['Authorization'] = 'Bearer ' . $token;}

            $fullUrl = $this->baseUrl . $url;
            $response = Http::withHeaders($headers)->post($fullUrl, $data);

            if ($response->successful() && ($response->status() === 200 || $response->status() === 201)) {

                return [
                    'status' => true,
                    'message' => $response->json()['message'] ?? TextStringHelper::HTTP_CLIENT_SUCCESS_MESSAGE,
                    'responseData' => $response->json(),
                ];
            } else {
                $errMsg = $response->json()['message'] ?? TextStringHelper::HTTP_CLIENT_FAILURE_MESSAGE;
                return [
                    'status' => false,
                    'statusCode' => $response->status(),
                    'errorCode' => $response->json()['errorCode'] ?? null,
                    'message' => $errMsg,
                ];
            }
        } catch (\Exception $e) {
            $errMsg = $e->getMessage() ?: TextStringHelper::HTTP_CLIENT_FAILURE_MESSAGE;
            throw new \Exception($errMsg, ResponseCodeHelper::getValidStatusCode($e));
        }
    }

    /**
     * Send a Patch Request to the specified URL with optional data and headers.
     * @param string $url The URL to send the Patch request to.
     * @param array $data Optional data to include in the request body.
     * @param array $headers Optional headers to include in the request.
     * @return array The response from the Patch request.
     * @throws \Exception If the request fails or an error occurs.
     */
    public function patch(string $url, ?array $data = [], ?array $headers = [], bool $withToken = false): array
    {
        try {
            $token = $withToken ? $this->getAuthToken() : null;
            if ($token) {$headers['Authorization'] = 'Bearer ' . $token;}

            $fullUrl = $this->baseUrl . $url;
            $response = Http::withHeaders($headers)->patch($fullUrl, $data);

            if ($response->successful() && ($response->status() === 200 || $response->status() === 201)) {

                return [
                    'status' => true,
                    'message' => $response->json()['message'] ?? TextStringHelper::HTTP_CLIENT_SUCCESS_MESSAGE,
                    'responseData' => $response->json(),
                ];
            } else {
                $errMsg = $response->json()['message'] ?? TextStringHelper::HTTP_CLIENT_FAILURE_MESSAGE;
                return [
                    'status' => false,
                    'statusCode' => $response->status(),
                    'errorCode' => $response->json()['errorCode'] ?? null,
                    'message' => $errMsg,
                ];
            }
        } catch (\Exception $e) {
            $errMsg = $e->getMessage() ?: TextStringHelper::HTTP_CLIENT_FAILURE_MESSAGE;
            throw new \Exception($errMsg, ResponseCodeHelper::getValidStatusCode($e));
        }
    }

    /**
     * Send a Delete Request to the specified URL with optional data and headers.
     * @param string $url The URL to send the Delete request to.
     * @param array $data Optional data to include in the request body.
     * @param array $headers Optional headers to include in the request.
     * @return array The response from the Delete request.
     * @throws \Exception If the request fails or an error occurs.
     */
    public function delete(string $url, ?array $data = [], ?array $headers = [], bool $withToken = false): array
    {
        try {
            $token = $withToken ? $this->getAuthToken() : null;
            if ($token) {$headers['Authorization'] = 'Bearer ' . $token;}

            $fullUrl = $this->baseUrl . $url;
            $response = Http::withHeaders($headers)->delete($fullUrl, $data);

            if ($response->successful() && ($response->status() === 200 || $response->status() === 201)) {

                return [
                    'status' => true,
                    'message' => $response->json()['message'] ?? TextStringHelper::HTTP_CLIENT_SUCCESS_MESSAGE,
                    'responseData' => $response->json(),
                ];
            } else {
                $errMsg = $response->json()['message'] ?? TextStringHelper::HTTP_CLIENT_FAILURE_MESSAGE;
                return [
                    'status' => false,
                    'statusCode' => $response->status(),
                    'errorCode' => $response->json()['errorCode'] ?? null,
                    'message' => $errMsg,
                ];
            }
        } catch (\Exception $e) {
            $errMsg = $e->getMessage() ?: TextStringHelper::HTTP_CLIENT_FAILURE_MESSAGE;
            throw new \Exception($errMsg, ResponseCodeHelper::getValidStatusCode($e));
        }
    }

    /********************** Protected Helper Functions Starts **********************/
    /**
     * Get Authorization Token from the mother system
     * @return string The authentication token.
     * @throws \Exception If the token is not found or an error occurs.
     */
    protected function getAuthToken(): string
    {
        $token = DB::table('fsdh_tokens')->where('expires_at', '>', now())->first();

        if (!$token || ($token->expires_at && now()->greaterThan($token->expires_at))) {
            $response = Http::withHeaders([
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])->asForm()->post(ExternalApiUrl::FSDH_AUTH_URL, [
                'client_id' => env('FSDH_CLIENT_ID', 'client_id'),
                'client_secret' => env('FSDH_CLIENT_SECRET', 'RANDOM_SECRET'),
                'grant_type' => env('FSDH_GRANT_TYPE', 'new_grant_type'),
            ]);

            if ($response->failed()) {
                Log::error('Failed to retrieve auth token', [
                    'url' => ExternalApiUrl::FSDH_AUTH_URL,
                    'response' => $response->json(),
                ]);

                $errMsg = $response->json()['message'] ?? TextStringHelper::HTTP_CLIENT_FAILURE_MESSAGE;
                throw new \Exception($errMsg, 500);
            }

            $token = \App\Models\FsdhToken::create([
                'access_token' => $response['access_token'],
                'token_type' => $response['token_type'],
                'expires_in' => $response['expires_in'],
                'expires_at' => now()->addSeconds($response['expires_in']),
                'scope' => $response['scope'] ?? null,
            ]);

            return $token->access_token;
        }

        return $token->access_token;
    }
    /********************** Protected Helper Functions Ends **********************/
}
