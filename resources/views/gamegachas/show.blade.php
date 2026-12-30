<x-app-layout>
    <x-slot name="title">ガチャ確率 詳細</x-slot>

    @php
        $gachaTypeLabels = [
            1 => '有償クリスタル',
            2 => '無償クリスタル',
            3 => '無償ガチャ',
            4 => '広告ガチャ',
            5 => 'チケットガチャ',
        ];

        $rarities = [
            'R' => (int) ($gamegacha->rarity_R ?? 0),
            'SR' => (int) ($gamegacha->rarity_SR ?? 0),
            'SSR' => (int) ($gamegacha->rarity_SSR ?? 0),
            'UR' => (int) ($gamegacha->rarity_UR ?? 0),
            'LR' => (int) ($gamegacha->rarity_LR ?? 0),
            'キャラクター' => (int) ($gamegacha->rarity_character ?? 0),
        ];

        $officialColumns = [
            'R' => 'offical_rarity_R',
            'SR' => 'offical_rarity_SR',
            'SSR' => 'offical_rarity_SSR',
            'UR' => 'offical_rarity_UR',
            'LR' => 'offical_rarity_LR',
            'キャラクター' => 'offical_rarity_character',
        ];

        $totalCount = array_sum($rarities);
        $latestOfficialRate = $gamegacha->officalGachaRates->sortByDesc('id')->first();
    @endphp

    <div class="bg-white rounded-lg shadow-md p-6">
        {{-- ヘッダー --}}
        <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
            <div>
                <p class="text-sm text-gray-500">
                    ソーシャルゲーム: {{ $gamegacha->socialgame->name ?? '未分類' }}
                </p>
                <h1 class="text-2xl font-bold text-gray-800 mt-1">
                    {{ $gamegacha->name }}
                </h1>
            </div>

            <div class="flex items-center space-x-2">
                <a href="{{ route('gamegachas.addForm', $gamegacha->id) }}"
                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                    追加
                </a>
                <a href="{{ route('gamegachas.edit', $gamegacha) }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                    編集
                </a>
                <a href="{{ route('gamegachas.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm">
                    一覧へ戻る
                </a>
            </div>
        </div>

        {{-- 公式ガチャ確率ボタン --}}
        <div class="mb-6 flex flex-col items-start gap-2">
            <a href="{{ route('gamegachas.offical_gacha_rates.create', $gamegacha) }}"
                class="inline-flex items-center bg-indigo-500 hover:bg-indigo-600 text-white font-medium px-4 py-2 rounded">
                公式ガチャ確率新規登録
            </a>

            @if ($latestOfficialRate)
                <a href="{{ route('offical_gacha_rates.edit', $latestOfficialRate) }}"
                    class="inline-flex items-center bg-blue-500 hover:bg-blue-600 text-white font-medium px-4 py-2 rounded text-sm">
                    公式ガチャ確率編集
                </a>

                <form action="{{ route('offical_gacha_rates.destroy', $latestOfficialRate) }}" method="POST"
                    onsubmit="return confirm('この公式ガチャ確率を削除しますか？');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center bg-red-500 hover:bg-red-600 text-white font-medium px-4 py-2 rounded text-sm">
                        公式ガチャ確率削除
                    </button>
                </form>
            @endif
        </div>

        {{-- 基本情報 --}}
        <div class="border-t border-b border-gray-200 py-4 mb-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <p class="text-xs text-gray-500">ガチャ種類</p>
                <p class="text-base font-semibold text-gray-800 mt-1">
                    {{ $gachaTypeLabels[$gamegacha->gacha_type] ?? '未設定' }}
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-500">総排出数</p>
                <p class="text-base font-semibold text-gray-800 mt-1">
                    {{ number_format($totalCount) }} 回
                </p>
            </div>
            <div>
                <p class="text-xs text-gray-500">登録日</p>
                <p class="text-base font-semibold text-gray-800 mt-1">
                    {{ $gamegacha->created_at?->format('Y-m-d H:i') }}
                </p>
            </div>
        </div>

        {{-- レアリティ別 排出数・割合 --}}
        <div class="mb-6">
            <h2 class="text-lg font-bold text-gray-800 mb-3">レアリティ別 排出数・排出率</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($rarities as $label => $count)
                    @php
                        $percentage = $totalCount > 0 ? round(($count / $totalCount) * 100, 2) : 0;
                        $officialCol = $officialColumns[$label] ?? null;
                        $officialVal = $officialCol ? optional($latestOfficialRate)->{$officialCol} : null;
                    @endphp
                    <div
                        class="border border-gray-200 rounded-lg p-4 bg-gray-50 flex flex-col items-center justify-center text-center min-h-[120px]">
                        <span class="text-lg sm:text-xl font-extrabold text-gray-700">{{ $label }}</span>

                        <p class="text-2xl font-bold text-gray-900 mt-2">
                            {{ number_format($count) }} <span class="text-sm font-normal text-gray-600">回</span>
                        </p>

                        <div class="flex items-center justify-center gap-1.5 text-base sm:text-lg whitespace-nowrap mt-1">
                            <span class="font-semibold text-indigo-600">
                                公式 {{ $officialVal !== null ? number_format((float) $officialVal, 2) . '%' : '-' }}
                            </span>
                            <span class="text-gray-400">/</span>
                            <span class="font-bold text-blue-600">
                                {{ number_format($percentage, 2) }}%
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- 削除フォーム --}}
        <div class="flex justify-end pt-4 border-t border-gray-200">
            <form action="{{ route('gamegachas.destroy', $gamegacha) }}" method="POST"
                onsubmit="return confirm('このガチャデータを削除しますか？');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded text-sm">
                    削除
                </button>
            </form>
        </div>
    </div>
</x-app-layout>