<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Twilio\Rest\Client;
use Exception;

class WhatsAppController extends Controller
{
    /**
     * Write code on Method
     *
     * @return response()
     */
    public function index()
    {
        return view('whatsapp');
    }

    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string',
        ]);

        $twilioSid = config('services.twilio.sid');
        $twilioToken = config('services.twilio.token');
        $twilioWhatsAppNumber = config('services.twilio.whatsapp_number');

        if (empty($twilioSid) || empty($twilioToken)) {
            return back()->with(['error' => 'Twilio credentials missing. Check TWILIO_SID and TWILIO_AUTH_TOKEN in .env']);
        }

        try {
            $twilio = new Client($twilioSid, $twilioToken);
            $twilio->messages->create(
                'whatsapp:+91' . $request->phone,
                [
                    'from' => 'whatsapp:' . $twilioWhatsAppNumber,
                    'body' => $request->message,
                ]
            );
            return back()->with(['success' => 'WhatsApp message sent successfully!']);
        } catch (\Twilio\Exceptions\RestException $e) {
            if ($e->getStatusCode() === 401) {
                return back()->with(['error' => 'Invalid Twilio credentials (401). Get fresh Account SID & Auth Token from Twilio Console and update .env']);
            }
            return back()->with(['error' => 'Twilio error: ' . $e->getMessage()]);
        }
    }
}
