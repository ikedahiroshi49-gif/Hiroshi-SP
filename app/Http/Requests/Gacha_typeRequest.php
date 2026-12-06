<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;


class Gacha_typeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return ture;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'gacha_type' => [
                'required',
                'string',
                'max:255',
                Rule::unique('gacha_types', 'gacha_type')->ignore($this->gacha_type),
            ],
        ];
    }
    public function messages(): array
    {
        return [
            'gacha_type.required' => 'ガチャタイプは必須です。',
            'gacha_type.string' => 'ガチャタイプは文字列である必要があります。',
            'gacha_type.max' => 'ガチャタイプは255文字以内である必要があります。',
            'gacha_type.unique' => 'このガチャタイプは既に存在します。',
        ];
    }
}
