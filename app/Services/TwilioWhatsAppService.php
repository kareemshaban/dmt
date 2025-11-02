<?php


namespace App\Services;

use Twilio\Rest\Client;

class TwilioWhatsAppService
{
    protected $client;
    protected $from;

    public function __construct()
    {
        $this->client = new Client(
            env('TWILIO_SID'),
            env('TWILIO_AUTH_TOKEN')
        );

        $this->from = env('TWILIO_WHATSAPP_FROM');
    }

    public function sendMessage(string $to, string $message)
    {
        try {
            if (!str_starts_with($to, 'whatsapp:')) {
                $to = 'whatsapp:' . $to;
            }

            $this->client->messages->create(
                $to,
                [
                    'from' => $this->from,
                    'body' => $message
                ]
            );

            return true;
        } catch (\Exception $e) {
            dd('Twilio Error: ' . $e->getMessage()); // 👈 show real error
        }
    }

    public function sendBulkMessages(array $numbers, string $message)
    {
        $success = [];
        $failed = [];

        foreach ($numbers as $to) {
            try {
                if (!str_starts_with($to, 'whatsapp:')) {
                    $to = 'whatsapp:' . $to;
                }

                $this->client->messages->create(
                    $to,
                    [
                        'from' => $this->from,
                        'body' => $message,
                    ]
                );

                $success[] = $to;
            } catch (\Exception $e) {
                // Log or store failed numbers
                $failed[] = [
                    'to' => $to,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return [
            'success' => $success,
            'failed' => $failed,
        ];
    }


}
