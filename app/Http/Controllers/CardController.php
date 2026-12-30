<?php

namespace App\Http\Controllers;

use App\Models\GeneratedCard;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CardController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'template_id' => ['required', 'exists:templates,id'],
            'photo_path' => ['required', 'string'],
            'output' => ['required', 'file', 'mimes:png', 'max:10240'],
            'customizations' => ['required', 'json'],
        ]);
        $output = $request->file('output')->store('outputs', 'public');
        $card = GeneratedCard::create([
            'user_id' => auth()->id(),
            'template_id' => $request->integer('template_id'),
            'photo_path' => $request->string('photo_path')->toString(),
            'output_path' => $output,
            'customizations' => json_decode($request->input('customizations'), true),
        ]);

        return redirect()->route('cards.download', $card);
    }

    public function download(GeneratedCard $card): StreamedResponse
    {
        return Storage::disk('public')->download($card->output_path, 'photocard-'.$card->id.'.png');
    }
}
