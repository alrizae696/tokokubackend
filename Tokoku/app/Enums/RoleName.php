<?php

namespace App\Enums;

enum RoleName: string
{
    case Admin  = 'admin';
    case Seller = 'seller';
    case Buyer  = 'buyer';
}
