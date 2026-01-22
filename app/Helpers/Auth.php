<?php
namespace App\Helpers;

use App\Enums\UserEnum;

class Auth {
    public function checkAdmin() {
        return auth()->user()->role == UserEnum::ADMIN->value;
    }

    public function checkUser() {
        return auth()->user()->role == UserEnum::USER->value;
    }
}
