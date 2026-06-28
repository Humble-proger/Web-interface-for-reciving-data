<?php

namespace App\Models;

/**
 * This interface need to implement strategy pattern for preparation of data.
 * For everyone service needs implement this interface
 */
interface IValidateServiceData 
{
    /**
     * Preparation of data received from the service
     * @param mixed $convertData Data that needs to be prepare
     * @return array Prepared data
     */
    public function prepare(mixed $convertData) : array;

    /**
     * Check the data
     * @param mixed $convertData Data that need check
     */
    public function isValid(mixed $convertData) : bool;
}