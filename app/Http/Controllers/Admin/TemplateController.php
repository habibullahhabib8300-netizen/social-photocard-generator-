<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function index(): View
    {
        return view('admin.templates.index', ['templates' => Template::latest()->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.templates.form', ['template' => new Template]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:10240'],
            'active' => ['nullable', 'boolean'],
        ]);
        $data['image_path'] = $request->file('image')->store('templates', 'public');
        $data['active'] = $request->boolean('active');
        unset($data['image']);
        Template::create($data);

        return redirect()->route('admin.templates.index')->with('success', 'Template created.');
    }

    public function edit(Template $template): View
    {
        return view('admin.templates.form', ['template' => $template]);
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:10240'],
            'active' => ['nullable', 'boolean'],
        ]);
        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($template->image_path);
            $data['image_path'] = $request->file('image')->store('templates', 'public');
        }
        $data['active'] = $request->boolean('active');
        unset($data['image']);
        $template->update($data);

        return redirect()->route('admin.templates.index')->with('success', 'Template updated.');
    }

    public function destroy(Template $template): RedirectResponse
    {
        Storage::disk('public')->delete($template->image_path);
        $template->delete();

        return back()->with('success', 'Template deleted.');
    }
}
