<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Http\Request;

class UserRepository
{
    public function findById(int $id): ?User
    {
        // implementação depois
    }

    public function store(Request $data): User
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'gender' => $data['gender'],
            'date_birthday' => $data['date_birthday'],
            'document' => $data['document'],
        ]);
    }

    public function update(User $user, array $data): User
    {
        // implementação depois
    }

    public function delete(User $user): void
    {
        // implementação depois
    }
}
