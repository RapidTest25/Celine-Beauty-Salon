<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Stylist;

class StylistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stylists = [
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@celinesalon.com',
                'phone' => '+1 234-567-8901',
                'specialty' => 'Hair Specialist',
                'bio' => 'Sarah has over 8 years of experience in hair styling and color treatments. She specializes in modern cuts and creative color techniques.',
                'experience_years' => 8,
                'rating' => 4.8,
                'active' => true,
                'available_services' => ['Hair Cut', 'Hair Color', 'Hair Styling', 'Hair Treatment']
            ],
            [
                'name' => 'Maria Rodriguez',
                'email' => 'maria.rodriguez@celinesalon.com',
                'phone' => '+1 234-567-8902',
                'specialty' => 'Skincare Expert',
                'bio' => 'Maria is a certified esthetician with 6 years of experience in facial treatments and skincare consultation.',
                'experience_years' => 6,
                'rating' => 4.9,
                'active' => true,
                'available_services' => ['Facial Treatment', 'Skin Analysis', 'Chemical Peel', 'Microdermabrasion']
            ],
            [
                'name' => 'Jessica Chen',
                'email' => 'jessica.chen@celinesalon.com',
                'phone' => '+1 234-567-8903',
                'specialty' => 'Nail Artist',
                'bio' => 'Jessica is a talented nail artist with 4 years of experience in nail art design and manicure services.',
                'experience_years' => 4,
                'rating' => 4.7,
                'active' => true,
                'available_services' => ['Manicure', 'Pedicure', 'Nail Art', 'Gel Polish']
            ],
            [
                'name' => 'Amanda Thompson',
                'email' => 'amanda.thompson@celinesalon.com',
                'phone' => '+1 234-567-8904',
                'specialty' => 'Makeup Artist',
                'bio' => 'Amanda specializes in bridal makeup and special event looks with 5 years of professional experience.',
                'experience_years' => 5,
                'rating' => 4.6,
                'active' => true,
                'available_services' => ['Bridal Makeup', 'Event Makeup', 'Makeup Consultation', 'Makeup Lessons']
            ],
            [
                'name' => 'Rachel Williams',
                'email' => 'rachel.williams@celinesalon.com',
                'phone' => '+1 234-567-8905',
                'specialty' => 'Beauty Consultant',
                'bio' => 'Rachel offers comprehensive beauty consultations and has 7 years of experience in the beauty industry.',
                'experience_years' => 7,
                'rating' => 4.5,
                'active' => true,
                'available_services' => ['Beauty Consultation', 'Style Advice', 'Product Recommendation', 'Color Analysis']
            ]
        ];

        foreach ($stylists as $stylist) {
            Stylist::create($stylist);
        }
    }
}
