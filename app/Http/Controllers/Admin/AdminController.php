<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GeneratedCard;
use App\Models\Template;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'templateCount' => Template::count(),
            'userCount' => User::where('is_admin', false)->count(),
            'cardCount' => GeneratedCard::count(),
        ]);
    }

    public function cards(): View
    {
        return view('admin.cards', ['cards' => GeneratedCard::with(['user', 'template'])->latest()->paginate(20)]);
    }

    public function downloadCard(GeneratedCard $card): StreamedResponse
    {
        return Storage::disk('public')->download($card->output_path, 'photocard-'.$card->id.'.png');
    }
}
