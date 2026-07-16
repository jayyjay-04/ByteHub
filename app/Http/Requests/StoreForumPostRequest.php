<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreForumPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [

            'post_type' => 'required|in:text,poll',

            'forum_category_id' => 'required|exists:forum_categories,id',

            'title' => 'required|string|max:255',

            'body' => 'required|string',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

            'options' => 'nullable|array',

            'options.*' => 'nullable|string|max:255',

        ];
    }
}
