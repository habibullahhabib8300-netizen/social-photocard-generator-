<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(): View
    {
        return view('admin.assets.index', ['assets' => Asset::latest()->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.assets.form', ['asset' => new Asset]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:50'],
            'file' => ['required', 'file', 'max:10240'],
        ]);
        $data['file_path'] = $request->file('file')->store('assets', 'public');
        unset($data['file']);
        Asset::create($data);

        return redirect()->route('admin.assets.index')->with('success', 'Asset created.');
    }

    public function edit(Asset $asset): View
    {
        return view('admin.assets.form', ['asset' => $asset]);
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:50'],
            'file' => ['nullable', 'file', 'max:10240'],
        ]);
        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($asset->file_path);
            $data['file_path'] = $request->file('file')->store('assets', 'public');
        }
        unset($data['file']);
        $asset->update($data);

        return redirect()->route('admin.assets.index')->with('success', 'Asset updated.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        Storage::disk('public')->delete($asset->file_path);
        $asset->delete();

        return back()->with('success', 'Asset deleted.');
    }
}
