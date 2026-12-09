<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function index(){
        Gate::authorize('access-admin');

        $stats = [
            'total_posts' => Post::count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'posts_per_category' =>Category::withCount(('posts'))->get(),
            
        ];
        return view('admin.dashboard',compact('stats'));
    }
}
