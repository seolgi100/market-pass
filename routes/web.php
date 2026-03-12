<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\StampController;
use App\Http\Controllers\LanguageController;

use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\StoreController as AdminStoreController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\StoreProductController;
use App\Http\Controllers\admin\StampEventController;
use App\Http\Controllers\admin\MapController as AdminMapController;

/*
|--------------------------------------------------------------------------
| Public routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/store/{id}', [StoreController::class, 'show'])->name('store.show');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/map', [MapController::class, 'index'])->name('map');
Route::get('/stamp', [StampController::class, 'index'])->name('stamp');

Route::get('/stamp/claim', [StampController::class, 'claim'])
    ->name('stamp.claim')
    ->middleware('signed:relative');

Route::get('/language', [LanguageController::class, 'index'])->name('language');
Route::post('/language/set', [LanguageController::class, 'setLanguage'])->name('language.set');
Route::get('/language/pick', [LanguageController::class, 'pick'])->name('language.pick');
Route::post('/language/apply', [LanguageController::class, 'apply'])->name('language.apply');


/*
|--------------------------------------------------------------------------
| Admin auth (fixed account in .env)
|--------------------------------------------------------------------------
| .env:
| ADMIN_EMAIL=admin@market.com
| ADMIN_PASSWORD=1234
*/

Route::prefix('panel')->name('admin.')->group(function () {

    // 로그인 화면
    Route::get('/login', function () {
        return view('admin.auth.login');
    })->name('login');

    // 로그인 처리
    Route::post('/login', function (Request $request) {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if ($data['email'] !== $adminEmail || $data['password'] !== $adminPassword) {
            return back()
                ->withErrors(['email' => '이메일 또는 비밀번호가 올바르지 않습니다.'])
                ->withInput();
        }

        $request->session()->put('is_admin', true);
        $request->session()->put('admin_email', $adminEmail);

        return redirect()->route('admin.dashboard')->with('ok', '로그인됨');
    })->name('login.submit');

    // 로그아웃
    Route::post('/logout', function (Request $request) {
        $request->session()->forget(['is_admin', 'admin_email']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('ok', '로그아웃됨');
    })->name('logout');


    /*
    |--------------------------------------------------------------------------
    | Admin panel routes
    |--------------------------------------------------------------------------
    | ✅ 보호(로그인 체크)는 web.php에서 하지 말고,
    | ✅ admin 컨트롤러 공통 BaseController에서 처리할 것.
    */

    // ✅ /panel 들어가면: 로그인 돼있으면 대시보드, 아니면 로그인 페이지로
    Route::get('/', function (Request $request) {
        if ($request->session()->get('is_admin')) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('admin.login');
    })->name('root');

    // 대시보드는 그대로
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('stores', AdminStoreController::class);
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);

    Route::post('stores/{store}/products', [StoreProductController::class, 'store'])
        ->name('stores.products.store');
    Route::put('stores/{store}/products/{product}', [StoreProductController::class, 'update'])
        ->name('stores.products.update');
    Route::delete('stores/{store}/products/{product}', [StoreProductController::class, 'destroy'])
        ->name('stores.products.destroy');

    Route::post('stores/{store}/qr-link', [AdminStoreController::class, 'qrLink'])
        ->name('stores.qr_link');

    Route::get('stamp-event', [StampEventController::class, 'edit'])->name('stamp_event.edit');
    Route::put('stamp-event', [StampEventController::class, 'update'])->name('stamp_event.update');

    Route::get('map', [AdminMapController::class, 'index'])->name('map.index');
});
