<x-app-layout>
    <x-slot name="title">公式ガチャ確率 新規登録</x-slot>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">公式ガチャ確率 新規登録</h1>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded bg-red-100 text-red-700 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('gamegachas.offical_gacha_rates.store', $gamegacha) }}" method="POST">
            @csrf

            {{-- ガチャ名（親 Gamegacha の name を表示） --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">
                    ガチャ名
                </label>
                <div class="w-full bg-gray-100 border border-gray-300 rounded px-3 py-2 text-gray-800">
                    {{ $gamegacha->name }}
                </div>
            </div>

            {{-- 各レアリティの確率（%） --}}
            <div class="mb-6">
                <h2 class="text-lg font-bold text-gray-800 mb-3">レアリティ別 確率（%）</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ([
                            'offical_rarity_R' => 'R',
                            'offical_rarity_SR' => 'SR',
                            'offical_rarity_SSR' => 'SSR',
                            'offical_rarity_LR' => 'LR',
                            'offical_rarity_UR' => 'UR',
                        ] as $field => $label)
                        <div>
                            <label for="{{ $field }}" class="block text-gray-700 font-medium mb-2">
                                {{ $label }} 確率
                            </label>
                            <input type="number" step="0.01" min="0" name="{{ $field }}" id="{{ $field }}"
                                value="{{ old($field, 0) }}"
                                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                            @error($field)
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="sm:col-span-2">
                        <label for="offical_rarity_character" class="block text-gray-700 font-medium mb-2">
                            キャラクター 確率
                        </label>
                        <input type="number" step="0.01" min="0" name="offical_rarity_character"
                            id="offical_rarity_character" value="{{ old('offical_rarity_character', 0) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        @error('offical_rarity_character')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ボタン --}}
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    登録
                </button>
                <a href="{{ route('gamegachas.show', $gamegacha) }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    キャンセル
                </a>
            </div>
        </form>
    </div>
</x-app-layout>