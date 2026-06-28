<?php

namespace App\Models;

/**
 * Preparing data for displaying information receiving from GNews
 */
class GNewsPrepareData implements IValidateServiceData
{
    public function isValid(mixed $convertData) : bool 
    {
        return isset($convertData) && \count($convertData->articles);
    }

    public function prepare(mixed $convertData): array
    {
        $totalResults = \min(\count($convertData->articles), 100);

        $articles = [];
        foreach ($convertData->articles as $article) {
            $dateTime = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $article->publishedAt);
            $dateTime = $dateTime === false ? $article->publishedAt : $dateTime->format('Y/m/d');
        
            $articles[] = [
                'title' => $article->title ?? '',
                'description' => $article->description ?? '',
                'url' => $article->url ?? '',
                'publishedAt' => $dateTime ?? 'Unknown',
                'author' => $article->source->name ?? 'Unknown'
            ];
        }

        return [
            'totalResults' => $totalResults,
            'data' => $articles
        ];
    }
}
