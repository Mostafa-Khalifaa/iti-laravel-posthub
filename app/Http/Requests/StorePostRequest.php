<?php

namespace App\Http\Requests;
use App\Rules\ImageExtensionRule;
use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
            'title' => [
                'bail',
                'required',
                'min:3',
                'unique:posts,title',
            ],
            'content' => [
                'bail',
                'required',
                'min:10',
            ],
            'author_id' => [
                'bail',
                'required',
                'exists:users,id',
            ],
            'image' => [
                'bail',
                'nullable',
                'file',
                new ImageExtensionRule(),
            ],
        ];
    }
}
