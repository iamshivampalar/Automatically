<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAiProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'provider' => 'required|in:openai,gemini,claude,openrouter',
            'api_key' => 'required|string',
            'model' => 'required|string',
            'priority' => 'nullable|integer',
            'max_tokens' => 'nullable|integer|min:100|max:128000',
            'temperature' => 'nullable|numeric|min:0|max:2',
        ];
    }
}
