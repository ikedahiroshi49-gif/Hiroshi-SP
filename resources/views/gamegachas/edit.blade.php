<x-app-layout>
    <x-slot name="title">ガチャ確率 編集</x-slot>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">ガチャ確率 編集</h1>

        <form action="{{ route('gamegachas.update', $gamegacha) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- ソーシャルゲーム（socialgame_id） --}}
            <div class="mb-6">
                <label for="socialgame_id" class="block text-gray-700 font-medium mb-2">
                    ソーシャルゲーム <span class="text-red-500">*</span>
                </label>
                <select name="socialgame_id" id="socialgame_id"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                    <option value="">選択してください</option>
                    @foreach ($socialgames as $socialgame)
                        <option value="{{ $socialgame->id }}" {{ (string) old('socialgame_id', $gamegacha->socialgame_id) === (string) $socialgame->id ? 'selected' : '' }}>
                            {{ $socialgame->name }}
                        </option>
                    @endforeach
                </select>
                @error('socialgame_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ガチャ名（name） --}}
            <div class="mb-6">
                <label for="name" class="block text-gray-700 font-medium mb-2">
                    ガチャ名 <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $gamegacha->name) }}"
                    placeholder="例：周年ピックアップガチャ"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- ガチャ種類（gacha_type: 1〜5） --}}
            <div class="mb-6">
                <label for="gacha_type" class="block text-gray-700 font-medium mb-2">
                    ガチャ種類 <span class="text-red-500">*</span>
                </label>
                <select name="gacha_type" id="gacha_type"
                    class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                    <option value="">選択してください</option>
                    @foreach ([
                            1 => '有償クリスタル',
                            2 => '無償クリスタル',
                            3 => '無償ガチャ',
                            4 => '広告ガチャ',
                            5 => 'チケットガチャ',
                        ] as $typeValue => $typeLabel)
                        <option value="{{ $typeValue }}" {{ (string) old('gacha_type', $gamegacha->gacha_type) === (string) $typeValue ? 'selected' : '' }}>
                            {{ $typeLabel }}
                        </option>
                    @endforeach
                </select>
                @error('gacha_type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- 各レアリティの排出数 --}}
            <div class="mb-6">
                <h2 class="text-lg font-bold text-gray-800 mb-3">レアリティ別 排出数</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- R --}}
                    <div>
                        <label for="rarity_R" class="block text-gray-700 font-medium mb-2">
                            R 排出数 <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0" name="rarity_R" id="rarity_R"
                            value="{{ old('rarity_R', $gamegacha->rarity_R) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        @error('rarity_R')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SR --}}
                    <div>
                        <label for="rarity_SR" class="block text-gray-700 font-medium mb-2">
                            SR 排出数 <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0" name="rarity_SR" id="rarity_SR"
                            value="{{ old('rarity_SR', $gamegacha->rarity_SR) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        @error('rarity_SR')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- SSR --}}
                    <div>
                        <label for="rarity_SSR" class="block text-gray-700 font-medium mb-2">
                            SSR 排出数 <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0" name="rarity_SSR" id="rarity_SSR"
                            value="{{ old('rarity_SSR', $gamegacha->rarity_SSR) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        @error('rarity_SSR')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- UR --}}
                    <div>
                        <label for="rarity_UR" class="block text-gray-700 font-medium mb-2">
                            UR 排出数 <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0" name="rarity_UR" id="rarity_UR"
                            value="{{ old('rarity_UR', $gamegacha->rarity_UR) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        @error('rarity_UR')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- LR --}}
                    <div>
                        <label for="rarity_LR" class="block text-gray-700 font-medium mb-2">
                            LR 排出数 <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0" name="rarity_LR" id="rarity_LR"
                            value="{{ old('rarity_LR', $gamegacha->rarity_LR) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        @error('rarity_LR')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- キャラクター --}}
                    <div class="sm:col-span-2">
                        <label for="rarity_character" class="block text-gray-700 font-medium mb-2">
                            キャラクター 排出数 <span class="text-red-500">*</span>
                        </label>
                        <input type="number" min="0" name="rarity_character" id="rarity_character"
                            value="{{ old('rarity_character', $gamegacha->rarity_character) }}"
                            class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:border-blue-500">
                        @error('rarity_character')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ボタン --}}
            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    更新
                </button>
                <a href="{{ route('gamegachas.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                    キャンセル
                </a>
            </div>
        </form>
    </div>
</x-app-layout>