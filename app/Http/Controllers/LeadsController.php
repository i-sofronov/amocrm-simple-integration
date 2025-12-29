<?php

namespace App\Http\Controllers;

use App\Http\Clients\AmoCrmClient;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;

class LeadsController extends Controller
{
    public function __construct(
        private AmoCrmClient $client
    )
    {}

    public function create(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email'],
            'phone' => ['required'],
            'price' => ['required'],
            'is_spent' => ['required'],
        ]);

        try {
            $this->client->setAccessToken(env('AMOCRM_ACCESS_TOKEN'));

            $contact = $this->client->createContact($validated['name'], $validated['phone'], $validated['email']);
            $is_spent_field_id = $this->client->findOrCreateLeadCustomField('is_spent', 'Пользователь провел на сайте 30 секунд');
            $lead = $this->client->createLead('Тестовая сделка', $validated['price'], $contact['id'], $validated['is_spent'], $is_spent_field_id);

            return view('index', ['message' => 'Заявка успешно создана - ' . $lead['id']]);
        }
        catch (Exception $e){
            \Log::error('Create lead failed', ['error' => $e->getMessage()]);
            return view('index', ['message' => 'Заявка не создана']);
        }
    }
}
