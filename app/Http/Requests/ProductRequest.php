<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Seuls les admins peuvent ajouter/modifier/supprimer
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'min:3'],
            'code' => ['required', 'string', 'unique:products,code,' . $this->product, new \App\Rules\ProductCodeFormat],
            'price' => ['required', 'numeric', 'gt:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:jpg,png'],
            'pdf' => ['nullable', 'file', 'mimes:pdf'],
            'category' => ['required', 'string'],
            'status' => ['required', Rule::in(['actif', 'inactif'])],
        ];
        // Validation conditionnelle : si actif, quantité > 0
        if ($this->input('status') === 'actif') {
            $rules['quantity'][] = 'gt:0';
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom du produit est obligatoire.',
            'name.min' => 'Le nom doit comporter au moins 3 caractères.',
            'code.required' => 'Le code produit est obligatoire.',
            'code.unique' => 'Ce code produit existe déjà.',
            'price.required' => 'Le prix est obligatoire.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.gt' => 'Le prix doit être supérieur à 0.',
            'quantity.required' => 'La quantité est obligatoire.',
            'quantity.integer' => 'La quantité doit être un nombre entier.',
            'quantity.min' => 'La quantité ne peut pas être négative.',
            'quantity.gt' => 'La quantité doit être supérieure à 0 pour un produit actif.',
            'image.required' => 'L\'image est obligatoire.',
            'image.image' => 'Le fichier doit être une image.',
            'image.mimes' => 'L\'image doit être au format jpg ou png.',
            'pdf.mimes' => 'Le fichier PDF doit être au format PDF.',
            'category.required' => 'La catégorie est obligatoire.',
            'status.required' => 'Le statut est obligatoire.',
            'status.in' => 'Le statut doit être actif ou inactif.',
        ];
    }
}
