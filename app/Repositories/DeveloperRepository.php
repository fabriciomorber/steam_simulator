<?php

namespace App\Repositories;

use App\Models\Developer;
use Illuminate\Http\Request;

class DeveloperRepository
{
    public function findById(int $id): ?Developer
    {
        // implementação depois
    }

    public function store(Request $data): Developer
    {
        return Developer::create([
            'name' => $data['name'],
        ]);
    }

    public function update(Developer $developer, array $data): Developer
    {
        // implementação depois
    }

    public function delete(Developer $developer): void
    {
        // implementação depois
    }
}
