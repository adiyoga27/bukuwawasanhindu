<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\CategoryArticle;
use App\Models\Product;
use App\Models\Quote;
use App\Models\Testimoni;
use App\Models\Website;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name', 'ASC')->get();
        $books = Product::with('category')->where('is_active', true)->orderBy('id', 'DESC')->take(8)->get();
        $featuredBooks = $books->take(3);
        $articles = Article::with('category')->where('is_published', true)->orderBy('id', 'DESC')->take(6)->get();
        $quotes = Quote::active()->ordered()->take(10)->get();
        $testimonies = Testimoni::latest()->take(6)->get();
        $stats = [
            'books' => Product::where('is_active', true)->count(),
            'categories' => $categories->count(),
            'articles' => Article::where('is_published', true)->count(),
        ];
        $configs = Website::first();

        return view('contents.guest.home', compact(
            'categories', 'books', 'featuredBooks', 'articles', 'configs', 'quotes', 'testimonies', 'stats'
        ));
    }

    public function contact(){
        $configs = Website::first();
         return view('contents.guest.contact', compact('configs'));
    }
      public function about(){
        $configs = Website::first();
         return view('contents.guest.about', compact('configs'));
    }
     public function howToPurchase(){
        $configs = Website::first();
         return view('contents.guest.how-to-purchase', compact('configs'));
    }public function testimoni(){
        $configs = Website::first();
        $testimonies = Testimoni::latest('id')->paginate(9);
        $stats = [
            'total' => Testimoni::count(),
            'avg' => round((float) Testimoni::avg('rating'), 1),
        ];

        return view('contents.guest.testimoni', compact('configs', 'testimonies', 'stats'));
    }
    public function faq()
    {
        $configs = Website::first();
        $groups = \App\Models\Faq::groups();

        return view('contents.guest.faq', compact('configs', 'groups'));
    }
    public function articles(){
        $articles = Article::paginate(10);
        $categories = CategoryArticle::get();
        $configs = Website::first();
         return view('contents.guest.articles', compact('articles','configs','categories'));
    }

    public function articlesDetail(Request $request, $slug){
        $configs = Website::first();
        $article = Article::where('slug', $slug)->first();
        $relatedArticles = Article::paginate(10);
        return view('contents.guest.article-detail', compact('article','relatedArticles','configs'));
    }

    
}
