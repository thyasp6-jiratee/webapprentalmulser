<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::paginate(10);
        return view('admin.games.index', compact('games'));
    }

    public function create()
    {
        return view('admin.games.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price_per_week' => 'required|numeric|min:0',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'download_link' => 'required|url',
            'itchio_link' => 'required|url',
            'github_link' => 'required|url',
            'stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('cover_image')) {
            $path = $request->file('cover_image')->store('game-covers', 'public');
            $validated['cover_image'] = $path;
        }

        $validated['is_active'] = $request->has('is_active');

        Game::create($validated);

        return redirect()->route('admin.games.index')
            ->with('success', 'Game berhasil ditambahkan');
    }

    public function edit(Game $game)
    {
        return view('admin.games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price_per_week' => 'required|numeric|min:0',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'download_link' => 'required|url',
            'itchio_link' => 'required|url',
            'github_link' => 'required|url',
            'stock' => 'required|integer|min:0',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($game->cover_image) {
                Storage::disk('public')->delete($game->cover_image);
            }
            $path = $request->file('cover_image')->store('game-covers', 'public');
            $validated['cover_image'] = $path;
        }

        $validated['is_active'] = $request->has('is_active');

        $game->update($validated);

        return redirect()->route('admin.games.index')
            ->with('success', 'Game berhasil diupdate');
    }

    public function destroy(Game $game)
    {
        if ($game->cover_image) {
            Storage::disk('public')->delete($game->cover_image);
        }
        $game->delete();

        return redirect()->route('admin.games.index')
            ->with('success', 'Game berhasil dihapus');
    }
}