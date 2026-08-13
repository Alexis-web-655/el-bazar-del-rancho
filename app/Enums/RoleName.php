<?php

namespace App\Enums;

enum RoleName: string
{
    case Buyer = 'buyer';
    case Seller = 'seller';
    case Admin = 'admin';
}
