<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Gérer les permissions via les middlewares/routes
    }

    public function rules(): array
    {
        return [
            'nom'         => 'required|string|max:255|unique:services,nom',
            'description' => 'required|string|max:1000',
            'prix'        => 'required|numeric|min:0',
            'categorie'   => 'nullable|string|max:100',
            'image'       => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required'         => 'Le nom du service est obligatoire.',
            'nom.unique'           => 'Ce nom de service existe déjà.',
            'description.required' => 'La description est obligatoire.',
            'prix.required'        => 'Le prix est obligatoire.',
            'prix.numeric'         => 'Le prix doit être un nombre.',
            'prix.min'             => 'Le prix ne peut pas être négatif.',
        ];
    }

    // Retourner une réponse JSON en cas d'erreurs de validation
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Erreurs de validation.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
