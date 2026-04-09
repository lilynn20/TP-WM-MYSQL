<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact');
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10',
        ]);

        // Exemple : log du message (remplacer par envoi d'email si besoin)
        Log::info('Contact form submitted', $validated);

        // Pour un vrai envoi d'email, décommentez et configurez :
        // Mail::to('votre@email.com')->send(new ContactMail($validated));

        return redirect()->route('contact.form')->with('success', 'Message envoyé avec succès');
    }
}
