<?php
declare(strict_types=1);

namespace Yourls\Service;

use Cake\Http\Client;
use Cake\Core\Configure;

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
            if (isset($data['code']) && $data['code'] === 'error:url') {
                    return $data['shorturl'] ?? '';     
            }
            throw new \RuntimeException(
                $data['message'] ?? 'YOURLS error'
            );
        }

        if (($data['status'] ?? null) !== 'success') {
            throw new \RuntimeException(
                'YOURLS error: invalid response status'
            );
        }

        return $data['shorturl'] ?? '';
    }
}