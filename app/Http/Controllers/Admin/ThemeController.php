<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Theme;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        $themes = Theme::latest()->paginate(10);
        return view('admin.themes.index', compact('themes'));
    }

    public function create()
    {
        return view('admin.themes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'primary_color' => 'required|string|max:7',
            'secondary_color' => 'required|string|max:7',
            'font_family' => 'required|string|max:100',
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_premium'] = $request->boolean('is_premium');
        $validated['is_active'] = $request->boolean('is_active');

        Theme::create($validated);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Tema berhasil dibuat.');
    }

    public function show(Theme $theme)
    {
        return view('admin.themes.show', compact('theme'));
    }

    public function edit(Theme $theme)
    {
        return view('admin.themes.edit', compact('theme'));
    }

    public function update(Request $request, Theme $theme)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'primary_color' => 'required|string|max:7',
            'secondary_color' => 'required|string|max:7',
            'font_family' => 'required|string|max:100',
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
        ]);

        $validated['is_premium'] = $request->boolean('is_premium');
        $validated['is_active'] = $request->boolean('is_active');

        $theme->update($validated);

        return redirect()->route('admin.themes.index')
            ->with('success', 'Tema berhasil diperbarui.');
    }

    public function destroy(Theme $theme)
    {
        abort_if($theme->invitations()->exists(), 409, 'Tema masih digunakan oleh undangan.');
        $theme->delete();
        return redirect()->route('admin.themes.index')
            ->with('success', 'Tema berhasil dihapus.');
    }
}
