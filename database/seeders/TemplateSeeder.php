<?php

namespace Database\Seeders;

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $destination = storage_path('app/public/templates');
        if (! is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        foreach ([
            'Sunset Frame' => 'templates/sunset-frame.svg',
            'Modern Border' => 'templates/modern-border.svg',
            'Gold Celebration' => 'templates/gold-celebration.svg',
        ] as $name => $path) {
            copy(public_path($path), storage_path('app/public/'.$path));
            Template::updateOrCreate(['name' => $name], ['image_path' => $path, 'active' => true]);
        }
    }
}
