<?php

namespace App\Services;

use App\Models\Developer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Repositories\DeveloperRepository;

class DeveloperService
{
    private DeveloperRepository $developerRepository;

    public function __construct(DeveloperRepository $developerRepository)
    {
        $this->developerRepository = $developerRepository;
    }

    public function store(Request $request)
    {
        return $this->developerRepository->store($request);
    }
}