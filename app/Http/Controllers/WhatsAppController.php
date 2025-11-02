<?php

namespace App\Http\Controllers;

use App\Jobs\SendWhatsAppMessageJob;
use App\Models\ContactInfo;
use App\Services\TwilioWhatsAppService;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{

    public function index()
    {
        return view('admin.whatsapp.index');
    }
    public function sendTest()
    {
        $twilio = new TwilioWhatsAppService();

        $recipient = '+201113335563'; // your own number
        $message = 'Hello 👋 This is a test message from  DMT Stores ';

        $sent = $twilio->sendMessage($recipient, $message);

        return $sent ? 'Message sent ✅' : 'Failed to send ❌';
    }


    public function sendBulk(Request $request)
    {
        $message = $request -> message ;
        $numbers = ContactInfo::pluck('phone');

        $batchSize = 50; // عدد الرسائل في كل دفعة
        $twilio = new TwilioWhatsAppService();

        foreach ($numbers->chunk($batchSize) as $chunk) {
            foreach ($chunk as $phone) {
                $twilio->sendMessage($phone, $message);
            }
            sleep(2); // انتظار 2 ثانية بين كل batch لتخفيف الضغط
        }


        return 'Bulk messages sent ✅';
    }
}
