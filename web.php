<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\NewsController;
use App\Models\News;
use App\Models\Category;

// home page
Route::get('/', function () {
    $featuredNews = News::with(['category', 'user'])
                       ->where('is_published', true)
                       ->latest()
                       ->take(5)
                       ->get();
    return view('home', compact('featuredNews'));
})->name('home');

// detail berita publik
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('news.show');

// detail kategori publik
Route::get('/category/{category:slug}', function (Category $category) {
    $news = News::with(['user'])
                ->where('category_id', $category->id)
                ->where('is_published', true)
                ->latest()
                ->paginate(12);
    return view('category', compact('category', 'news'));
})->name('category.show');


Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        $stats = [
            'total_news' => News::count(),
            'published_news' => Schema::hasColumn('news', 'is_published') 
                ? News::where('is_published', true)->count() 
                : News::count(),
            'total_categories' => Category::count(),
            'total_views' => Schema::hasColumn('news', 'views') 
                ? News::sum('views') 
                : 0
        ];
        return view('admin.dashboard', compact('stats'));
    })->name('dashboard');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::resource('categories', CategoryController::class);
    Route::resource('news', NewsController::class); 
    Route::patch('/news/{news}/toggle-publish', [NewsController::class, 'togglePublish'])
         ->name('news.toggle-publish');
});

Route::post('/logout', function () {
    return redirect('/')->with('success', 'Anda telah logout');
})->name('logout');