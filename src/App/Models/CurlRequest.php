<?php

namespace App\Models;

/**
 * Class CurlRequest
 * A utility class for sending HTTP GET requests using cURL.
 */
final class CurlRequest 
{
    /**
     * Send a GET request to the specified URL with optional query parameters.
     *
     * @param string $url The URL to send the GET request to.
     * @param array $data Optional associative array of query parameters.
     * @return string The response from the server.
     * @throws \Exception If there is a cURL error during the request.
     */
    public static function sendGetRequest(string $url, array $data = []): string 
    {
        if (!empty($data)) {
            $url .= '?' . http_build_query($data);
        }
    
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'InformationCaster/1.0');
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);
            throw new \Exception("cURL error: $error");
        }

        curl_close($ch);

        return $response;
    }

}