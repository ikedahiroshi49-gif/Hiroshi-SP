<?php

namespace App\Http\Controllers;

use App\Http\Requests\GamegachaRequest;
use App\Http\Requests\GamegachaAddRequest;
use App\Models\Socialgame;
use App\Models\Gamegacha;
use Illuminate\Support\Facades\DB;

class GamegachaController extends Controller
{
    /**　　ユーザー認証   */
    private function authorizeOwner(Gamegacha $gamegacha): void
    {
        if ($gamegacha->user_id !== auth()->id()) {
            abort(403);
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gamegachas = auth()->user()->gamegachas()
            ->with('socialgame')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('gamegachas.index', compact('gamegachas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $socialgames = Socialgame::orderBy('name')->get();

        return view('gamegachas.create', compact('socialgames'));
    }

    /** ガチャ追加フォームに表示 */
    public function addForm(Gamegacha $gamegacha)
    {
        $this->authorizeOwner($gamegacha);
        $gamegacha->load('socialgame');
        return view('gamegachas.add', compact('gamegacha'));
    }

    /** 入力された値を現在の排出数に加算 */
    public function add(GamegachaAddRequest $request, Gamegacha $gamegacha)
    {
        $this->authorizeOwner($gamegacha);
        $validated = $request->validated();

        $columns = [
            'rarity_R',
            'rarity_SR',
            'rarity_SSR',
            'rarity_UR',
            'rarity_LR',
            'rarity_character',
        ];

        DB::transaction(function () use ($gamegacha, $validated, $columns) {
            foreach ($columns as $column) {
                $addValue = (int) 
                    ($validated[$column] ?? 0);
                if ($addValue > 0) {
                    $gamegacha->increment($column, $addValue);
                }
            }
        });

        return redirect()->route('gamegachas.show', $gamegacha->id)
            ->with('success', '排出数が追加されました。');
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(GamegachaRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();
        Gamegacha::create($validated);
        return redirect()->route('gamegachas.index')
            ->with('success', 'ガチャが作成されました。');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gamegacha $gamegacha)
    {
        $this->authorizeOwner($gamegacha);
        $gamegacha->load('socialgame', 'officalGachaRates');
        $latestOfficialRate = $gamegacha->officalGachaRates->sortByDesc('id')->first();
        return view('gamegachas.show', compact('gamegacha', 'latestOfficialRate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gamegacha $gamegacha)
    {
        $this->authorizeOwner($gamegacha);
        $socialgames = Socialgame::orderBy('name')->get();
        return view('gamegachas.edit', compact('gamegacha', 'socialgames'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GamegachaRequest $request, Gamegacha $gamegacha)
    {
        $this->authorizeOwner($gamegacha);

        $gamegacha->update($request->validated());
        return redirect()->route('gamegachas.index')
            ->with('success', 'ガチャが更新されました。');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gamegacha $gamegacha)
    {
        $this->authorizeOwner($gamegacha);
        $gamegacha->delete();
        return redirect()->route('gamegachas.index')
            ->with('success', 'ガチャが削除されました。');
    }
}
