<?php

namespace App\Contracts\V1\HttpClient;

interface HttpClientServiceInterface
{
    /**
     * Send a GET Request to the specified URL with optional query parameters and headers.
     * @param string $url The URL to send the GET request to.
     * @param array|null $queryParams Optional query parameters to include in the request.
     * @param array|null $headers Optional headers to include in the request.
     * @return array The response from the GET request.
     * @throws \Exception If the request fails or an error occurs.
     */
    public function get(string $url, ?array $queryParams = [], ?array $headers = [], bool $withToken = false): array;

    /**
     * Send a POST Request to the specified URL with optional data and headers.
     * @param string $url The URL to send the POST request to.
     * @param array|null $data Optional data to include in the request body.
     * @param array|null $headers Optional headers to include in the request.
     * @return array The response from the POST request.
     * @throws \Exception If the request fails or an error occurs.
     */
    public function post(string $url, ?array $data = [], ?array $headers = [], bool $withToken = false): array;

    /**
     * Send a Patch Request to the specified URL with optional data and headers.
     * @param string $url The URL to send the Patch request to.
     * @param array|null $data Optional data to include in the request body.
     * @param array|null $headers Optional headers to include in the request.
     * @return array The response from the Patch request.
     * @throws \Exception If the request fails or an error occurs.
     */
    public function patch(string $url, ?array $data = [], ?array $headers = [], bool $withToken = false): array;

    /**
     * Send a Delete Request to the specified URL with optional data and headers.
     * @param string $url The URL to send the Delete request to.
     * @param array|null $data Optional data to include in the request body.
     * @param array|null $headers Optional headers to include in the request.
     * @return array The response from the Delete request.
     * @throws \Exception If the request fails or an error occurs.
     */
    public function delete(string $url, ?array $data = [], ?array $headers = [], bool $withToken = false): array;
}
