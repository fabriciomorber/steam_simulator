<?php

namespace App\Repositories;

use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherRepository
{
    public function findById(int $id): ?Publisher
    {
        // implementação depois
    }

    public function store(Request $data): Publisher
    {
        return Publisher::create([
            'name' => $data['name']
        ]);
    }

    public function update(Publisher $publisher, array $data): Publisher
    {
        // implementação depois
    }

    public function delete(Publisher $publisher): void
    {
        // implementação depois
    }
}
