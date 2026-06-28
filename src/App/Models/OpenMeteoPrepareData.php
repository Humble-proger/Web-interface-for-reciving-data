<?php

namespace App\Models;

/**
 * Preparing data for displaying information receiving from Open-Meteo
 */
class OpenMeteoPrepareData implements IValidateServiceData 
{
    public function prepare(mixed $convertData) : array 
    {
        $totalResults = \count($convertData);

        $meteos = [];
        for ($i = 0; $i < $totalResults; $i++) {
            $dateTime = \DateTime::createFromFormat('Y-m-d\TH:i', $convertData[$i]->current_weather->time);
            $dateTime = $dateTime === false ? $convertData[$i]->current_weather->time : $dateTime->format('Y/m/d H:i');

            $meteos[] = [
                'city' => SERVICES['openMeteo']['points'][$i]['city'],
                'country' => SERVICES['openMeteo']['points'][$i]['country'],
                'temperature' => "{$convertData[$i]->current_weather->temperature} {$convertData[$i]->current_weather_units->temperature}" ?? '',
                'windspeed' => "{$convertData[$i]->current_weather->windspeed} {$convertData[$i]->current_weather_units->windspeed}" ?? '',
                'winddirection' => "{$convertData[$i]->current_weather->winddirection} {$convertData[$i]->current_weather_units->winddirection}" ?? '',
                'time' => $dateTime
            ];
        }

        return [
            'totalResults' => $totalResults,
            'data' => $meteos
        ];
    }

    public function isValid(mixed $convertData) : bool 
    {
        return isset($convertData) && \count($convertData) !== 0;
    }
}