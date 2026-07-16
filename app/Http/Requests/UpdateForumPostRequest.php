<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateForumPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [

            'forum_category_id' => 'required|exists:forum_categories,id',

            'title' => 'required|string|max:255',

            'body' => 'required|string',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',

        ];
    }
}
