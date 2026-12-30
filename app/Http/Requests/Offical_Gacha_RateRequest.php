<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Offical_Gacha_RateRequest extends FormRequest
{
    /**
     * レアリティ排出フィールド一覧（フォームの name 属性と一致させる)
     * 
     * @var array<int, string>
     */
    private array $rateFields = [
        'offical_rarity_R',
        'offical_rarity_SR',
        'offical_rarity_SSR',
        'offical_rarity_LR',
        'offical_rarity_UR',
        'offical_rarity_character',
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

        foreach ($this->rateFields as $field) {
            if ($this->has($field) && ($this->input($field) === null || $this->input($field) === '')) {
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
        $officalrarityRule = 'nullable|numeric|min:0|max:100';
        return [
            'offical_name' => 'required|string|max:255',
            'offical_rarity_R' => $officalrarityRule,
            'offical_rarity_SR' => $officalrarityRule,
            'offical_rarity_SSR' => $officalrarityRule,
            'offical_rarity_LR' => $officalrarityRule,
            'offical_rarity_UR' => $officalrarityRule,
            'offical_rarity_character' => $officalrarityRule,
        ];
    }
    public function messages(): array
    {
        return [
            'offical_name.required' => 'ガチャ名は必須です。',
            'offical_name.max' => 'ガチャ名は255文字以内で入力してください。',
            '*.numeric' => ':attributeは数値で入力してください。',
            '*.min' => ':attributeは0以上で入力してください。',
            '*.max' => ':attributeは:max以下で入力してください。',
        ];
    }
    public function attributes(): array
    {
        return [
            'offical_rarity_R' => 'R 排出率',
            'offical_rarity_SR' => 'SR 排出率',
            'offical_rarity_SSR' => 'SSR 排出率',
            'offical_rarity_LR' => 'LR 排出率',
            'offical_rarity_UR' => 'UR 排出率',
            'offical_rarity_character' => 'キャラクター 排出数',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $total = 0.0;

            foreach ($this->rateFields as $field) {
                $value = $this->input($field, 0);
                if (is_numeric($value)) {
                    $total += (float) $value;
                }
            }
            $total = round($total, 4);
            if ($total <= 0) {
                $validator->errors()->add(
                    'offical_rarity_R',
                    '排出率を0.1以上入力してください（すべて0のまま登録することはできません）。'
                );
            } elseif ($total > 100) {
                $validator->errors()->add(
                    'offical_rarity_R',
                    '各排出率の合計を100%以下に入力してください（合計が100以上のまま登録することはできません）。'
                );
            }
        });
    }
}
