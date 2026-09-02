<?php
declare(strict_types=1);

namespace Yourls\Service;

use Cake\Http\Client;
use Cake\Core\Configure;
use Cake\Log\Log;

class YourlsService
{
    protected Client $client;
    protected array $config;

    public function __construct(?Client $client = null)
    {
        $this->config = Configure::read('Yourls');

        $this->client = $client ?? new Client([
            'timeout' => $this->config['timeout'] ?? 10,
        ]);
    }

    public function shorten(string $longUrl): string
    {
        $response = $this->client->post(
            $this->config['apiUrl'],
            [
                'signature' => $this->config['signature'],
                'action'    => 'shorturl',
                'format'    => 'json',
                'url'       => $longUrl,
                'unique'    => '0',
            ]
        );

        $data = $response->getJson();

        if (($data['status'] ?? null) === 'fail') {
            // If the URL is already shortened, YOURLS returns 'fail' but includes the short URL.
            if (isset($data['code']) && $data['code'] === 'error:url' && !empty($data['shorturl'])) {
                return $data['shorturl'];
            }
            throw new \RuntimeException(
                $data['message'] ?? 'YOURLS error'
            );
        }

        if (($data['status'] ?? null) !== 'success') {
            Log::error(sprintf(
                'YourlsService: risposta inattesa da %s (HTTP %d): %s',
                $this->config['apiUrl'] ?? '(apiUrl non configurato)',
                $response->getStatusCode(),
                substr((string)$response->getStringBody(), 0, 500)
            ));
            throw new \RuntimeException(
                'YOURLS error: invalid response status'
            );
        }

        return $data['shorturl'] ?? '';
    }
}