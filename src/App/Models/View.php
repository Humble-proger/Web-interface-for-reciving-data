<?php

namespace App\Models;

/**
 * Display content by templates and layout
 */
class View 
{
    private string $templatePath;
    private ?string $layoutPath;

    public function __construct(string $templateName, string $layoutName, protected array $data = []) 
    {
        $template = __DIR__ . '/../Views/' . $templateName . '.php';
        if (!\file_exists($template)) {
            throw new \Exception("Template file not found");
        }
        $this->templatePath = $template;

        $layout = __DIR__ . '/../Views/' . $layoutName . '.php';
        
        $this->layoutPath = \file_exists($layout) ? $layout : null;
        
    }

    /**
     * Render content
     */
    public function render() 
    {
        extract($this->data);

        ob_start();
        
        include $this->templatePath;
        
        $content = ob_get_clean();

        if (isset($this->layoutPath)) {
            include $this->layoutPath;
        }
        else {
            echo $content;
        }
    }
}