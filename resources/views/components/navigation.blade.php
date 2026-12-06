<nav class="bg-gray-800 shadow-lg">
    <div class="container mx-auto px-4 max-w-4xl">
        <div class="flex justify-between items-center py-4">
            {{-- ロゴ --}}
            <a href="{{ route('socialgames.index') }}"
                class="text-white text-xl font-bold hover:text-gray-300 whitespace-nowrap">
                📋 ソーシャルゲーム関連アプリ
            </a>

            {{-- ナビゲーションリンク --}}
            <div class="flex items-center space-x-4 text-sm">
                @auth
                <a href="{{ route('socialgames.index') }}" class="text-gray-300 hover:text-white whitespace-nowrap">
                    カテゴリー
                </a>
                <span class="text-gray-300 whitespace-nowrap">
                    {{ auth()->user()->name }}さん
                </span>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-300 hover:text-white whitespace-nowrap">
                        ログアウト
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}" class="text-gray-300 hover:text-white whitespace-nowrap">
                    ログイン
                </a>
                <a href="{{ route('register') }}" class="text-gray-300 hover:text-white whitespace-nowrap">
                    新規登録
                </a>
                @endauth
            </div>
        </div>
    </div>
</nav>