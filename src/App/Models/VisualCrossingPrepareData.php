<?php

namespace App\Models;

/**
 * Preparing data for displaying information receiving from VisualCrossing
 */
final class VisualCrossingPrepareData implements IValidateServiceData 
{
    public function prepare(mixed $convertData) : array 
    {
        $totalResults = \count($convertData->days);

        $meteos = [];
        foreach ($convertData->days as $day) {
            $dateTime = \DateTime::createFromFormat('Y-m-d', $day->datetime);
            $dateTime = $dateTime === false ? $day->datetime : $dateTime->format('Y/m/d');

            $meteos[] = [
                'city' => $convertData->address ?? 'Unknown',
                'datetime' => $dateTime ?? '', 
                'conditions' => $day->conditions ?? 'Unknown',
                'tempmax' => $day->tempmax ?? 'Unknown',
                'tempmin' => $day->tempmin ?? 'Unknown',
                'temp' => $day->temp ?? 'Unknown',
                'windspeed' => $day->windspeed ?? 'Unknown',
                'winddir' => $day->winddir ?? 'Unknown',
                'humidity' => $day->humidity ?? 'Unknown',
                'uvindex' => $day->uvindex ?? 'Unknown',
                'sunrise' => $day->sunrise ?? 'Unknown',
                'sunset' => $day->sunset ?? 'Unknown',
                'pressure' => $day->pressure ?? 'Unknown',
                'description' => $day->description ?? '',
            ];
        }

        return [
            'totalResults' => $totalResults,
            'data' => $meteos
        ];
    }

    public function isValid(mixed $convertData) : bool 
    {
        return isset($convertData) && \count($convertData->days) !== 0;
    }
}