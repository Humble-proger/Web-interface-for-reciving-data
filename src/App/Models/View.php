<?php

namespace App\Models;

class View 
{

    public function __construct(protected string $template, protected string $layout, protected array $data = []) 
    {
        // TODO:  Maybe implement a way to validate the template name and data
    }

    public function render() 
    {
        extract($this->data);
        
        $templatePath = __DIR__ . '/../Views/' . $this->template . '.php';
        ob_start();

        if (file_exists($templatePath)) {
            include $templatePath;
        }
        else {
            throw new \Exception("Template file not found");
        }

        $content = ob_get_clean();

        $layoutPath = __DIR__ . '/../Views/' . $this->layout . '.php';
        if (file_exists($layoutPath)) {
            include $layoutPath;
        }
        else {
            // NOTE: If layout not found, just output the content
            echo $content;
        }
    }
}