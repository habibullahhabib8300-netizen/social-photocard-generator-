<?php

namespace App\Http\Controllers;

use App\Models\Font;
use App\Models\Asset;
use App\Models\Template;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GeneratorController extends Controller
{
    public function index(): View
    {
        return view('home', ['templates' => Template::where('active', true)->latest()->get()]);
    }

    public function show(Template $template): View
    {
        abort_unless($template->active, 404);

        return view('generator', [
            'template' => $template,
            'fonts' => Font::where('active', true)->get(),
            'assets' => Asset::latest()->get(),
        ]);
    }

    public function uploadPhoto(Request $request): JsonResponse
    {
        $request->validate(['photo' => ['required', 'image', 'max:10240']]);
        $path = $request->file('photo')->store('photos', 'public');

        return response()->json(['path' => $path, 'url' => asset('storage/'.$path)]);
    }
}
