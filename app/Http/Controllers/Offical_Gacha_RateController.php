<?php

namespace App\Http\Controllers;
use App\Http\Requests\Offical_Gacha_RateRequest;
use App\Models\Socialgame;
use App\Models\Gamegacha;
use App\Models\Offical_Gacha_Rate;

class Offical_Gacha_RateController extends Controller
{
    /**　　ユーザー認証   */
    private function authorizeOwner(Offical_Gacha_Rate $offical_gacha_rate): void
    {
        if ($offical_gacha_rate->user_id !== auth()->id()) {
            abort(403);
        }
    }
    /**
     * 公式ガチャ確率作成フォーム表示
     */
    public function create(Gamegacha $gamegacha)
    {
        if ($gamegacha->user_id !== auth()->id()) {
            abort(403);
        }
        $socialgames = Socialgame::orderBy('name')->get();
        $gamegachas = Gamegacha::with('socialgame')
            ->orderBy('name')
            ->orderByDesc('id')
            ->get();

        return view('offical_game_rates.create', compact('gamegacha', 'socialgames', 'gamegachas'));
    }

    /**
     * 公式ガチャ確率新規作成
     */
    public function store(Offical_Gacha_RateRequest $request, Gamegacha $gamegacha)
    {
        if ($gamegacha->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validated();
        $validated['user_id'] = auth()->id();
        $validated['gamegacha_id'] = $gamegacha->id;
        $validated['offical_name'] = $validated['offical_name'] ?? $gamegacha->name;

        $rate = Offical_Gacha_Rate::create($validated);

        return redirect()->route('gamegachas.show', $rate->gamegacha_id)
            ->with('success', '公式ガチャ確率を作成しました。');
    }
    /**
     * 公式ガチャ確率編集を表示
     */
    public function edit(Offical_Gacha_Rate $offical_gacha_rate)
    {
        $this->authorizeOwner($offical_gacha_rate);
        $socialgames = Socialgame::orderBy('name')->get();
        $gamegachas = Gamegacha::with('socialgame')
            ->orderBy('name')
            ->orderByDesc('id')
            ->get();
        return view('offical_gacha_rates.edit', compact('offical_gacha_rate', 'socialgames', 'gamegachas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Offical_Gacha_RateRequest $request, Offical_Gacha_Rate $offical_gacha_rate)
    {
        $this->authorizeOwner($offical_gacha_rate);
        $offical_gacha_rate->update($request->validated());

        return redirect()->route('gamegachas.show', $offical_gacha_rate->gamegacha_id)
            ->with('success', '公式ガチャ確率を更新しました。');
    }

    /**
     * 公式ガチャ確率を削除
     */
    public function destroy(Offical_Gacha_Rate $offical_gacha_rate)
    {
        $this->authorizeOwner($offical_gacha_rate);
        $gamegachaId = $offical_gacha_rate->gamegacha_id;
        $offical_gacha_rate->delete();
        return redirect()->route('gamegachas.show', $gamegachaId)
            ->with('success', '公式ガチャ確率を削除しました。');
    }
}
