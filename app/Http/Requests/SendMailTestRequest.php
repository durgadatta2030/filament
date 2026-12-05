<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SendMailTestRequest extends FormRequest
{
    /**
     * Only allow sending when the access key matches MAIL_TEST_KEY.
     * Without a key the page works locally but is locked in production.
     */
    public function authorize(): bool
    {
        $accessKey = config('services.mail_test.key');

        if (blank($accessKey)) {
            return ! app()->isProduction();
        }

        return hash_equals((string) $accessKey, (string) $this->input('access_key'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'type' => ['required', Rule::in(['notification', 'mail'])],
            'access_key' => ['nullable', 'string', 'max:255'],
        ];
    }
}
