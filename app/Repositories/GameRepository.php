<?php

namespace App\Repositories;

use App\Models\Game;
use Illuminate\Http\Request;

class GameRepository
{
    public function findById(int $id): ?Game
    {
        // implementação depois
    }

    public function store(Request $data): Game
    {
        return Game::create([
            'title' => $data['title'],
            'image' => $data['image'],
            'release_date' => $data['release_date'],
            'developer_id' => $data['developer_id'],
            'publisher_id' => $data['publisher_id'],
            'price' => $data['price'],
            'genre' => $data['genre'],
            'description' => $data['description'],
        ]);
    }

    public function update(Game $game, array $data): Game
    {
        // implementação depois
    }

    public function delete(Game $game): void
    {
        // implementação depois
    }
}
