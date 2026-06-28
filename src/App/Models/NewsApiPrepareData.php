<?php

namespace App\Models;

/**
 * Preparing data for displaying information receiving from NewsAPI
 */
class NewsApiPrepareData implements IValidateServiceData
{
    public function isValid(mixed $convertData) : bool 
    {
        if (!isset($convertData)) {
            return false;
        }
    
        if ($convertData->status !== 'ok') {
            return false;
        }

        if ((int) $convertData->totalResults === 0) {
            return false;
        }

        return true;
    }

    public function prepare(mixed $convertData): array
    {
        $totalResults = \min((int) $convertData->totalResults, 100);

        $articles = [];
        foreach ($convertData->articles as $article) {
            $dateTime = \DateTime::createFromFormat('Y-m-d\TH:i:s\Z', $article->publishedAt);
            $dateTime = $dateTime === false ? $article->publishedAt : $dateTime->format('Y/m/d');
        
            $articles[] = [
                'title' => $article->title ?? '',
                'description' => $article->description ?? '',
                'url' => $article->url ?? '',
                'publishedAt' => $dateTime ?? 'Unknown',
                'author' => $article->author ?? 'Unknown'
            ];
        }

        return [
            'totalResults' => $totalResults,
            'data' => $articles
        ];
    }
}
