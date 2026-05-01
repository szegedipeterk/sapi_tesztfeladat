<?php

namespace Api;

use Exception;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ConnectException;

class SalesAutopilotClient
{
    private const BASE_URI = 'https://api.salesautopilot.com/v2/';
    private const ACCESS_TOKEN_ENDPOINT = 'access-token';
    private const LISTS_ENDPOINT = 'lists';
    private const SUBSCRIBERS_ENDPOINT_TEMPLATE = 'newsletter/%s/subscribers';
    private const REQUEST_TIMEOUT_SECONDS = 5;

    private const JSON_HEADERS = [
        'accept' => 'application/json',
        'content-type' => 'application/json',
    ];

    private Client $client;
    private string $username;
    private string $password;
    private ?string $token = null;

    public function __construct(?Client $client = null)
    {
        $this->username = $_ENV['SAPI_USERNAME'];
        $this->password = $_ENV['SAPI_PASSWORD'];

        $this->client = $client ?? new Client([
            'base_uri' => self::BASE_URI,
        ]);
    }

    private function authenticate(): void
    {
        if ($this->token !== null) {
            return;
        }

        try {
            $response = $this->client->post(self::ACCESS_TOKEN_ENDPOINT, [
                'headers' => self::JSON_HEADERS,
                'json' => [
                    'username' => $this->username,
                    'password' => $this->password,
                ],
                'timeout' => self::REQUEST_TIMEOUT_SECONDS,
            ]);

            $data = $this->decodeJsonResponse((string) $response->getBody());
            $this->token = $data['token'] ?? null;

            if ($this->token === null) {
                throw new Exception('Nem sikerült tokenhez jutni.');
            }
        } catch (ClientException $e) {
            if ($e->getCode() === 401) {
                throw new Exception('Hibás API felhasználónév vagy jelszó.', 401, $e);
            }

            throw new Exception('Hitelesítési hiba történt.', 0, $e);
        } catch (ConnectException $e) {
            throw new Exception('Nem érhető el az API (timeout).', 0, $e);
        } catch (Exception $e) {
            throw new Exception('Ismeretlen hiba történt a hitelesítés során.', 0, $e);
        }
    }

    private function sendAuthenticatedRequest(string $method, string $uri): array
    {
        $this->authenticate();

        try {
            $response = $this->client->request($method, $uri, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->token,
                    'accept' => 'application/json',
                ],
                'timeout' => self::REQUEST_TIMEOUT_SECONDS,
            ]);

            return $this->decodeJsonResponse((string) $response->getBody());
        } catch (ClientException $e) {
            if ($e->getCode() === 401) {
                throw new Exception('Hibás API kulcs vagy jogosultság.', 401, $e);
            }

            if ($e->getCode() === 429) {
                throw new Exception('Túl sok kérés. Próbáld újra később.', 429, $e);
            }

            throw new Exception('API hiba történt.', 0, $e);
        } catch (ConnectException $e) {
            throw new Exception('Nem érhető el az API (timeout).', 0, $e);
        } catch (Exception $e) {
            throw new Exception('Ismeretlen hiba történt.', 0, $e);
        }
    }

    private function decodeJsonResponse(string $body): array
    {
        $data = json_decode($body, true);

        if (!is_array($data)) {
            throw new Exception('Érvénytelen JSON válasz érkezett az API-tól.');
        }

        return $data;
    }

    public function getLists(): array
    {
        return $this->sendAuthenticatedRequest('GET', self::LISTS_ENDPOINT);
    }

    public function getSubscribers(string|int $listId): array
    {
        return $this->sendAuthenticatedRequest(
            'GET',
            sprintf(self::SUBSCRIBERS_ENDPOINT_TEMPLATE, $listId)
        );
    }
}