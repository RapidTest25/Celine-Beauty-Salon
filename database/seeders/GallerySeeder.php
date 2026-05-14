<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Hair Category
        Gallery::create([
            'title' => 'Dramatic Hair Color Transformation',
            'description' => 'Complete hair makeover from dark brown to platinum blonde with professional balayage technique. Hair was bleached carefully and toned to achieve the perfect shade.',
            'category' => 'Hair',
            'before_image' => null,
            'after_image' => null,
            'rating' => 5,
        ]);

        // Skincare Category
        Gallery::create([
            'title' => 'Acne Treatment Results',
            'description' => 'Professional acne treatment using deep cleansing facial and LED therapy. Visible improvement in skin texture and reduced inflammation.',
            'category' => 'Skincare',
            'before_image' => null,
            'after_image' => null,
            'rating' => 4,
        ]);

        // Nails Category
        Gallery::create([
            'title' => 'French Manicure Elegance',
            'description' => 'Classic French manicure with modern twist. Clean, elegant nails perfect for any occasion with long-lasting gel polish.',
            'category' => 'Nails',
            'before_image' => null,
            'after_image' => null,
            'rating' => 5,
        ]);

        // Beauty/Makeup Category
        Gallery::create([
            'title' => 'Bridal Makeup Transformation',
            'description' => 'Complete bridal makeup look with airbrush foundation, dramatic eyes, and long-lasting finish. Perfect for the wedding day.',
            'category' => 'Beauty',
            'before_image' => null,
            'after_image' => null,
            'rating' => 5,
        ]);

        // Eyebrow Category
        Gallery::create([
            'title' => 'Eyebrow Microblading',
            'description' => 'Semi-permanent eyebrow enhancement using microblading technique. Natural hair-stroke pattern for fuller, defined brows.',
            'category' => 'Eyebrows',
            'before_image' => null,
            'after_image' => null,
            'rating' => 5,
        ]);
    }
}
