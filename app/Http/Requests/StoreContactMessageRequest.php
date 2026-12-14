<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * The Contact Us form. Field names are the original form's
 * (wpforms[fields][n]) so the page markup stays exactly as it was:
 * 1 = name (first/last), 5 = mobile, 2 = email, 3 = message, 4 = hidden trap field.
 */
class StoreContactMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'wpforms.fields.1.first' => ['required', 'string', 'max:60'],
            'wpforms.fields.1.last' => ['required', 'string', 'max:60'],
            'wpforms.fields.5' => ['required', 'regex:/^\+?[0-9 ]{10,15}$/'],
            'wpforms.fields.2' => ['required', 'email', 'max:160'],
            'wpforms.fields.3' => ['nullable', 'string', 'max:2000'],
            'wpforms.fields.4' => ['prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'wpforms.fields.1.first' => 'first name',
            'wpforms.fields.1.last' => 'last name',
            'wpforms.fields.5' => 'mobile number',
            'wpforms.fields.2' => 'email',
            'wpforms.fields.3' => 'message',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'wpforms.fields.5.regex' => 'Please enter a valid mobile number.',
        ];
    }
}
