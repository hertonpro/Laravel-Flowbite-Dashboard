<?php

use App\Http\Controllers\Admin\AwardController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\RealizationController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ReportsController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SolutionController as AdminSolutionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\SolutionController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::view('/', 'public.home')->name('home')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/', [WebController::class, 'home'])->name('home')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/infra', [WebController::class, 'infra'])->name('infra')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/networks', [WebController::class, 'networks'])->name('networks')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/phone', [WebController::class, 'phone'])->name('phone')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/security', [WebController::class, 'security'])->name('security')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/cloud', [WebController::class, 'cloud'])->name('cloud')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/development', [WebController::class, 'development'])->name('development')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/a-propos', [WebController::class, 'about'])->name('about')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/communaute', [WebController::class, 'community'])->name('community')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/contact', [WebController::class, 'contact'])->name('contact');
Route::get('/realizations', [WebController::class, 'realizations'])->name('realizations')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/realizations/{slug}', [WebController::class, 'showRealization'])->name('realizations.show')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/blog', [WebController::class, 'blog'])->name('blog.index')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/blog/{slug}', [WebController::class, 'showBlog'])->name('blog.show')->middleware(\App\Http\Middleware\TrackPageViews::class);

// SEO
Route::get('/sitemap.xml', [WebController::class, 'sitemap'])->name('sitemap');

// Solutions
Route::get('/nos-solutions', [WebController::class, 'solutions'])->name('solutions.index')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);
Route::get('/solutions/smart-mining', [SolutionController::class, 'smartMining'])->name('solutions.smart-mining')->middleware('web')->middleware(\App\Http\Middleware\TrackPageViews::class);

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin|super-admin|manager'])
    ->group(function () {
        Route::redirect('/', '/admin/dashboard');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::prefix('users')
            ->name('users.')
            ->middleware(['permission:view users', 'role:admin|super-admin'])
            ->group(function () {
                Route::get('/', [UserController::class, 'index'])->name('index');

                Route::middleware(['permission:create users'])->group(function () {
                    Route::get('/create', [UserController::class, 'create'])->name('create');
                    Route::post('/', [UserController::class, 'store'])->name('store');
                });

                Route::middleware(['permission:edit users'])->group(function () {
                    Route::get('/{user}/edit', [UserController::class, 'edit'])->name('edit');
                    Route::put('/{user}', [UserController::class, 'update'])->name('update');
                });

                Route::middleware(['permission:delete users'])->group(function () {
                    Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
                });
            });

        Route::prefix('permissions')
            ->name('permissions.')
            ->middleware(['permission:edit users', 'role:admin|super-admin'])
            ->group(function () {
                Route::get('/', [PermissionController::class, 'index'])->name('index');
                Route::post('/roles', [PermissionController::class, 'storeRole'])->name('roles.store');
                Route::put('/roles/{role}', [PermissionController::class, 'updateRole'])->name('roles.update');
                Route::delete('/roles/{role}', [PermissionController::class, 'destroyRole'])->name('roles.destroy');
                Route::put('/users/{user}/roles', [PermissionController::class, 'updateUserRoles'])->name('users.update');
            });

        Route::prefix('blogs')
            ->name('blogs.')
            ->middleware(['permission:view blogs'])
            ->group(function () {
                Route::get('/', [BlogController::class, 'index'])->name('index');

                Route::middleware(['permission:create blogs'])->group(function () {
                    Route::get('/create', [BlogController::class, 'create'])->name('create');
                    Route::post('/', [BlogController::class, 'store'])->name('store');
                    Route::post('/upload-image', [BlogController::class, 'uploadImage'])->name('upload-image');
                });

                Route::middleware(['permission:edit blogs'])->group(function () {
                    Route::get('/{blog}/edit', [BlogController::class, 'edit'])->name('edit');
                    Route::put('/{blog}', [BlogController::class, 'update'])->name('update');
                    Route::post('/upload-image', [BlogController::class, 'uploadImage'])->name('upload-image');
                });

                Route::middleware(['permission:delete blogs'])->group(function () {
                    Route::delete('/{blog}', [BlogController::class, 'destroy'])->name('destroy');
                });
            });

        Route::prefix('solutions')
            ->name('solutions.')
            ->middleware(['permission:view solutions'])
            ->group(function () {
                Route::get('/', [AdminSolutionController::class, 'index'])->name('index');

                Route::middleware(['permission:create solutions'])->group(function () {
                    Route::get('/create', [AdminSolutionController::class, 'create'])->name('create');
                    Route::post('/', [AdminSolutionController::class, 'store'])->name('store');
                });

                Route::middleware(['permission:edit solutions'])->group(function () {
                    Route::get('/{solution}/edit', [AdminSolutionController::class, 'edit'])->name('edit');
                    Route::put('/{solution}', [AdminSolutionController::class, 'update'])->name('update');
                });

                Route::middleware(['permission:delete solutions'])->group(function () {
                    Route::delete('/{solution}', [AdminSolutionController::class, 'destroy'])->name('destroy');
                });
            });

        Route::prefix('realizations')
            ->name('realizations.')
            ->middleware(['permission:view realizations'])
            ->group(function () {
                Route::get('/', [RealizationController::class, 'index'])->name('index');
                Route::get('/create', [RealizationController::class, 'create'])->name('create')->middleware('permission:create realizations');
                Route::post('/', [RealizationController::class, 'store'])->name('store')->middleware('permission:create realizations');
                Route::get('/{realization}/edit', [RealizationController::class, 'edit'])->name('edit')->middleware('permission:edit realizations');
                Route::put('/{realization}', [RealizationController::class, 'update'])->name('update')->middleware('permission:edit realizations');
                Route::delete('/{realization}', [RealizationController::class, 'destroy'])->name('destroy')->middleware('permission:delete realizations');
            });

        Route::prefix('awards')
            ->name('awards.')
            ->middleware(['permission:view awards'])
            ->group(function () {
                Route::get('/', [AwardController::class, 'index'])->name('index');
                Route::get('/create', [AwardController::class, 'create'])->name('create')->middleware('permission:create awards');
                Route::post('/', [AwardController::class, 'store'])->name('store')->middleware('permission:create awards');
                Route::get('/{award}/edit', [AwardController::class, 'edit'])->name('edit')->middleware('permission:edit awards');
                Route::put('/{award}', [AwardController::class, 'update'])->name('update')->middleware('permission:edit awards');
                Route::delete('/{award}', [AwardController::class, 'destroy'])->name('destroy')->middleware('permission:delete awards');
            });

        Route::prefix('contacts')
            ->name('contacts.')
            ->group(function () {
                Route::get('/', [\App\Http\Controllers\Admin\ContactController::class, 'index'])->name('index');
                Route::patch('/read-all', [\App\Http\Controllers\Admin\ContactController::class, 'markAllAsRead'])->name('markAllAsRead');
                Route::get('/{contact}', [\App\Http\Controllers\Admin\ContactController::class, 'show'])->name('show');
                Route::patch('/{contact}/read', [\App\Http\Controllers\Admin\ContactController::class, 'markAsRead'])->name('markAsRead');
                Route::delete('/{contact}', [\App\Http\Controllers\Admin\ContactController::class, 'destroy'])->name('destroy');
            });

        Route::prefix('reports')
            ->name('reports.')
            ->middleware(['permission:view reports'])
            ->group(function () {
                Route::get('/', [ReportsController::class, 'index'])->name('index');
                Route::get('/traffic', [ReportsController::class, 'traffic'])->name('traffic');
                Route::get('/users', [ReportsController::class, 'users'])->name('users');
                Route::get('/content', [ReportsController::class, 'content'])->name('content');
                Route::post('/export', [ReportsController::class, 'export'])->name('export');
            });

        Route::prefix('settings')
            ->name('settings.')
            ->middleware(['permission:view settings'])
            ->group(function () {
                Route::get('/', [SettingController::class, 'index'])->name('index');
                Route::get('/profile', [SettingController::class, 'profile'])->name('profile');
                Route::post('/profile', [SettingController::class, 'updateProfile'])->name('profile.update');
                Route::get('/password', [SettingController::class, 'password'])->name('password');
                Route::post('/password', [SettingController::class, 'updatePassword'])->name('password.update');
                Route::get('/appearance', [SettingController::class, 'appearance'])->name('appearance');
                Route::post('/appearance', [SettingController::class, 'updateAppearance'])->name('appearance.update');
            });
    });

require __DIR__ . '/auth.php';
