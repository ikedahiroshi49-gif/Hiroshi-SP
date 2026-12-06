<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use TijsVerkoyen\CssToInlineStyles\Css\Rule\Rule;

class SocialgameRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('socialgames', 'name')->ignore($this->socialgame),
            ],
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => 'ゲーム名は必須です。',
            'name.string' => 'ゲーム名は文字列である必要があります。',
            'name.max' => 'ゲーム名は255文字以内である必要があります。',
            'name.unique' => 'このゲーム名は既に存在します。',
        ];
    }
}
