<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class DashboardController extends Controller
{
    /* Accueil du Dashboard */
    public function index()
    {
        $compteurs = [
            'posts' => Post::count(),
            'comments' => Comment::count(),
            'users' => User::count(),
            'categories' => Category::count(),
        ];
        
        $derniersArticles = Post::with(['category', 'user'])->recents(7)->get();

        return view('dashboard.index', [
            'stats' => $compteurs,
            'recentPosts' => $derniersArticles
        ]);
    }

    /* Gestion des articles */
    public function articles()
    {
        $listeArticles = Post::with(['category', 'user'])->recents(10)->get();
        return view('dashboard.articles', ['articles' => $listeArticles]);
    }

    /* Gestion des catégories */
    public function categories()
    {
        $toutesCategories = Category::withCount('posts')->get();
        return view('dashboard.categories', ['categories' => $toutesCategories]);
    }

    /* Gestion des utilisateurs */
    public function users()
    {
        $membres = User::all();
        return view('dashboard.users', ['users' => $membres]);
    }

    /* Gestion des commentaires */
    public function comments()
    {
        $tousCommentaires = Comment::with(['post', 'user'])->orderByDesc('id')->get();
        return view('dashboard.comments', ['comments' => $tousCommentaires]);
    }

    /* Réglages */
    public function settings()
    {
        return view('dashboard.settings');
    }
}
