<?php

namespace App\Models;

interface FormInterface 
{
    public function validate(array $data): bool;
    public function handle() : void;
}