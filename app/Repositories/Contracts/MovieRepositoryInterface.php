<?php

namespace App\Repositories\Contracts;

interface MovieRepositoryInterface
{
    
    public function create(array $data);

    public function getAll();



}
