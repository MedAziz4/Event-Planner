<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth; // Ajouté pour Intelephense

class AeEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Utilisation de la Façade pour éviter les erreurs VS Code
        return Auth::check() && Auth::user()->isAdmin();
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'place' => 'required|string|max:255',
            'category_id' => 'required|exists:Ae_categories,id', // Vérifie bien la table Ae_
            'capacity' => 'required|integer|min:1',
            'is_free' => 'required|boolean',
            'status' => 'required|in:active,archived',
            // La règle de l'image doit être ici par défaut
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ];

        // Validation conditionnelle du prix
        if ($this->is_free == '0') {
            $rules['price'] = 'required|numeric|min:0';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            // ... tes messages sont parfaits
            'price.required' => 'Le prix est obligatoire pour un événement payant.',
            'image.max' => 'L\'image ne doit pas dépasser 2MB (2048 KB).',
        ];
    }
}