<?php

namespace App\Enums;

enum OrderShopStatus: string
{
    case Pending   = 'pending';
    case Processed = 'processed';
    case Shipped   = 'shipped';
    case Delivered = 'delivered';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
