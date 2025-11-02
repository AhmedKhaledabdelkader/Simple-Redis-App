<?php

namespace App\Services;

use App\Repositories\Eloquents\MovieRepository;
use Illuminate\Support\Facades\Redis;

class MovieService
{

    public $movieRepo;

    
    public function __construct(MovieRepository $movieRepo)
    {
        $this->movieRepo = $movieRepo;
    }


    public function createMovie(array $data){


        $imagePath=$data["movieImage"]->store("movies","private");

        $data['movieImage']=$imagePath;

        return $this->movieRepo->create($data);



    }


    public function getAllMovies(){

    
        
    $cacheKey = 'all_movies';

    if (Redis::exists($cacheKey)) {
        return json_decode(Redis::get($cacheKey), true);
    }

    $movies = $this->movieRepo->getAll();

    Redis::setex($cacheKey, 300, json_encode($movies)); 

    return $movies;

    }





    
}
