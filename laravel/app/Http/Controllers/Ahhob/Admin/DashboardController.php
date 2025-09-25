<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends AhhobController
{
    public function index(): View
    {
        $stats = [
            "total_posts" => Post::count(),
            "published_posts" => Post::where("status", "published")->count(),
            "draft_posts" => Post::where("status", "draft")->count(),
            "total_categories" => Category::count(),
            "total_tags" => Tag::count(),
            "total_users" => User::count(),
        ];

        $recentPosts = Post::with(["category", "author"])
            ->latest("created_at")
            ->limit(5)
            ->get();

        $popularCategories = Category::withCount("posts")
            ->having("posts_count", ">", 0)
            ->orderBy("posts_count", "desc")
            ->limit(5)
            ->get();

        return view("admin.dashboard", compact(
            "stats",
            "recentPosts",
            "popularCategories"
        ));
    }
}
