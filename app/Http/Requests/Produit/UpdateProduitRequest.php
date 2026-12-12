<?php

namespace App\Http\Requests\Produit;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProduitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $presence = $this->isMethod('PUT')
            ? 'required' : 'sometimes|required';

        return [
            'nom' => $presence . '|string|max:255',
            'prix' => $presence . '|numeric|min:0|max:99999999.99',
            'quantite' => $presence . '|integer|min:0|max:2147483647'
        ];
    }
}