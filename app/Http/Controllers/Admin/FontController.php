<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Font;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FontController extends Controller
{
    public function index(): View
    {
        return view('admin.fonts.index', ['fonts' => Font::latest()->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.fonts.form', ['font' => new Font]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'family' => ['required', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
        ]);
        $data['active'] = $request->boolean('active');
        Font::create($data);

        return redirect()->route('admin.fonts.index')->with('success', 'Font created.');
    }

    public function edit(Font $font): View
    {
        return view('admin.fonts.form', ['font' => $font]);
    }

    public function update(Request $request, Font $font): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'family' => ['required', 'string', 'max:255'],
            'active' => ['nullable', 'boolean'],
        ]);
        $data['active'] = $request->boolean('active');
        $font->update($data);

        return redirect()->route('admin.fonts.index')->with('success', 'Font updated.');
    }

    public function destroy(Font $font): RedirectResponse
    {
        $font->delete();

        return back()->with('success', 'Font deleted.');
    }
}
