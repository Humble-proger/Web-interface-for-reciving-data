<?php

namespace App\Controllers;

use App\Models\View;

/**
 * Controller for 'Not Found' page
 */
final class NotFoundController 
{
    /**
     * Render page
     */
    public function index() 
    {
        http_response_code(404);
        $view = new View('home/notfound', 'layout/main');
        $view->render();
    }
}