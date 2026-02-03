<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Product;

class ArtisanController extends Controller
{
    /**
     * List all artisans
     */
    public function index(): void
    {
        $artisans = User::getArtisans();
        
        $this->view('artisans/index', [
            'title'    => 'Наши мастера',
            'artisans' => $artisans,
        ]);
    }
    
    /**
     * Show artisan profile
     */
    public function show(string $id): void
    {
        $artisan = User::getArtisanWithStats((int)$id);
        
        if (!$artisan) {
            http_response_code(404);
            $this->view('errors/404', ['layout' => 'layouts/main']);
            return;
        }
        
        // Get artisan's products
        $products = Product::getByArtisan((int)$id, 12);
        
        $this->view('artisans/show', [
            'title'    => $artisan['workshop_name'] ?: $artisan['full_name'],
            'artisan'  => $artisan,
            'products' => $products,
        ]);
    }
}
