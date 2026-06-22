<?php

namespace App\Services\V1\Fsdh;

use Illuminate\Support\Str;
use App\Helpers\ExternalApiUrl;
use App\Helpers\ResponseCodeHelper;
use App\Contracts\V1\Fsdh\FsdhServiceInterface;
use App\Contracts\V1\HttpClient\HttpClientServiceInterface;

class FsdhService implements FsdhServiceInterface
{
    protected HttpClientServiceInterface $httpClient;

    public function __construct(HttpClientServiceInterface $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    /**
     * Make a payment with dynamic virtual account.
     * @param array $data
     * @return array
     */
    public function makePayment(array $data): array
    {
        try {
        $uniqueReference = strtoupper(uniqid('FSDH').Str::random(5));

        $payload = [
            'accountName' => 'John Doe',
            'bvn' => null,
            'collectionAccountNumber' => env('FSDH_COLLECTION_ACCOUNT_NUMBER', '1234567890'),
            'uniqueReference' => $uniqueReference,
            'currencyCode' => 'NGN',
            'validFor' => [
                'years' => 0,
                'months' => 0,
                'days' => 0,
                'hours' => 0,
                'minutes' => 35,
            ],
            'isOneTimePaymentAccount' => true,
            'expectedAmount' => number_format($data['amount'], 2, '.', ''),
        ];

        $url = ExternalApiUrl::FSDH_DYNAMIC_VA_ENDPOINT;
        $response = $this->httpClient->post($url, $payload, [], true);

        if ($response['status'] !== true) {
            throw new \Exception($response['message'] ?? 'Could not create dynamic virtual account');
        }

        return [
            'status' => true,
            'message' => 'Payment Account Created Successfully',
            'data' => $response['responseData']?? []
        ];
        } catch (\Exception $e) {
            $errMsg = $e->getMessage() ?: 'An error occurred while processing the payment';
            throw new \Exception($errMsg, ResponseCodeHelper::getValidStatusCode($e));
        }
    }
}