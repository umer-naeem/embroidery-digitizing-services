<?php

namespace Database\Seeders;

use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'is_admin' => true,
        ]);

        User::factory()->create([
            'name' => 'Client User',
            'email' => 'client@example.com',
        ]);

        foreach (config('embroidery.services') as $slug => $meta) {
            Service::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $meta['name'],
                    'description' => $meta['summary'] ?? null,
                    'base_price' => $meta['price'] ?? 0,
                    'active' => true,
                ]
            );
        }

        PortfolioItem::query()->insert([
            [
                'title' => 'Corporate Logo Cleanup',
                'slug' => 'corporate-logo-cleanup',
                'category' => 'Logos',
                'before_image_label' => 'Low-res logo artwork',
                'after_image_label' => 'Clean embroidery-ready logo',
                'description' => 'A low-resolution business logo converted into a clean left chest embroidery file.',
                'is_featured' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Structured Cap Design',
                'slug' => 'structured-cap-design',
                'category' => 'Caps',
                'before_image_label' => 'Flat cap artwork',
                'after_image_label' => 'Cap frame optimized design',
                'description' => 'Cap embroidery file digitized with center-out sequencing for a structured front panel.',
                'is_featured' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tactical Patch Conversion',
                'slug' => 'tactical-patch-conversion',
                'category' => 'Patches',
                'before_image_label' => 'Patch concept art',
                'after_image_label' => 'Bordered patch stitch file',
                'description' => 'Artwork refined into a patch-friendly embroidery file with strong borders and clear detail hierarchy.',
                'is_featured' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => '3D Puff Streetwear Cap',
                'slug' => '3d-puff-streetwear-cap',
                'category' => '3D Puff',
                'before_image_label' => 'Bold foam lettering concept',
                'after_image_label' => 'Raised 3D puff cap result',
                'description' => 'Raised embroidery setup for bold lettering with foam-friendly satin coverage and clean edge control.',
                'is_featured' => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
