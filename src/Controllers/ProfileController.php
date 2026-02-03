<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Validator;
use App\Core\FileUploader;
use App\Models\User;
use App\Models\Order;

class ProfileController extends Controller
{
    /**
     * Show profile
     */
    public function index(): void
    {
        Auth::requireAuth();
        
        $user = User::find(Auth::id());
        $recentOrders = Order::getByBuyer(Auth::id(), 1, 5);
        
        $this->view('profile/index', [
            'title'        => 'Мой профиль',
            'user'         => $user,
            'recentOrders' => $recentOrders['items'],
        ]);
    }
    
    /**
     * Edit profile form
     */
    public function edit(): void
    {
        Auth::requireAuth();
        
        $user = User::find(Auth::id());
        
        $this->view('profile/edit', [
            'title' => 'Редактирование профиля',
            'user'  => $user,
        ]);
    }
    
    /**
     * Update profile
     */
    public function update(): void
    {
        Auth::requireAuth();
        
        if (!$this->validateCsrf()) {
            return;
        }
        
        $data = $this->post();
        $user = User::find(Auth::id());
        
        $validator = Validator::make($data)
            ->required('full_name', 'Введите ФИО')
            ->minLength('full_name', 2, 'ФИО должно быть минимум 2 символа')
            ->required('email', 'Введите email')
            ->email('email');
        
        // Check unique email (except current user)
        if (!empty($data['email']) && $data['email'] !== $user['email']) {
            if (User::exists('email', $data['email'], Auth::id())) {
                $validator->addError('email', 'Этот email уже используется');
            }
        }
        
        // Validate new password if provided
        if (!empty($data['new_password'])) {
            $validator->minLength('new_password', 6, 'Новый пароль должен быть минимум 6 символов');
            
            if (!User::verifyPassword($user, $data['current_password'] ?? '')) {
                $validator->addError('current_password', 'Неверный текущий пароль');
            }
        }
        
        if ($validator->fails()) {
            $this->withErrors($validator->errors(), $data);
            $this->redirect('/profile/edit');
            return;
        }
        
        $updateData = [
            'full_name' => $data['full_name'],
            'email'     => $data['email'],
        ];
        
        // Handle avatar upload
        if (!empty($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploader = new FileUploader();
            $avatarPath = $uploader->upload($_FILES['avatar'], 'avatars');
            
            if ($avatarPath) {
                // Delete old avatar if exists
                if ($user['avatar_path']) {
                    $uploader->delete($user['avatar_path']);
                }
                $updateData['avatar_path'] = $avatarPath;
            }
        }
        
        // Update user
        User::update(Auth::id(), $updateData);
        
        // Update password if provided
        if (!empty($data['new_password'])) {
            User::updatePassword(Auth::id(), $data['new_password']);
        }
        
        // Refresh auth data
        Auth::refresh();
        
        Session::flash('success', 'Профиль успешно обновлён');
        $this->redirect('/profile');
    }
}
