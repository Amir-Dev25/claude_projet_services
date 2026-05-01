<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreCommandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id'  => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'adresse'    => 'required|string|max:500',
            'date_heure' => 'required|date|after:now',
            'notes'      => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.required'  => 'Le client est obligatoire.',
            'client_id.exists'    => 'Ce client n\'existe pas dans la base de données.',
            'service_id.required' => 'Le service est obligatoire.',
            'service_id.exists'   => 'Ce service n\'existe pas dans la base de données.',
            'adresse.required'    => 'L\'adresse est obligatoire.',
            'date_heure.required' => 'La date et l\'heure sont obligatoires.',
            'date_heure.date'     => 'La date et l\'heure doivent être au format valide.',
            'date_heure.after'    => 'La date doit être dans le futur.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Erreurs de validation.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
