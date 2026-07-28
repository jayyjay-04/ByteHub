<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreForumPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [

            'post_type' => [
                'required',
                Rule::in([
                    'text',
                    'poll',
                ]),
            ],

            'forum_category_id' => [
                'required',
                'exists:forum_categories,id',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'body' => [
                'required',
                'string',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            /*
            |--------------------------------------------------------------------------
            | Poll Options
            |--------------------------------------------------------------------------
            */

            'options' => [
                'nullable',
                'array',
                'min:2',
                'max:4',
                'required_if:post_type,poll',
            ],

            'options.*' => [
                'required_with:options',
                'string',
                'max:255',
                'distinct',
            ],

        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('post_type') !== 'poll') {

            $this->request->remove('options');

            return;

        }

        $options = collect($this->input('options', []))

            ->map(fn ($option) => trim((string) $option))

            ->filter()

            ->values()

            ->all();

        $this->merge([

            'options' => $options,

        ]);
    }

    public function messages(): array
    {
        return [

            'options.required_if' => 'A poll must have at least two options.',

            'options.min' => 'A poll must have at least two options.',

            'options.max' => 'A poll can only have a maximum of four options.',

            'options.*.distinct' => 'Poll options must be unique.',

        ];
    }
}
