<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Ignorer l'unicité du nom pour la ressource en cours de mise à jour
        $serviceId = $this->route('service')?->id;

        return [
            'nom'         => "sometimes|string|max:255|unique:services,nom,{$serviceId}",
            'description' => 'sometimes|string|max:1000',
            'prix'        => 'sometimes|numeric|min:0',
            'categorie'   => 'nullable|string|max:100',
            'image'       => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'nom.unique'  => 'Ce nom de service est déjà utilisé par un autre service.',
            'prix.numeric'=> 'Le prix doit être un nombre.',
            'prix.min'    => 'Le prix ne peut pas être négatif.',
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
