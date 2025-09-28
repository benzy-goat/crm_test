<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'contact_name'=>['required','string','max:255'],
            //'contact_email'=>['required','unique:clients,contact_email','email'],
            'contact_email'=>['required',Rule::unique('clients',
                'contact_email')->ignore($this->client_id)],
            'contact_phone'=>['required','string','max:255'],
            'company_name'=>['required','string','max:255'],
            'company_address'=>['required','string','max:255'],
            'company_city'=>['required','string','max:255'],
        ];
    }
}
