<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth; // Ajouté pour supprimer les erreurs P1013

class AeCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Utilisation de la Façade Auth pour que VS Code soit content
        return Auth::check() && Auth::user()->isAdmin();
    }

    public function rules(): array
    {
        // Récupère l'ID de la catégorie en cours de modification pour l'ignorer dans l'unique check
        $categoryId = $this->route('category') ? $this->route('category')->id : null;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                // Vérifie l'unicité dans la nouvelle table Ae_categories
                Rule::unique('Ae_categories', 'name')->ignore($categoryId),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique'   => 'Cette catégorie existe déjà.',
            'name.max'      => 'Le nom ne doit pas dépasser 255 caractères.',
        ];
    }
}