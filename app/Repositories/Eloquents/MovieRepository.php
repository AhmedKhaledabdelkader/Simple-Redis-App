<?php

namespace App\Repositories\Eloquents;

use App\Models\Movie;
use App\Repositories\Contracts\MovieRepositoryInterface;

class MovieRepository implements MovieRepositoryInterface
{

    public function create(array $data)
    {
        return Movie::create($data);
        
    }

    public function getAll()
    {
        return Movie::all();
    }
   
}
