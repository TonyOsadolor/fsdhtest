<?php

namespace App\Contracts\V1\Fsdh;

interface FsdhServiceInterface
{
    /**
     * Make a payment with dynamic virtual account.
     * @param array $data
     * @return array
     */
    public function makePayment(array $data): array;
}
