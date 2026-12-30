<?php
namespace App\Http\Controllers;
use App\Services\ArticleService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ArticleService $articleServie
    )
    { }
    public function index(): View
    {
        $articles = $this->articleServie->listPublishedArticles();
        return view('home', compact('articles'));
    }
}