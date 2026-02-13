<?php

namespace App\Services;

use App\Models\Publisher;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Repositories\PublisherRepository;

class PublisherService
{
    private PublisherRepository $publisherRepository;

    public function __construct(PublisherRepository $publisherRepository)
    {
        $this->publisherRepository = $publisherRepository;
    }

    public function store(Request $request)
    {
        return $this->publisherRepository->store($request);
    }
}