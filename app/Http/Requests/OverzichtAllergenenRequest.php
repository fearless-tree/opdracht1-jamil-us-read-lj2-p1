<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OverzichtAllergenenRequest extends FormRequest
{
    /**
     * Bij een ongeldige keuze gaat de manager terug naar het volledige overzicht.
     */
    protected $redirectRoute = 'manager.allergenen.index';

    public function authorize(): bool
    {
        return $this->user()?->hasRole('manager') === true;
    }

    /**
     * Het allergeen mag leeg zijn (alle allergenen) of moet een actief allergeen zijn.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'allergeen' => [
                'nullable',
                'integer',
                Rule::exists('Allergeen', 'Id')->where('IsActief', 1),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'allergeen.integer' => 'Kies een allergeen uit de keuzelijst.',
            'allergeen.exists' => 'Het gekozen allergeen bestaat niet.',
        ];
    }

    public function allergeenId(): ?int
    {
        $allergeenId = $this->validated('allergeen');

        return $allergeenId === null ? null : (int) $allergeenId;
    }
}
