<?php

namespace App\Http\Controllers;

use App\Http\Requests\SocialgameRequest;
use App\Models\Socialgame;
use Illuminate\Http\Request;

class SocialgameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $socialgames = Socialgame::orderBy('created_at', 'desc')->get();
        return view('socialgames.index', compact('socialgames'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('socialgames.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SocialgameRequest $request)
    {
        Socialgame::create($request->validated());
        return redirect()->route('socialgames.index')
            ->with('success', 'ゲームが作成されました。');
    }

    /**
     * Display the specified resource.
     */
    public function show(Socialgame $socialgame)
    {
        $socialgame->load('gamegachas.gachaType');
        return view('socialgames.show', compact('socialgame'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Socialgame $socialgame)
    {
        return view('socialgames.edit', compact('socialgame'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(SocialgameRequest $request, Socialgame $socialgame)
    {
        $socialgame->update($request->validated());
        return redirect()->route('socialgames.index')
            ->with('success', 'ゲームが更新されました。');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Socialgame $socialgame)
    {
        if ($socialgame->gamegachas()->count() > 0) {
            return redirect()->route('socialgames.index')
                ->with('error', 'このゲームには関連するガチャが存在するため、削除できません。');
        }
        $socialgame->delete();
        return redirect()->route('socialgames.index')
            ->with('success', 'ゲームが削除されました。');
    }
}
