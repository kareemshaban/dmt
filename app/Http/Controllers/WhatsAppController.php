<?php

namespace App\Http\Controllers;

use App\Jobs\SendWhatsAppMessageJob;
use App\Models\ContactInfo;
use App\Services\TwilioWhatsAppService;
use Illuminate\Routing\Controller;

class WhatsAppController extends Controller
{
    public function sendTest()
    {
        $twilio = new TwilioWhatsAppService();

        $recipient = '+201113335563'; // your own number
        $message = 'Hello 👋 This is a test message from  DMT Stores ';

        $sent = $twilio->sendMessage($recipient, $message);

        return $sent ? 'Message sent ✅' : 'Failed to send ❌';
    }


    public function sendBulk()
    {
        $message = '🎉 Hello from DMT Stores!';
        $numbers = ContactInfo::pluck('phone')->toArray();



        return 'Queued ' . count($numbers) . ' messages ✅';
    }
}
