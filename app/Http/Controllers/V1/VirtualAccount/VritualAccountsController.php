<?php

namespace App\Http\Controllers\V1\VirtualAccount;

use App\Http\Requests\V1\Virtual\MakePaymentRequest;
use App\Contracts\V1\Fsdh\FsdhServiceInterface;
use App\Http\Controllers\Controller;
use App\Handlers\GlobalErrorHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Traits\Response;

class VritualAccountsController extends Controller
{
    protected FsdhServiceInterface $fsdhService;

    public function __construct(FsdhServiceInterface $fsdhService)
    {
        $this->fsdhService = $fsdhService;
    }

    /**
     * Make a payment with dynamic virtual account.
     * @param MakePaymentRequest $request
     * @return JsonResponse
     */
    public function makePayment(MakePaymentRequest $request)
    {
        return GlobalErrorHandler::handle(function () use ($request) {
            $userData = $request->validated();

            $payment = $this->fsdhService->makePayment($userData);

            return Response::success(201, $payment['message'], $payment['data']);
        }, 'Payment Error');
    }
}
