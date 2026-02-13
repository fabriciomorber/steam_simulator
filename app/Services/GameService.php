<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Repositories\GameRepository;

class GameService
{
    private GameRepository $gameRepository;

    public function __construct(GameRepository $gameRepository)
    {
        $this->gameRepository = $gameRepository;
    }

    public function store(Request $request)
    {
        return $this->gameRepository->store($request);
    }
}