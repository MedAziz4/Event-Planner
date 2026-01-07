<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth; // <-- Ajoute cette ligne

class AeRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Remplace auth()->check() par Auth::check()
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            // On vérifie bien dans la table Ae_events maintenant !
            'event_id' => 'required|exists:Ae_events,id',
        ];
    }

    public function messages(): array
    {
        return [
            'event_id.required' => 'L\'événement est requis.',
            'event_id.exists' => 'L\'événement sélectionné n\'existe pas.',
        ];
    }
}