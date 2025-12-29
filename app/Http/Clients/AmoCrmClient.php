<?php
namespace App\Http\Clients;

use GuzzleHttp\Client;

class AmoCrmClient
{
    private Client $httpClient;
    private ?string $accessToken = null;

    public function __construct()
    {
        $this->httpClient = new Client([
            'base_uri' => 'https://ilyasofron.amocrm.ru',
            'timeout' => 30,
        ]);
    }

    public function setAccessToken(string $token): self
    {
        $this->accessToken = $token;
        return $this;
    }

    private function ensureTokenSet(): void
    {
        if (!$this->accessToken) {
            throw new \RuntimeException('Access token not set for Api');
        }
    }

    public function createLead(string $name, int $price, int $contact_id, bool $is_spent, int $is_spent_id): array|null
    {
        $this->ensureTokenSet();

        $body = [
            [
                'name' => $name,
                'price' => $price,
                'custom_fields_values' => [
                    [
                        'field_id' => $is_spent_id,
                        'values' => [
                            [
                                'value' => $is_spent
                            ]
                        ]
                    ]
                ],
                '_embedded' => [
                    'contacts' => [
                        [
                            'id' => $contact_id
                        ]
                    ]
                ],
            ]
        ];

        $response = $this->httpClient->post('/api/v4/leads', [
            'headers' => [
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => "application/json",
            ],
            'json' => $body
        ]);

        $data = json_decode($response->getBody(), true);

        return $data['_embedded']['leads'][0] ?? null;
    }

    public function createContact(string $name, string $phone, string $email): array|null
    {
        $this->ensureTokenSet();

        $body = [
            [
                'name' => $name,
                'custom_fields_values' => [
                    [
                        'field_code' => 'PHONE',
                        'field_name' => 'Телефон',
                        'values' => [
                            [
                                'value' => $phone,
                                'enum_code' => 'WORK'
                            ]
                        ]
                    ],
                    [
                        'field_code' => 'EMAIL',
                        'field_name' => 'Email',
                        'values' => [
                            [
                                'value' => $email,
                                'enum_code' => 'WORK'
                            ]
                        ]
                    ],
                ]
            ]
        ];

        $response = $this->httpClient->post('/api/v4/contacts', [
            'headers' => [
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => "application/json",
            ],
            'json' => $body
        ]);

        $data = json_decode($response->getBody(), true);


        return $data['_embedded']['contacts'][0] ?? null;
    }

    public function findOrCreateLeadCustomField(string $code, string $name): int|null
    {
        $this->ensureTokenSet();

        $response = $this->httpClient->get('/api/v4/leads/custom_fields', [
            'headers' => [
                'Authorization' => "Bearer {$this->accessToken}",
            ],
        ]);

        $data = json_decode($response->getBody(), true);

        if (!empty($data['_embedded']['custom_fields'])) {
            return array_find($data['_embedded']['custom_fields'], function($item){
                return $item['name'] === 'is_spent';
            })['id'];
        }

        $fieldData = [
            [
                'name' => $name,
                'code' => $code,
                'type' => 'checkbox',
                'is_visible' => true,
            ]
        ];

        $response = $this->httpClient->post('/api/v4/leads/custom_fields', [
            'headers' => [
                'Authorization' => "Bearer {$this->accessToken}",
                'Content-Type' => "application/json",
            ],
            'json' => $fieldData
        ]);

        $data = json_decode($response->getBody(), true);

        return $data['_embedded']['custom_fields'][0]['id'] ?? null;
    }
}
