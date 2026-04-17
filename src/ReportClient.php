<?php

namespace LaravelGoReports;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class ReportClient
{
    protected Client $client;
    protected string $baseUrl;
    protected string $secretKey;

    public function __construct(string $host = '127.0.0.1', int $port = 8081, string $secretKey = 'laravel-go-sync')
    {
        $this->baseUrl = "http://{$host}:{$port}";
        $this->secretKey = $secretKey;
        
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'X-Internal-Key' => $this->secretKey,
                'Content-Type' => 'application/json',
                // Accept streaming response
                'Accept' => 'application/json',
            ],
        ]);
    }

    /**
     * Initializes the DB credentials on the Go service, called usually on boot.
     */
    public function initializeDB(): bool
    {
        try {
            // Re-use Laravel's default DB connection config
            $dbConfig = config('database.connections.' . config('database.default'));

            $response = $this->client->post('/init', [
                'json' => [
                    'database' => [
                        'host' => $dbConfig['host'] ?? '127.0.0.1',
                        'username' => $dbConfig['username'] ?? 'root',
                        'password' => $dbConfig['password'] ?? '',
                        'dbname' => $dbConfig['database'] ?? '',
                    ]
                ]
            ]);

            return $response->getStatusCode() === 200;
        } catch (\Exception $e) {
            // Could log error
            return false;
        }
    }

    /**
     * Tunnels a Laravel Query Builder directly to the Go Engine.
     * Supports complex Joins, Where clauses, and Operators.
     */
    public function fromEloquent($query)
    {
        // Extract SQL and Bindings from Laravel's internal builder
        return $this->generate([
            'sql' => $query->toSql(),
            'bindings' => $query->getBindings()
        ]);
    }

    /**
     * Call the /report endpoint and stream the result back to the frontend.
     */
    public function generate(array $config)
    {
        try {
            $response = $this->client->post('/report', [
                'json' => $config,
                'stream' => true, // Enable Guzzle streaming
            ]);

            // If the Go engine returned an error immediately (e.g. Table not found)
            if ($response->getStatusCode() !== 200) {
                return response()->json([
                    'error' => 'Report Engine Error',
                    'message' => (string) $response->getBody()
                ], $response->getStatusCode());
            }
            
            // Return a Laravel StreamedResponse
            return response()->stream(function () use ($response) {
                $body = $response->getBody();
                while (!$body->eof()) {
                    echo $body->read(8192);
                    if (connection_aborted()) {
                        break;
                    }
                    flush();
                }
            }, 200, [
                'Content-Type' => 'application/json',
            ]);

        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                return response()->json([
                    'error' => 'Report Engine Error',
                    'message' => (string) $e->getResponse()->getBody()
                ], $e->getResponse()->getStatusCode());
            }
            return response()->json(['error' => 'Could not connect to Report Engine'], 500);
        }
    }
}
