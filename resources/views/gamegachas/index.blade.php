<x-app-layout>
    <x-slot name="title">ガチャ確率</x-slot>

    <div class="space-y-6">
        {{-- ユーザーガチャ確率カード --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            {{-- ヘッダー --}}
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">ガチャ確率</h1>
                <a href="{{ route('gamegachas.create') }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    新規登録
                </a>
            </div>

            {{-- ガチャリスト --}}
            @forelse($gamegachas as $gamegacha)
                <div class="border-b border-gray-200 py-4 last:border-b-0">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3">
                        <div class="min-w-0">
                            <h2 class="text-lg font-semibold">
                                <a href="{{ route('gamegachas.show', $gamegacha) }}"
                                    class="text-gray-800 hover:text-blue-500">
                                    {{ $gamegacha->title }}
                                </a>
                            </h2>
                            <p class="text-gray-800 text-base sm:text-lg font-semibold mt-1 break-words">
                                ガチャタイトル: {{ $gamegacha->name ?? '未分類' }}
                            </p>
                        </div>

                        {{-- 操作ボタン（詳細・編集・削除） --}}
                        <div class="flex items-center space-x-2 shrink-0">
                            <a href="{{ route('gamegachas.show', $gamegacha) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                詳細
                            </a>
                            <a href="{{ route('gamegachas.edit', $gamegacha) }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm">
                                編集
                            </a>
                            <form action="{{ route('gamegachas.destroy', $gamegacha) }}" method="POST"
                                onsubmit="return confirm('「{{ $gamegacha->name ?? 'このガチャ' }}」を削除しますか？');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                    削除
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-500 py-8">
                    ガチャがありません。「新規登録」ボタンからガチャを追加してください。
                </p>
            @endforelse
        </div>

        {{-- 公式ガチャ確率セクション --}}
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center gap-3 mb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">公式ガチャ確率</h2>
                    <p class="text-sm text-gray-500 mt-1">公式に公開されている排出確率・基準値</p>
                </div>
                <a href="{{ Route::has('official-gachas.create') ? route('official-gachas.create') : route('gamegachas.create', ['type' => 'official']) }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded shrink-0">
                    公式ガチャ確率登録
                </a>
            </div>

            @if (isset($officialGachas) && count($officialGachas) > 0)
                <div class="divide-y divide-gray-200">
                    @foreach ($officialGachas as $official)
                        <div class="py-3 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $official->name }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">
                                    ソーシャルゲーム: {{ $official->socialgame->name ?? '未分類' }}
                                </p>
                            </div>
                            <div class="text-sm text-gray-700">
                                SSR: {{ $official->rarity_SSR ?? 0 }}% / UR: {{ $official->rarity_UR ?? 0 }}%
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-center text-gray-500 py-6">
                    公式ガチャ確率データはまだ登録されていません。
                </p>
            @endif
        </div>
    </div>
</x-app-layout>