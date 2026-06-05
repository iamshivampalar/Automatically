<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'type' => 'required|in:website,rss,xml_sitemap,pdf,government_portal,university',
            'crawl_frequency' => 'required|integer|min:5',
            'crawl_rules' => 'nullable|json',
            'max_retries' => 'nullable|integer|min:1|max:10',
        ];
    }
}
