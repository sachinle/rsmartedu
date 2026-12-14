<?php

namespace App\Http\Requests;

use App\Support\ContentRepository;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    /**
     * Errors go to their own bag so the pop-up re-opens with them.
     */
    protected $errorBag = 'enquiry';

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $programmes = app(ContentRepository::class)->get('site')['enquiry']['programmes'];

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9 ]{10,15}$/'],
            'programme' => ['required', Rule::in($programmes)],
            'city' => ['nullable', 'string', 'max:80'],
            'page_url' => ['nullable', 'url', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid mobile number.',
        ];
    }
}
