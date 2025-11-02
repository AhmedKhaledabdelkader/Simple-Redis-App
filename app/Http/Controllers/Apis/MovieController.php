<?php

namespace App\Http\Controllers\Apis;

use App\Http\Controllers\Controller;
use App\Services\MovieService;
use Illuminate\Http\Request;



class MovieController extends Controller
{

    public $movieService;


    public function __construct(MovieService $movieService) {
     
        $this->movieService = $movieService;

    }


    public function store(Request $request){



        $movie=$this->movieService->createMovie($request->all());


        return response()->json([

            'message'=>'Movie created successfully',
            'movie'=>$movie        
        ],201);


    }


    public function index(){



        $movies=$this->movieService->getAllMovies();


        return response()->json([

            'message'=>'Movies retrieved successfully',
            'result'=>$movies        
        ],200);


    }


    
}
