<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VotePollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [

            'option_id' => [

                'required',

                'integer',

                'exists:forum_poll_options,id',

            ],

        ];
    }
}
