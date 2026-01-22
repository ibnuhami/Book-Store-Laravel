<?php
namespace App\Enums;

enum OrderEnum: int {
    case PENDING = 0;
    case CONFIRMED = 1;
    case DELIVERED = 2;
    case RETURNED = 3;
    case CANCELLED = 4;
}
