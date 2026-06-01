<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'role' => ['required', 'string', 'in:STUDENT,OWNER,ADMIN'],
            'password' => $this->passwordRules(),
        ])->validate();

        return User::create([
            'id' => Str::uuid()->toString(),
            'email' => $input['email'],
            'full_name' => $input['name'],
            'password_hash' => bcrypt($input['password']),
            'role' => strtoupper($input['role']),
            'is_active' => true,
        ]);
    }
}
