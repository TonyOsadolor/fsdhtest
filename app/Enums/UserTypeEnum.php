<?php

namespace App\Enums;

enum UserTypeEnum: string
{
    const ADMIN = 'admin';
    const AGENT = 'agent';
    const CUSTOMER = 'customer';
}
