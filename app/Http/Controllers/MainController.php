<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;

class MainController extends Controller
{
    /** Page d'accueil */
    public function index()
    {
        $articles = Post::with(['category', 'user'])->withCount('comments')->recents(3)->get();
        $categories = Category::take(5)->get();
        
        $chiffres = [
            'total_posts' => Post::count(),
            'total_categories' => Category::count(),
            'total_comments' => Comment::count(),
        ];

        return view('public.index', [
            'articles' => $articles,
            'categories' => $categories,
            'stats' => $chiffres
        ]);
    }

    /** Liste des articles */
    public function articles()
    {
        $articles = Post::with(['category', 'user'])->withCount('comments')->recents(10)->get();
        $categories = Category::withCount('posts')->get();
        
        return view('public.articles', [
            'articles' => $articles,
            'categories' => $categories,
            'totalArticles' => Post::count(),
            'totalCategories' => Category::count()
        ]);
    }

    /** Détail d'un article */
    public function article(string $slug)
    {
        return view('public.article', ['slug' => $slug]);
    }

    /** Liste des catégories */
    public function categories()
    {
        $listeCategories = Category::withCount('posts')->get();
        return view('public.categories', ['categories' => $listeCategories]);
    }

    /** Page À propos */
    public function about()
    {
        $equipe = \App\Models\User::withCount('posts')->get();
        $donneesStats = [
            'posts' => Post::count(),
            'users' => \App\Models\User::count(),
            'comments' => Comment::count(),
        ];
        
        return view('public.about', [
            'users' => $equipe,
            'stats' => $donneesStats
        ]);
    }
}
