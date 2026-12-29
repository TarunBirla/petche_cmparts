<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController as FrontProductController;
use App\Http\Controllers\Frontend\RequestController as FrontRequestController;
use App\Http\Controllers\Frontend\PageController as FrontPageController;
use App\Http\Controllers\Frontend\BlogController as FrontBlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ManufacturerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SubCategoryController;
use App\Http\Controllers\Admin\PdfController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\RequestController as AdminRequestController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\ExcelImportController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| One-Time Setup Route (Creates blogs table & upload directories)
|--------------------------------------------------------------------------
*/
Route::get('/setup-blogs-table', function () {
    $created = false;
    $addedColumns = [];

    if (!Schema::hasTable('blogs')) {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('image')->nullable();
            $table->longText('description');
            $table->string('meta_title')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('geo_region')->nullable();
            $table->string('geo_placename')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        $created = true;
    } else {
        Schema::table('blogs', function (Blueprint $table) use (&$addedColumns) {
            if (!Schema::hasColumn('blogs', 'meta_title')) {
                $table->string('meta_title')->nullable()->after('description');
                $addedColumns[] = 'meta_title';
            }
            if (!Schema::hasColumn('blogs', 'meta_keywords')) {
                $table->text('meta_keywords')->nullable()->after('meta_title');
                $addedColumns[] = 'meta_keywords';
            }
            if (!Schema::hasColumn('blogs', 'geo_region')) {
                $table->string('geo_region')->nullable()->after('meta_keywords');
                $addedColumns[] = 'geo_region';
            }
            if (!Schema::hasColumn('blogs', 'geo_placename')) {
                $table->string('geo_placename')->nullable()->after('geo_region');
                $addedColumns[] = 'geo_placename';
            }
            if (!Schema::hasColumn('blogs', 'meta_description')) {
                $table->text('meta_description')->nullable()->after('geo_placename');
                $addedColumns[] = 'meta_description';
            }
        });
    }

    foreach ([public_path('uploads/blogs'), public_path('uploads/blogs/content')] as $dir) {
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
    }

    if ($created) {
        $title = 'Blogs Table Created Successfully!';
        $message = 'The <code>blogs</code> table (including SEO, ARO &amp; GEO columns) and upload directories have been created.';
    } elseif (!empty($addedColumns)) {
        $title = 'Blogs Table Updated Successfully!';
        $message = 'Added missing columns to <code>blogs</code> table: <code>' . implode('</code>, <code>', $addedColumns) . '</code>.';
    } else {
        $title = 'Blogs Table Already Up To Date!';
        $message = 'No changes needed — the <code>blogs</code> table and all SEO, ARO &amp; GEO columns already exist.';
    }

    return response("
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Blogs Setup</title>
            <script src='https://cdn.tailwindcss.com'></script>
        </head>
        <body class='bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-6'>
            <div class='max-w-lg w-full bg-slate-800 rounded-2xl border border-slate-700 p-8 text-center shadow-2xl'>
                <h1 class='text-2xl font-extrabold text-emerald-400 mb-3'>{$title}</h1>
                <p class='text-sm text-slate-300 mb-6'>{$message}</p>
                <div class='flex flex-col sm:flex-row gap-3 justify-center'>
                    <a href='" . route('admin.blogs.index') . "' class='bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold px-5 py-3 rounded-xl transition'>Go to Admin Blogs</a>
                    <a href='" . route('blogs.index') . "' class='bg-slate-700 hover:bg-slate-600 text-white text-xs font-bold px-5 py-3 rounded-xl transition'>View Frontend Blogs</a>
                </div>
            </div>
        </body>
        </html>
    ", 200, ['Content-Type' => 'text/html']);
})->name('setup.blogs.table');

/*
|--------------------------------------------------------------------------
| Import Route (Excel Import from storage/app/imports/products.xlsx)
|--------------------------------------------------------------------------
*/
Route::get('/import-excel-products', [ExcelImportController::class, 'import'])->name('import.excel.products');
Route::get('/admin/import-excel-products', [ExcelImportController::class, 'import'])->name('admin.import.excel.products');

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/categories', [HomeController::class, 'categories'])->name('categories.index');
Route::get('/manufacturers', [HomeController::class, 'manufacturers'])->name('manufacturers.index');
Route::get('/products', [FrontProductController::class, 'index'])->name('products.index');
Route::get('/product/{slug}', [FrontProductController::class, 'show'])->name('products.show');
Route::get('/blogs', [FrontBlogController::class, 'index'])->name('blogs.index');
Route::get('/blog/{slug}', [FrontBlogController::class, 'show'])->name('blogs.show');
Route::get('/api/subcategories', [FrontProductController::class, 'getSubcategories'])->name('api.subcategories');
Route::post('/request/submit', [FrontRequestController::class, 'store'])->name('request.submit');

// Frontend CMS & Contact Pages
Route::get('/about-us', fn() => app(FrontPageController::class)->show('about-us'))->name('about-us');
Route::get('/delivery', fn() => app(FrontPageController::class)->show('delivery'))->name('delivery');
Route::get('/delivery-and-returns', fn() => app(FrontPageController::class)->show('delivery-and-returns'))->name('delivery-and-returns');
Route::get('/terms-and-conditions', fn() => app(FrontPageController::class)->show('terms-and-conditions'))->name('terms-and-conditions');
Route::get('/contact-us', [FrontPageController::class, 'showContact'])->name('contact');
Route::post('/contact-us', [FrontPageController::class, 'submitContact'])->name('contact.submit');
Route::get('/page/{slug}', [FrontPageController::class, 'show'])->name('page.show');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes (Protected by Auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    
    // Modules
    Route::resource('users', AdminUserController::class);
    Route::resource('manufacturers', ManufacturerController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('subcategories', SubCategoryController::class);
    Route::resource('pdfs', PdfController::class);
    Route::resource('products', AdminProductController::class);
    Route::delete('products/{product}/delete-image', [AdminProductController::class, 'deleteImage'])->name('products.delete-image');
    Route::resource('pages', AdminPageController::class);
    Route::post('blogs/upload-image', [AdminBlogController::class, 'uploadImage'])->name('blogs.upload-image');
    Route::resource('blogs', AdminBlogController::class);
    Route::resource('contact-messages', AdminContactMessageController::class)->only(['index', 'show', 'destroy']);
    Route::get('ajax/subcategories/{categoryId}', [AdminProductController::class, 'getSubcategories'])->name('products.subcategories');
    
    // Requests
    Route::get('requests', [AdminRequestController::class, 'index'])->name('requests.index');
    Route::get('requests/{productRequest}', [AdminRequestController::class, 'show'])->name('requests.show');
    Route::patch('requests/{productRequest}/status', [AdminRequestController::class, 'updateStatus'])->name('requests.update-status');
    Route::delete('requests/{productRequest}', [AdminRequestController::class, 'destroy'])->name('requests.destroy');
});
