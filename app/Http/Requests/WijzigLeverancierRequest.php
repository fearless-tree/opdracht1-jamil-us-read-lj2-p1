<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class WijzigLeverancierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->hasRole('manager') === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'Naam' => ['required', 'string', 'max:50'],
            'ContactPersoon' => ['required', 'string', 'max:50'],
            'LeverancierNummer' => ['required', 'string', 'max:20'],
            'Mobiel' => ['required', 'string', 'max:15'],
            'Straat' => ['required', 'string', 'max:50'],
            'Huisnummer' => ['required', 'string', 'max:10'],
            'Postcode' => ['required', 'string', 'max:10'],
            'Stad' => ['required', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Vul dit veld in.',
            'string' => 'Vul tekst in.',
            'max' => 'Gebruik maximaal :max tekens.',
        ];
    }
}
