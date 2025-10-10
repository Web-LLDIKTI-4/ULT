<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SelectDataController extends Controller
{
    /**
     * Get users data for select component
     */
    public function getUsers(Request $request)
    {
        $search = $request->get('search', '');
        
        // Mock data - ganti dengan query database yang sesuai
        $users = [
            ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com'],
            ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com'],
            ['id' => 3, 'name' => 'Mike Johnson', 'email' => 'mike@example.com'],
            ['id' => 4, 'name' => 'Sarah Wilson', 'email' => 'sarah@example.com'],
            ['id' => 5, 'name' => 'David Brown', 'email' => 'david@example.com'],
            ['id' => 6, 'name' => 'Lisa Davis', 'email' => 'lisa@example.com'],
            ['id' => 7, 'name' => 'Robert Miller', 'email' => 'robert@example.com'],
            ['id' => 8, 'name' => 'Emily Anderson', 'email' => 'emily@example.com'],
            ['id' => 9, 'name' => 'Chris Taylor', 'email' => 'chris@example.com'],
            ['id' => 10, 'name' => 'Amanda White', 'email' => 'amanda@example.com'],
        ];
        
        // Filter berdasarkan search
        if (!empty($search)) {
            $users = array_filter($users, function($user) use ($search) {
                return stripos($user['name'], $search) !== false || 
                       stripos($user['email'], $search) !== false;
            });
        }
        
        // Format data untuk select component
        $formattedUsers = array_map(function($user) {
            return [
                'id' => $user['id'],
                'text' => $user['name'] . ' (' . $user['email'] . ')'
            ];
        }, $users);
        
        return response()->json(array_values($formattedUsers));
    }
    
    /**
     * Get categories data for select component
     */
    public function getCategories(Request $request)
    {
        $search = $request->get('search', '');
        
        // Example with database query (uncomment jika sudah ada model)
        /*
        $query = Category::query();
        
        if (!empty($search)) {
            $query->where('name', 'like', '%' . $search . '%');
        }
        
        $categories = $query->get()->map(function($category) {
            return [
                'id' => $category->id,
                'text' => $category->name
            ];
        });
        
        return response()->json($categories);
        */
        
        // Mock data
        $categories = [
            ['id' => 1, 'text' => 'Teknologi'],
            ['id' => 2, 'text' => 'Pendidikan'],
            ['id' => 3, 'text' => 'Kesehatan'],
            ['id' => 4, 'text' => 'Bisnis'],
            ['id' => 5, 'text' => 'Olahraga'],
            ['id' => 6, 'text' => 'Seni & Budaya'],
            ['id' => 7, 'text' => 'Makanan'],
            ['id' => 8, 'text' => 'Travel'],
            ['id' => 9, 'text' => 'Fashion'],
            ['id' => 10, 'text' => 'Gaming'],
        ];
        
        if (!empty($search)) {
            $categories = array_filter($categories, function($category) use ($search) {
                return stripos($category['text'], $search) !== false;
            });
        }
        
        return response()->json(array_values($categories));
    }
    
    /**
     * Get dynamic data based on model
     */
    public function getDynamicData(Request $request)
    {
        $model = $request->get('model');
        $search = $request->get('search', '');
        $valueField = $request->get('value_field', 'id');
        $textField = $request->get('text_field', 'name');
        
        // Validasi model yang diizinkan
        $allowedModels = [
            'users' => \App\Models\User::class,
            'roles' => \App\Models\Role::class,
            // Tambahkan model lain sesuai kebutuhan
        ];
        
        if (!isset($allowedModels[$model])) {
            return response()->json(['error' => 'Model not allowed'], 400);
        }
        
        $modelClass = $allowedModels[$model];
        $query = $modelClass::query();
        
        // Filter berdasarkan search
        if (!empty($search)) {
            $query->where($textField, 'like', '%' . $search . '%');
        }
        
        $data = $query->get()->map(function($item) use ($valueField, $textField) {
            return [
                'id' => $item->$valueField,
                'text' => $item->$textField
            ];
        });
        
        return response()->json($data);
    }
}
