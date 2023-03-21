<?php

namespace App\Rules;

use App\Models\User;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class LoginRule implements Rule
{
    private $pass, $remember;
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct($pass, $remember)
    {
        $this->pass = $pass;
        $this->remember = $remember;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {

        if (Auth::attempt(['email' => $value, 'password' => $this->pass, 'status' => 1, 'deleted_at' => null], $this->remember)) {
            return true;
        }

        return false;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Otentikasi Gagal.';
    }
}
