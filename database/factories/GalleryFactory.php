<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['Hair', 'Skincare', 'Nails', 'Beauty', 'Eyebrows', 'Eyelashes'];
        $category = $this->faker->randomElement($categories);
        
        $titles = [
            'Hair' => [
                'Hair Color Transformation',
                'Modern Haircut Style',
                'Wedding Hair Updo',
                'Curly Hair Treatment',
                'Hair Highlights',
                'Bob Cut Makeover'
            ],
            'Skincare' => [
                'Facial Treatment Results',
                'Acne Treatment Success',
                'Anti-Aging Facial',
                'Hydrating Skin Treatment',
                'Brightening Facial',
                'Deep Cleansing Facial'
            ],
            'Nails' => [
                'French Manicure Design',
                'Nail Art Creation',
                'Gel Polish Application',
                'Ombre Nail Design',
                'Crystal Nail Art',
                'Classic Nail Polish'
            ],
            'Beauty' => [
                'Bridal Makeup Look',
                'Evening Glam Makeup',
                'Natural Makeup Style',
                'Dramatic Eye Makeup',
                'Contouring Technique',
                'Bold Lip Color'
            ],
            'Eyebrows' => [
                'Eyebrow Microblading',
                'Brow Lamination',
                'Eyebrow Shaping',
                'Brow Tinting',
                'Perfect Arch Creation',
                'Natural Brow Enhancement'
            ],
            'Eyelashes' => [
                'Eyelash Extensions',
                'Lash Lift Treatment',
                'Volume Lashes',
                'Natural Lash Enhancement',
                'Dramatic Lash Look',
                'Classic Lash Set'
            ]
        ];

        $descriptions = [
            'Hair' => [
                'Complete hair transformation with professional coloring and cutting techniques.',
                'Modern hairstyle that combines elegance with contemporary trends.',
                'Stunning hair makeover that enhances natural beauty and style.',
                'Professional hair treatment with long-lasting beautiful results.'
            ],
            'Skincare' => [
                'Professional skincare treatment for healthier, glowing skin.',
                'Advanced facial therapy that addresses specific skin concerns.',
                'Rejuvenating treatment that improves skin texture and appearance.',
                'Expert skincare solution for radiant and youthful complexion.'
            ],
            'Nails' => [
                'Beautiful nail design created with premium products and techniques.',
                'Artistic nail enhancement that showcases creativity and skill.',
                'Professional manicure with stunning and durable finish.',
                'Elegant nail art that complements personal style perfectly.'
            ],
            'Beauty' => [
                'Professional makeup application for special occasions and events.',
                'Expert beauty enhancement that highlights natural features.',
                'Flawless makeup look created with high-quality cosmetics.',
                'Stunning beauty transformation for any memorable moment.'
            ],
            'Eyebrows' => [
                'Professional eyebrow enhancement for perfectly shaped brows.',
                'Expert brow treatment that creates natural and defined look.',
                'Precision eyebrow styling that frames the face beautifully.',
                'Advanced brow technique for long-lasting perfect shape.'
            ],
            'Eyelashes' => [
                'Professional eyelash enhancement for dramatic eye appeal.',
                'Expert lash treatment that creates stunning eye definition.',
                'Beautiful lash extension for naturally gorgeous eyes.',
                'Professional lash styling for enhanced eye beauty.'
            ]
        ];

        return [
            'title' => $this->faker->randomElement($titles[$category]),
            'description' => $this->faker->randomElement($descriptions[$category]),
            'category' => $category,
            'before_image' => null, // Will be set when actual images are uploaded
            'after_image' => null,  // Will be set when actual images are uploaded
            'rating' => $this->faker->numberBetween(3, 5),
        ];
    }
}
