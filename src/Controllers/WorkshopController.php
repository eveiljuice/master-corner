<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Validator;
use App\Core\FileUploader;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;

class WorkshopController extends Controller
{
    public function __construct()
    {
        Auth::requireArtisan();
    }
    
    /**
     * Dashboard
     */
    public function index(): void
    {
        $stats = Order::getArtisanStats(Auth::id());
        $recentOrders = Order::getByArtisan(Auth::id(), 1, 5);
        $productsCount = Product::count('artisan_id = ?', [Auth::id()]);
        
        $this->view('workshop/index', [
            'title'         => 'Моя мастерская',
            'stats'         => $stats,
            'recentOrders'  => $recentOrders['items'],
            'productsCount' => $productsCount,
            'layout'        => 'layouts/main',
        ]);
    }
    
    /**
     * Products list
     */
    public function products(): void
    {
        $products = Product::getByArtisan(Auth::id(), null, true);
        
        $this->view('workshop/products/index', [
            'title'    => 'Мои товары',
            'products' => $products,
            'layout'   => 'layouts/main',
        ]);
    }
    
    /**
     * Create product form
     */
    public function create(): void
    {
        $categories = Category::all('sort_order ASC');
        
        $this->view('workshop/products/form', [
            'title'      => 'Добавить товар',
            'categories' => $categories,
            'product'    => null,
            'layout'     => 'layouts/main',
        ]);
    }
    
    /**
     * Store product
     */
    public function store(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $data = $this->post();
        
        $validator = Validator::make($data)
            ->required('name', 'Введите название товара')
            ->maxLength('name', 255, 'Название слишком длинное')
            ->required('category_id', 'Выберите категорию')
            ->required('price', 'Введите цену')
            ->numeric('price', 'Цена должна быть числом')
            ->min('price', 1, 'Минимальная цена: 1 ₽')
            ->required('quantity', 'Введите количество')
            ->numeric('quantity', 'Количество должно быть числом')
            ->min('quantity', 0, 'Количество не может быть отрицательным')
            ->required('description', 'Введите описание');
        
        if ($validator->fails()) {
            $this->withErrors($validator->errors(), $data);
            $this->redirect('/workshop/products/add');
            return;
        }
        
        // Create product
        $productId = Product::createProduct([
            'artisan_id'  => Auth::id(),
            'category_id' => (int)$data['category_id'],
            'name'        => $data['name'],
            'description' => $data['description'],
            'price'       => (float)$data['price'],
            'quantity'    => (int)$data['quantity'],
            'material'    => $data['material'] ?? null,
            'dimensions'  => $data['dimensions'] ?? null,
            'weight'      => $data['weight'] ?? null,
        ]);
        
        if (!$productId) {
            Session::flash('error', 'Ошибка при создании товара');
            $this->redirect('/workshop/products/add');
            return;
        }
        
        // Upload images
        if (!empty($_FILES['images']) && $_FILES['images']['error'][0] !== UPLOAD_ERR_NO_FILE) {
            $uploader = new FileUploader();
            $images = $uploader->uploadMultiple($_FILES['images'], 'products');
            
            foreach ($images as $i => $path) {
                Product::addImage($productId, $path, $i === 0, $i);
            }
        }
        
        Session::flash('success', 'Товар успешно добавлен');
        $this->redirect('/workshop/products');
    }
    
    /**
     * Edit product form
     */
    public function edit(string $id): void
    {
        $product = Product::find((int)$id);
        
        if (!$product || $product['artisan_id'] != Auth::id()) {
            Session::flash('error', 'Товар не найден');
            $this->redirect('/workshop/products');
            return;
        }
        
        $product['images'] = Product::getImages((int)$id);
        $categories = Category::all('sort_order ASC');
        
        $this->view('workshop/products/form', [
            'title'      => 'Редактировать товар',
            'categories' => $categories,
            'product'    => $product,
            'layout'     => 'layouts/main',
        ]);
    }
    
    /**
     * Update product
     */
    public function update(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $product = Product::find((int)$id);
        
        if (!$product || $product['artisan_id'] != Auth::id()) {
            Session::flash('error', 'Товар не найден');
            $this->redirect('/workshop/products');
            return;
        }
        
        $data = $this->post();
        
        $validator = Validator::make($data)
            ->required('name', 'Введите название товара')
            ->maxLength('name', 255, 'Название слишком длинное')
            ->required('category_id', 'Выберите категорию')
            ->required('price', 'Введите цену')
            ->numeric('price', 'Цена должна быть числом')
            ->min('price', 1, 'Минимальная цена: 1 ₽')
            ->required('quantity', 'Введите количество')
            ->numeric('quantity', 'Количество должно быть числом')
            ->min('quantity', 0, 'Количество не может быть отрицательным')
            ->required('description', 'Введите описание');
        
        if ($validator->fails()) {
            $this->withErrors($validator->errors(), $data);
            $this->redirect('/workshop/products/' . $id . '/edit');
            return;
        }
        
        // Update product
        Product::update((int)$id, [
            'category_id' => (int)$data['category_id'],
            'name'        => $data['name'],
            'slug'        => slugify($data['name']),
            'description' => $data['description'],
            'price'       => (float)$data['price'],
            'quantity'    => (int)$data['quantity'],
            'material'    => $data['material'] ?? null,
            'dimensions'  => $data['dimensions'] ?? null,
            'weight'      => $data['weight'] ?? null,
        ]);
        
        // Upload new images
        if (!empty($_FILES['images']) && $_FILES['images']['error'][0] !== UPLOAD_ERR_NO_FILE) {
            $uploader = new FileUploader();
            $images = $uploader->uploadMultiple($_FILES['images'], 'products');
            
            $existingCount = count(Product::getImages((int)$id));
            foreach ($images as $i => $path) {
                Product::addImage((int)$id, $path, $existingCount === 0 && $i === 0, $existingCount + $i);
            }
        }
        
        // Delete images if requested
        if (!empty($data['delete_images'])) {
            $uploader = new FileUploader();
            foreach ($data['delete_images'] as $imageId) {
                $image = \App\Core\Database::fetch('SELECT * FROM product_images WHERE id = ? AND product_id = ?', [$imageId, $id]);
                if ($image) {
                    $uploader->delete($image['file_path']);
                    Product::deleteImage((int)$imageId);
                }
            }
        }
        
        Session::flash('success', 'Товар успешно обновлён');
        $this->redirect('/workshop/products');
    }
    
    /**
     * Delete product
     */
    public function delete(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $product = Product::find((int)$id);
        
        if (!$product || $product['artisan_id'] != Auth::id()) {
            Session::flash('error', 'Товар не найден');
            $this->redirect('/workshop/products');
            return;
        }
        
        // Delete images
        $images = Product::getImages((int)$id);
        $uploader = new FileUploader();
        foreach ($images as $image) {
            $uploader->delete($image['file_path']);
        }
        
        Product::delete((int)$id);
        
        Session::flash('success', 'Товар удалён');
        $this->redirect('/workshop/products');
    }
    
    /**
     * Orders list
     */
    public function orders(): void
    {
        $page = max(1, (int)$this->get('page', 1));
        $status = $this->get('status', '');
        
        $orders = Order::getByArtisan(Auth::id(), $page, 10, $status);
        
        $this->view('workshop/orders/index', [
            'title'         => 'Заказы',
            'orders'        => $orders,
            'currentStatus' => $status,
            'layout'        => 'layouts/main',
        ]);
    }
    
    /**
     * Order details
     */
    public function orderShow(string $id): void
    {
        $order = Order::getWithItems((int)$id);
        
        if (!$order) {
            Session::flash('error', 'Заказ не найден');
            $this->redirect('/workshop/orders');
            return;
        }
        
        // Filter to only artisan's items
        $artisanItems = Order::getItemsForArtisan((int)$id, Auth::id());
        
        if (empty($artisanItems)) {
            Session::flash('error', 'У вас нет товаров в этом заказе');
            $this->redirect('/workshop/orders');
            return;
        }
        
        $order['artisan_items'] = $artisanItems;
        
        $this->view('workshop/orders/show', [
            'title'  => 'Заказ #' . $order['id'],
            'order'  => $order,
            'layout' => 'layouts/main',
        ]);
    }
    
    /**
     * Update order item status
     */
    public function updateStatus(string $id): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $itemId = (int)$this->post('item_id');
        $status = $this->post('status');
        
        if (Order::updateItemStatus($itemId, Auth::id(), $status)) {
            Session::flash('success', 'Статус обновлён');
        } else {
            Session::flash('error', 'Ошибка при обновлении статуса');
        }
        
        $this->redirect('/workshop/orders/' . $id);
    }
    
    /**
     * Reviews list
     */
    public function reviews(): void
    {
        $page = max(1, (int)$this->get('page', 1));
        $reviews = Review::getByArtisan(Auth::id(), $page);
        
        $this->view('workshop/reviews', [
            'title'   => 'Отзывы',
            'reviews' => $reviews,
            'layout'  => 'layouts/main',
        ]);
    }
    
    /**
     * Workshop profile form
     */
    public function profile(): void
    {
        $user = User::find(Auth::id());
        
        $this->view('workshop/profile', [
            'title'  => 'Профиль мастерской',
            'user'   => $user,
            'layout' => 'layouts/main',
        ]);
    }
    
    /**
     * Update workshop profile
     */
    public function updateProfile(): void
    {
        if (!$this->validateCsrf()) {
            return;
        }
        
        $data = $this->post();
        
        $validator = Validator::make($data)
            ->required('workshop_name', 'Введите название мастерской')
            ->maxLength('workshop_name', 255, 'Название слишком длинное');
        
        if ($validator->fails()) {
            $this->withErrors($validator->errors(), $data);
            $this->redirect('/workshop/profile');
            return;
        }
        
        $updateData = [
            'workshop_name'        => $data['workshop_name'],
            'workshop_description' => $data['workshop_description'] ?? null,
        ];
        
        // Handle avatar upload
        if (!empty($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploader = new FileUploader();
            $avatarPath = $uploader->upload($_FILES['avatar'], 'avatars');
            
            if ($avatarPath) {
                $user = User::find(Auth::id());
                if ($user['avatar_path']) {
                    $uploader->delete($user['avatar_path']);
                }
                $updateData['avatar_path'] = $avatarPath;
            }
        }
        
        User::update(Auth::id(), $updateData);
        Auth::refresh();
        
        Session::flash('success', 'Профиль мастерской обновлён');
        $this->redirect('/workshop/profile');
    }
}
