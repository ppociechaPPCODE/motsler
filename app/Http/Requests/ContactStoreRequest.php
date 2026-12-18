<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $formContext = ['required', 'string', Rule::in(['home', 'callback', 'dpf_machines', 'dpf_cennik'])];

        if ($this->input('form_context') === 'callback') {
            return [
                'form_context' => $formContext,
                'phone' => ['required', 'string', 'max:50'],
                'name' => ['nullable', 'string', 'max:200'],
                'email' => ['nullable', 'email', 'max:255'],
                'message' => ['nullable', 'string', 'max:5000'],
                'marketing_email_consent' => ['nullable', 'boolean'],
                'phone_contact_consent' => ['nullable', 'boolean'],
                'source' => ['nullable', 'string', 'max:50'],
            ];
        }

        if ($this->input('form_context') === 'dpf_cennik') {
            return [
                'form_context' => $formContext,
                'name' => ['required', 'string', 'max:200'],
                'email' => ['required', 'email'],
                'phone' => ['nullable', 'string', 'max:50'],
                'message' => ['required', 'string', 'max:5000'],
                'marketing_email_consent' => ['nullable', 'boolean'],
                'phone_contact_consent' => ['nullable', 'boolean'],
                'source' => ['nullable', 'string', 'max:50'],
            ];
        }

        return [
            'form_context' => $formContext,
            'name' => ['required', 'string', 'max:200'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'message' => ['required', 'string', 'max:5000'],
            'marketing_email_consent' => ['nullable', 'boolean'],
            'phone_contact_consent' => ['nullable', 'boolean'],
            'source' => ['nullable', 'string', 'max:50'],
        ];
    }
}
