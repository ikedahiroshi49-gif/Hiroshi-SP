<x-app-layout>
    <x-slot name="title">{{ $socialgame->name }}</x-slot>

    <div class="bg-white rounded-lg shadow-md p-6">
        {{-- ヘッダー --}}
        <div class="flex justify-between items-center gap-3 mb-6">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">{{ $socialgame->name }}</h1>
            <a href="{{ route('socialgames.index') }}"
                class="text-blue-500 hover:text-blue-600 whitespace-nowrap shrink-0">
                ← 一覧に戻る
            </a>
        </div>

        {{-- ソーシャルゲーム情報 --}}
        <div class="space-y-4">
            <div>
                <span class="text-gray-500 text-sm">ゲーム名</span>
                <p class="text-gray-800">{{ $socialgame->name }}</p>
            </div>

            <div>
                <span class="text-gray-500 text-sm">登録日</span>
                <p class="text-gray-800">{{ $socialgame->created_at?->format('Y年m月d日') ?? '-' }}</p>
            </div>
        </div>

        {{-- アクションボタン --}}
        <div class="flex flex-wrap gap-3 mt-8 pt-6 border-t border-gray-200">
            <a href="{{ route('gamegachas.index') }}"
                class="bg-indigo-500 hover:bg-indigo-600 text-white px-4 py-2 rounded whitespace-nowrap">
                ゲームガチャ一覧
            </a>
            <a href="{{ route('socialgames.edit', $socialgame) }}"
                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded whitespace-nowrap">
                編集
            </a>
            <form action="{{ route('socialgames.destroy', $socialgame) }}" method="POST"
                onsubmit="return confirm('本当に削除しますか？');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded whitespace-nowrap">
                    削除
                </button>
            </form>
        </div>
    </div>
</x-app-layout>