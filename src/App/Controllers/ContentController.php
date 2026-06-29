<?php

namespace App\Controllers;

use App\Cache\CacheContainer;
use App\Core\CurlRequest;
use App\Core\Env;
use App\Models\ServiceData;
use App\Core\DataValidator;

/**
 * Loading information from APIs
 */
final class ContentController
{
    private static ?ServiceData $validator = null;

    /**
     * Get content from API
     */
    public function getContent() : void
    {
        // NOTE: Check headers
        if (\empty($_SERVER['HTTP_X_REQUESTED_WITH']) || \strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
            \http_response_code(403);
            echo \json_encode([
                'status' => false,
                'message' => 'Access denied',
                'totalPages' => 0,
                'articles' => []
            ]);
            exit;
        }

        $input = \json_decode(\file_get_contents('php://input'), true);

        // NOTE: Check inputs
        try {
            $typeService = DataValidator::validateStringEnum($input['service'] ?? null, 'service', true, \array_keys(SERVICES));
            $pageNumber = DataValidator::validateInt($input['page'] ?? null, 'page', false, 1);
        } catch (\Exception $error) {
            \http_response_code(400);
            echo \json_encode([
                'status' => false,
                'message' => $error,
                'totalPages' => 0,
                'articles' => []
            ]);
            exit;
        }

        $typeService = DataValidator::sanitizeString($typeService, 80);

        // NOTE: Set method preparation data
        $validator = SERVICES[$typeService]['validator'];

        if (self::$validator === null) {
            self::$validator = new ServiceData(new $validator());
        } else {
            self::$validator->setStrategy(new $validator());
        }

        if (!isset($pageNumber)) {
            // NOTE: Try load cache
            $result = CacheContainer::getCache()->get($typeService);
            if ($result === null) {
                $result = json_decode(CurlRequest::sendGetRequest(SERVICES[$typeService]['url'], SERVICES[$typeService]['params']));

                if (!self::$validator->isValid($result)) {
                    \http_response_code(502);
                    echo \json_encode([
                        'status' => false, 
                        'message' => 'Invalid request to service',
                        'totalPages' => 0,
                        'data' => []
                        ]);
                    exit;
                }
                $result = self::$validator->prepare($result);

                // NOTE: Save cache
                CacheContainer::getCache()->set($typeService, $result, SERVICES[$typeService]['ttl'] ?? 60);
            }

            // NOTE: Pagination
            $countResultsPerPage = \min(\max(Env::get('COUNT_CARDS', 10), 1), 100);
            $totalResults =  \min($result['totalResults'], 100);

            $totalPages = \ceil($totalResults / $countResultsPerPage);

            $data = \array_slice($result['data'], 0, \min($totalResults, $countResultsPerPage));

            // NOTE: Save API response
            $_SESSION['service'] = $typeService;
            $_SESSION['apiResponse'] = $result;
            $_SESSION['totalPages'] = $totalPages;
            $_SESSION['countResultsPerPage'] = $countResultsPerPage;

            \http_response_code(200);
            echo \json_encode([
                'status' => true,
                'message' => 'ok',
                'totalPages' => $totalPages,
                'data' => $data
            ]);
            exit;
        }

        // NOTE: If the page was specified
        if (!isset($_SESSION['apiResponse']) || !isset($_SESSION['service']) || $_SESSION['service'] != $typeService) {
            \http_response_code(404);
            echo \json_encode([
                'status' => false,
                'message' => 'Data is not found',
                'totalPages' => 0,
                'data' => []
            ]);
            exit;
        }

        $results = $_SESSION['apiResponse'];
        $totalResults = \min($results['totalResults'], 100);

        if (!isset($_SESSION['countResultsPerPage'])) {
            $countResultsPerPage = \max(Env::get('COUNT_CARDS', 10), 1);
            $totalPages = \ceil($totalResults / $countResultsPerPage);
        } else {
            $countResultsPerPage = \max($_SESSION['countResultsPerPage'], 1);
            $totalPages = isset($_SESSION['totalPages']) ? \max($_SESSION['totalPages'], 1) : \ceil($totalResults / $countResultsPerPage);
        }

        if ($totalPages < $pageNumber) {
            \http_response_code(404);
            echo \json_encode([
                'status' => false,
                'message' => 'Data is found, but pageNumber out of range',
                'totalPages' => $totalPages,
                'data' => []
            ]);
            exit;
        }

        $offset = $countResultsPerPage * ($pageNumber - 1);

        $data = \array_slice($results['data'], $offset, \min($totalResults - $offset, $countResultsPerPage));

        \http_response_code(200);
        echo \json_encode([
            'status' => true,
            'message' => 'ok',
            'totalPages' => $totalPages,
            'data' => $data
        ]);
        exit;
    }
}
