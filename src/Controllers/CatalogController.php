<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Review;

class CatalogController extends Controller
{
    /**
     * Catalog listing
     */
    public function index(): void
    {
        $page = max(1, (int)$this->get('page', 1));
        $perPage = 12;
        
        $filters = [
            'category'  => $this->get('category'),
            'artisan'   => $this->get('artisan'),
            'price_min' => $this->get('price_min'),
            'price_max' => $this->get('price_max'),
            'search'    => $this->get('search'),
            'sort'      => $this->get('sort', 'newest'),
        ];
        
        $products = Product::getCatalog($filters, $page, $perPage);
        $categories = Category::getAllWithCounts();
        
        // Get current category for breadcrumbs
        $currentCategory = null;
        if (!empty($filters['category'])) {
            $currentCategory = Category::find((int)$filters['category']);
        }
        
        $this->view('catalog/index', [
            'title'           => $currentCategory ? $currentCategory['name'] : 'Каталог',
            'products'        => $products,
            'categories'      => $categories,
            'filters'         => $filters,
            'currentCategory' => $currentCategory,
        ]);
    }
    
    /**
     * Product detail page
     */
    public function show(string $id): void
    {
        $product = Product::getWithDetails((int)$id);
        
        if (!$product || (!$product['is_visible'] && !\App\Core\Auth::isAdmin())) {
            http_response_code(404);
            $this->view('errors/404', ['layout' => 'layouts/main']);
            return;
        }
        
        // Get reviews
        $reviews = Review::getByProduct((int)$id, 1, 10);
        
        // Get related products
        $relatedProducts = Product::getRelated((int)$id, $product['category_id'], 4);
        
        $this->view('catalog/show', [
            'title'           => $product['name'],
            'product'         => $product,
            'reviews'         => $reviews,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
