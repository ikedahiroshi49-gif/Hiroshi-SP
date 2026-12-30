<x-app-layout>
    <x-slot name="title">ガチャ確率 排出数追加</x-slot>

    <div class="max-w-3xl mx-auto py-6 px-4">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-xl font-bold text-gray-800 mb-6">ガチャ確率 排出数追加</h1>

            @if ($errors->any())
                <div class="mb-4 rounded border border-red-300 bg-red-50 p-4 text-red-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('gamegachas.add', $gamegacha->id) }}" method="POST" class="js-add-form space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">ソーシャルゲーム</label>
                    <input type="text" readonly value="{{ $gamegacha->socialgame?->name ?? '未設定' }}"
                        class="w-full rounded border-gray-300 bg-gray-100 text-gray-700">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">ガチャ名</label>
                    <input type="text" readonly value="{{ $gamegacha->name }}"
                        class="w-full rounded border-gray-300 bg-gray-100 text-gray-700">
                </div>

                @php
                    $gachaTypeLabels = [
                        1 => '有償クリスタル',
                        2 => '無償クリスタル',
                        3 => '無償ガチャ',
                        4 => '広告ガチャ',
                        5 => 'チケットガチャ',
                    ];
                @endphp
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">ガチャ種類</label>
                    <input type="text" readonly
                        value="{{ $gachaTypeLabels[$gamegacha->gacha_type] ?? ($gamegacha->type ?? '未設定') }}"
                        class="w-full rounded border-gray-300 bg-gray-100 text-gray-700">
                </div>

                <div class="pt-4 border-t border-gray-200">
                    <h2 class="text-base font-bold text-gray-800">リアリティ別 進捗数（追加分）</h2>
                    <p class="text-xs text-gray-500 mt-1 mb-4">
                        ※今回引いた回数を入力してください（現在の値に加算されます）
                    </p>

                    @php

                        $rarities = [
                            ['field' => 'rarity_R', 'label' => 'R排出数', 'current' => $gamegacha->rarity_R],
                            ['field' => 'rarity_SR', 'label' => 'SR排出数', 'current' => $gamegacha->rarity_SR],
                            ['field' => 'rarity_SSR', 'label' => 'SSR排出数', 'current' => $gamegacha->rarity_SSR],
                            ['field' => 'rarity_UR', 'label' => 'UR排出数', 'current' => $gamegacha->rarity_UR],
                            ['field' => 'rarity_LR', 'label' => 'LR排出数', 'current' => $gamegacha->rarity_LR],
                            ['field' => 'rarity_character', 'label' => 'キャラクター排出数', 'current' => $gamegacha->rarity_character],
                        ];
                    @endphp

                    <div class="space-y-3">
                        @foreach ($rarities as $item)
                            @php
                                $field = $item['field'];
                                $current = (int) ($item['current'] ?? 0);
                                $oldVal = (int) old($field, 0);
                            @endphp
                            <div>
                                <label for="{{ $field }}" class="block text-sm font-semibold text-gray-700 mb-1">
                                    {{ $item['label'] }}<span class="text-red-500">*</span>
                                    <span class="text-xs font-normal text-gray-500 ml-1">
                                        (現在: {{ $current }} → 合計: <span class="js-total"
                                            data-current="{{ $current }}">{{ $current + $oldVal }}</span>)
                                    </span>
                                </label>
                                <input type="number" id="{{ $field }}" name="{{ $field }}" value="{{ $oldVal }}" min="0"
                                    step="1" inputmode="numeric" required
                                    class="w-full rounded border-gray-300 js-add-input @error($field) border-red-500 @enderror">
                                @error($field)
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-4">
                    <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded text-sm font-medium js-submit-btn"
                        data-default-text="追加">
                        追加
                    </button>
                    <a href="{{ route('gamegachas.show', $gamegacha->id) }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm font-medium">
                        キャンセル
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const inputs = document.querySelectorAll('.js-add-input');
            const form = document.querySelector('.js-add-form');
            const submitBtn = document.querySelector('.js-submit-btn');

            inputs.forEach((input) => {
                const updateTotal = () => {
                    const totalEl = document.querySelector(`label[for="${input.id}"] .js-total`);
                    if (!totalEl) return;
                    const current = parseInt(totalEl.dataset.current, 10) || 0;
                    const raw = parseInt(input.value, 10);
                    const addVal = Number.isNaN(raw) ? 0 : Math.max(0, raw);
                    totalEl.textContent = current + addVal;
                };

                input.addEventListener('input', updateTotal);
                input.addEventListener('change', updateTotal);
                input.addEventListener('blur', () => {
                    if (input.value === '') {
                        input.value = '0';
                        updateTotal();
                    }
                });
            });

            const resetButton = () => {
                if (!submitBtn) return;
                submitBtn.disabled = false;
                submitBtn.textContent = submitBtn.dataset.defaultText || '追加';
            };

            if (form && submitBtn) {
                form.addEventListener('submit', () => {
                    inputs.forEach((input) => {
                        if (input.value === '') input.value = '0';
                    });
                    submitBtn.disabled = true;
                    submitBtn.textContent = '追加中...';
                });
            }

            window.addEventListener('pageshow', resetButton);
        });
    </script>
</x-app-layout>