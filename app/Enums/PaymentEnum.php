<?php
namespace App\Enums;

enum PaymentEnum: int {
    case PENDING = 0;
    case PAID = 1;
    case CANCELLED = 2;
    case REFUNDED = 3;
    case FAILED = 4;
}
