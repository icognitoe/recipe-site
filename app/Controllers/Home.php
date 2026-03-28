<?php

namespace App\Controllers;

use App\Models\RecipeModel;
use App\Models\CategoryModel;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title'      => 'RecipeHub — Home',
            'recipes'    => (new RecipeModel())->getAllWithDetails(),
            'categories' => (new CategoryModel())->findAll(),
        ];

        return view('home/index', $data);
    }
}