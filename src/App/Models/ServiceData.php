<?php

namespace App\Models;

class ServiceData implements IValidateData
{

    public function __construct(private IValidateData $strategy) {}

    public function setStrategy(IValidateData $newStrategy) : void
    {
        $this->strategy = $newStrategy;
    }

    public function prepare(mixed $convertData) : array 
    {
        return $this->strategy->prepare($convertData);
    }

    public function isValid(mixed $convertData) : bool 
    {
        return $this->strategy->isValid($convertData);
    }

}