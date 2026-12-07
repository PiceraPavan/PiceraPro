<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use Illuminate\Support\Str;
class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Wedding Photo Editing',
                'features' => ['Color grading', 'Skin retouching', 'Album-ready exports', 'Cinematic tones'],
                'description' => 'Professional wedding photo editing services.',
            ],
            [
                'title' => 'Real-Estate Photo Editing',
                'features' => ['Sky replacement', 'HDR blending', 'Perspective correction', 'Twilight conversions'],
                'description' => 'Make every property listing stand out.',
            ],
            [
                'title' => 'Product Photo Editing',
                'features' => ['Background removal', 'Shadow creation', 'Color correction', 'E-commerce ready'],
                'description' => 'High-converting product images.',
            ],
            [
                'title' => 'Jewellery Photo Editing',
                'features' => ['Sparkle enhancement', 'Reflection cleanup', 'Stone highlighting', 'Retouch'],
                'description' => 'Sparkling jewellery images every time.',
            ],
            [
                'title' => 'Photo Editing Services',
                'features' => ['Background removal', 'Color correction', 'Retouching and restoration', 'Image resizing and cropping', 'Photo manipulation and effects'],
                'description' => 'We provide expert photo editing services.',
            ],
            [
                'title' => 'Portrait Photo Editing',
                'features' => ['Blemish removal', 'Teeth whitening', 'Eye enhancement', 'Natural skin tones'],
                'description' => 'Flawless portraits with natural results.',
            ],
            [
                'title' => 'Photo Manipulation',
                'features' => ['Compositing', 'Object removal', 'Creative effects', 'Sky replacement'],
                'description' => 'Creative photo manipulations made easy.',
            ],
            [
                'title' => 'Photo Restoration',
                'features' => ['Scratch removal', 'Colorization', 'Damage repair', 'Resolution upscaling'],
                'description' => 'Bring old memories back to life.',
            ],
            [
                'title' => 'Newborn Photo Editing',
                'features' => ['Skin smoothing', 'Blemish removal', 'Soft color tones', 'Stray hair cleanup'],
                'description' => 'Gentle, natural newborn retouching.',
            ],
            [
                'title' => 'Body Photo Editing',
                'features' => ['Body reshaping', 'Skin retouching', 'Lighting adjustments', 'Natural contours'],
                'description' => 'Professional body & fitness editing.',
            ],
            [
                'title' => 'PhotoBook',
                'features' => ['Custom album layout', 'High-resolution enhancement', 'Thematic storytelling', 'Cover personalization'],
                'description' => 'We create stunning albums for your memories.',
            ],
            [
                'title' => 'Video Editing',
                'features' => ['Trimming and cutting', 'Color grading', 'Stabilization', 'Transitions & effects', 'Audio enhancement'],
                'description' => 'We edit and enhance your videos.',
            ],
        ];

        foreach ($services as $i => $data) {
            Service::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                array_merge($data, [
                    'slug' => Str::slug($data['title']),
                    'link' => '#',
                    'image' => null, // upload later from admin
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ])
            );
        }
    }
}