<?php

namespace App\Http\Controllers\Api\User;

use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MailController extends Controller
{
    public function sendMail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'message' => 'required|string'
        ]);

        $details = [
            'message' => $request->message
        ];

        Mail::to($request->email)->send(new SendMail($details));

        return response()->json([
            'status' => true,
            'message' => 'Mail sent successfully'
        ]);
    }
}
