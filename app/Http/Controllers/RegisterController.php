<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $messages = [
            'name.required' => 'Le nom est obligatoire.',
            'name.min' => 'Le nom doit comporter au moins 3 caractères.',
            'email.required' => "L'email est obligatoire.",
            'email.email' => "L'email doit être valide.",
            'email.unique' => "Cet email est déjà utilisé.",
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.min' => 'Le mot de passe doit comporter au moins 8 caractères.',
            'password.regex' => 'Le mot de passe doit contenir au moins une majuscule et un chiffre.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'age.required' => "L'âge est obligatoire.",
            'age.integer' => "L'âge doit être un nombre.",
            'age.min' => "Vous devez avoir au moins 18 ans.",
            'phone.required' => 'Le téléphone est obligatoire.',
            'phone.regex' => 'Le numéro de téléphone doit être valide (ex : marocain).',
        ];

        $validated = $request->validate([
            'name' => 'required|string|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'min:8',
                'regex:/^(?=.*[A-Z])(?=.*\d).+$/',
                'confirmed',
            ],
            'age' => 'required|integer|min:18',
            'phone' => [
                'required',
                'regex:/^(0[5-7])\d{8}$/',
            ],
        ], $messages);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'age' => $validated['age'],
            'phone' => $validated['phone'],
        ]);

        return redirect()->route('register.form')->with('success', 'Inscription réussie !');
    }
}
