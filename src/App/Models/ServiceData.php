<?php

namespace App\Models;

/**
 * Preparing data for displaying information receiving from APIs
 */
class ServiceData implements IValidateServiceData
{
    public function __construct(private IValidateServiceData $strategy) {}

    /**
     * Set method for preparing data
     * @param IValidateServiceData $newStrategy Class for prepare data
     */
    public function setStrategy(IValidateServiceData $newStrategy) : void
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