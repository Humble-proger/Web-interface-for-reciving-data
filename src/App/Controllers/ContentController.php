<?php

namespace App\Controllers;

use App\Models\CurlRequest;
use App\Models\Env;

class ContentController 
{
    public function getContent() 
    {
        $typeService = $_GET['service'] ?? '';
        $pageNumber = $_GET['page'] ?? null;

        if (!isset($pageNumber)) {
            $result = json_decode(CurlRequest::sendGetRequest(SERVICES[$typeService]['url'], SERVICES[$typeService]['params']));

            if ($result->status !== 'ok') {
                http_response_code(500);
                echo json_encode(['status' => false, 'message' => 'Invalid request to service']);
            }

            $countResultsPerPage = \max(Env::get('COUNT_CARDS', 10), 1);

            $totalPages = ceil((int) $result->totalResults / $countResultsPerPage);

            $articles = \array_slice($result->articles, 0, (int) $result->totalResults % $countResultsPerPage);

            foreach ($articles as &$article) {
                $article->author ??= 'Unknown';
            }

            $_SESSION['apiResponce'] = $result;

            http_response_code(200);
            echo json_encode([
                'status' => true,
                'totalPages' => $totalPages,
                'articles' => $articles
            ]);
        }
    }
}