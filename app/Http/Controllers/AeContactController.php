<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AeContactController extends Controller
{
    public function send(Request $request)
    {
        // 1. Validation des données
        $request->validate([
            'email' => 'required|email',
            'message' => 'required|min:5',
        ]);

        $data = [
            'user_email' => $request->email,
            'user_message' => $request->message,
        ];

        try {
            // 2. Envoi de l'email
            Mail::send([], [], function ($message) use ($data) {
                $message->to('azizessid60@gmail.com') // Votre adresse qui reçoit
                        ->subject('Nouveau message de : ' . $data['user_email'])
                        ->html("
                            <h2>Nouveau message de contact</h2>
                            <p><strong>Email :</strong> {$data['user_email']}</p>
                            <p><strong>Message :</strong></p>
                            <p>{$data['user_message']}</p>
                        ");
            });

            return back()->with('success', 'Votre message a bien été envoyé !');

        } catch (\Exception $e) {
            // En cas d'erreur de configuration SMTP
            return back()->with('error', 'Erreur lors de l\'envoi : ' . $e->getMessage());
        }
    }
}