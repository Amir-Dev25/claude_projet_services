<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AssignEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|exists:users,id',
        ];
    }

    public function messages(): array
    {
        return [
            'employee_id.required' => 'L\'identifiant de l\'employé est obligatoire.',
            'employee_id.exists'   => 'Cet employé n\'existe pas dans la base de données.',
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
