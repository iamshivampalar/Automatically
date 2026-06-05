<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'url' => 'sometimes|url',
            'type' => 'sometimes|in:website,rss,xml_sitemap,pdf,government_portal,university',
            'crawl_frequency' => 'sometimes|integer|min:5',
            'crawl_rules' => 'nullable|json',
            'max_retries' => 'nullable|integer|min:1|max:10',
        ];
    }
}
