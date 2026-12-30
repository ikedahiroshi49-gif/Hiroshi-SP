<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GamegachaAddRequest extends FormRequest
{
    /**
     * レアリティ排出フィールド数フィールド一覧（フォームの name 属性と一致させる)
     * 
     * @var array<int, string>
     */

    private array $rarityFields = [
        'rarity_R',
        'rarity_SR',
        'rarity_SSR',
        'rarity_LR',
        'rarity_UR',
        'rarity_character',
    ];

    /**
     * リクエスト許可
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * 送信直前に空・nullの排出数を0に整える（任意・安全策）
     */
    protected function prepareForValidation(): void
    {
        $mergeData = [];
        foreach ($this->rarityFields as $field) {
            if (
                $this->has($field) &&
                ($this->input($field) ===
                    null || $this->input($field) === '')
            ) {
                $mergeData[$field] = 0;
            }
        }

        if (!empty($mergeData)) {
            $this->merge($mergeData);
        }
    }

    /**
     * バリエーションルール
     */
    public function rules(): array
    {
        $rarityRule = 'nullable|integer|min:0|max:1000000';

        return [
            'rarity_R' => $rarityRule,
            'rarity_SR' => $rarityRule,
            'rarity_SSR' => $rarityRule,
            'rarity_LR' => $rarityRule,
            'rarity_UR' => $rarityRule,
            'rarity_character' => $rarityRule,
        ];
    }

    public function messages(): array
    {
        return [
            '*.integer' => ':attributeは整数で入力してください。',
            '*.min' => ':attributeは0以上で入力してください。',
            '*.max' => ':attributeは:max以下で入力してください。',
        ];
    }

    public function attributes(): array
    {
        return [
            'rarity_R' => 'R 追加排出数',
            'rarity_SR' => 'SR 追加排出数',
            'rarity_SSR' => 'SSR 追加排出数',
            'rarity_UR' => 'UR 追加排出数',
            'rarity_LR' => 'LR 追加排出数',
            'rarity_character' => 'キャラクター 追加排出数',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $total = 0;

            foreach ($this->rarityFields as $field) {
                $value = $this->input
                ($field, 0);
                if (is_numeric($value)) {
                    $total += (int) $value;
                }
            }
            if ($total <= 0) {
                $validator->errors()->add(
                    'rarity_R',
                    '排出数を1以上入力してください（すべて0のまま登録することはできません）。'
                );
            }
        });
    }
}
