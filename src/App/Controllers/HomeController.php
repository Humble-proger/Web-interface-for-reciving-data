<?php

namespace App\Controllers;

use App\Models\View;

class HomeController
{
    public function index() 
    {
        $view = new View('home/index', 'layout/main', ['data' => array_combine(array_keys(SERVICES), array_column(SERVICES, 'name'))]);
        $view->render();
    }
}