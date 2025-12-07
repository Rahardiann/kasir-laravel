<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function index() {
        $menus = Menu::where('user_id', Auth::id())->get();
        return view('menu.index', compact('menus'));
    }

    public function create() {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string',
            'price'     => 'required|numeric',
            'description' => 'nullable|string',
            'category'  => 'required|in:food,drink',
        ]);

        Menu::create([
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
            'category'    => $request->category,
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil ditambahkan');
    }

    public function edit(Menu $menu) {
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name'      => 'required|string',
            'price'     => 'required|numeric',
            'description' => 'nullable|string',
            'category'  => 'required|in:food,drink',
        ]);

        $menu->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
            'category'    => $request->category,
        ]);

        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil diperbarui');
    }

    public function destroy(Menu $menu) {
        $menu->delete();
        return redirect()->route('menu.index')
            ->with('success', 'Menu berhasil dihapus');
    }
}
