<?php

namespace App\Validation;

use App\Libraries\CIAuth;
use App\Libraries\Hash;
use App\Models\User;

class IsCurrentPasswordCorrect
{
    public function check_current_password(string $password): bool
    {
        $password = trim($password);
        $user_id = CIAuth::id();
        $user = new User();
        $user_info = $user->asObject()->where('id', $user_id)->first();

        // Check if user exists and password is correct
        if ($user_info && Hash::check($password, $user_info->password)) {
            return true;
        }

        return false;
    }
}
