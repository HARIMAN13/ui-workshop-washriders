<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\KurirTransactionController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\PasswordResetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — WashRiders
|--------------------------------------------------------------------------
*/

// ========================
// PUBLIC
// ========================

Route::get('/', function () {
    $articles = \App\Models\Article::published()->latest()->take(3)->get();
    return view('welcome', compact('articles'));
})->name('home');

// Halaman Edukasi / Sales Page
Route::get('/info-mitra', function () {
    return view('info-mitra');
})->name('info.mitra');

Route::get('/info-kurir', function () {
    return view('info-kurir');
})->name('info.kurir');

// Artikel / Blog (Public)
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// Detail Layanan (Public)
Route::get('/semua-layanan', function () {
    $services = \App\Models\Service::orderBy('id', 'asc')->get();
    return view('semua-layanan', compact('services'));
})->name('services.index');

Route::get('/layanan/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Auth (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Webhook (no CSRF)
Route::post('/webhook/payment', [PaymentWebhookController::class, 'handleSettlement'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('webhook.payment');

// ========================
// PROTECTED
// ========================

Route::middleware('auth')->group(function () {

    // --- CUSTOMER ---
    Route::get('/dashboard', [DashboardController::class, 'customer'])->name('dashboard');
    Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/remove/{id}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/update', [App\Http\Controllers\CartController::class, 'updateCart'])->name('cart.update');
    Route::get('/checkout', [App\Http\Controllers\CartController::class, 'checkoutView'])->name('checkout');
    Route::post('/checkout/process', [App\Http\Controllers\CartController::class, 'checkout'])->name('checkout.process');
    Route::get('/pesanan', [DashboardController::class, 'pesanan'])->name('pesanan');
    Route::get('/droppoint', function () { return view('dashboard.droppoint'); })->name('droppoint');
    Route::get('/transaksi/{order}', [DashboardController::class, 'transaksi'])->name('transaksi');
    
    // Notifications (Customer)
    Route::get('/notifikasi', [DashboardController::class, 'notifikasi'])->name('notifikasi');
    Route::post('/notifikasi/read-all', [DashboardController::class, 'readAllNotifikasi'])->name('notifikasi.read-all');
    Route::post('/transaksi/{order}/finish', [DashboardController::class, 'finishTransaksi'])->name('transaksi.finish');
    Route::get('/vouchers', [DashboardController::class, 'vouchers'])->name('vouchers');
    Route::get('/kategori', function () {
        $services = \App\Models\Service::orderBy('id', 'asc')->get();
        return view('kategori.index', compact('services'));
    })->name('kategori.index');
    Route::post('/orders', [DashboardController::class, 'storeOrder'])->name('orders.store');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/pesanan/{order}/rate', [OrderController::class, 'rate'])->name('pesanan.rate');
    Route::post('/vouchers/{voucher}/redeem', [VoucherController::class, 'redeem'])->name('vouchers.redeem');

    // --- CUSTOMER NEW PAGES ---
    Route::get('/profile', function () { return view('dashboard.profile'); })->name('profile');
    Route::patch('/profile/customer', [ProfileController::class, 'updateCustomer'])->name('profile.customer.update');
    Route::patch('/profile/mitra', [ProfileController::class, 'updateMitra'])->name('profile.mitra.update');
    Route::patch('/profile/kurir', [ProfileController::class, 'updateKurir'])->name('profile.kurir.update');
    Route::patch('/profile/admin', [ProfileController::class, 'updateAdmin'])->name('profile.admin.update');
    
    // Addresses
    Route::post('/profile/address', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::patch('/profile/address/{address}', [ProfileController::class, 'updateAddress'])->name('profile.address.update');
    Route::delete('/profile/address/{address}', [ProfileController::class, 'deleteAddress'])->name('profile.address.delete');
    Route::post('/profile/address/{address}/primary', [ProfileController::class, 'setPrimaryAddress'])->name('profile.address.primary');
    
    Route::get('/settings', function () { return view('dashboard.settings'); })->name('settings');
    Route::get('/bantuan', function () { return view('dashboard.bantuan'); })->name('bantuan');
    Route::get('/nota/{id}', [DashboardController::class, 'customerNota'])->name('nota');

    // --- DUMMY FLOW (All Roles) ---
    Route::post('/dummy/start', [DashboardController::class, 'startDummy'])->name('dummy.start');
    Route::post('/dummy/stop', [DashboardController::class, 'stopDummy'])->name('dummy.stop');

    // --- CHAT (all roles) ---
    Route::get('/chat', [App\Http\Controllers\ChatController::class, 'index'])->name('chat');
    Route::post('/chat/send', [App\Http\Controllers\ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/messages', [App\Http\Controllers\ChatController::class, 'getMessages'])->name('chat.messages');

    // --- KURIR ---
    Route::middleware('role:kurir')->prefix('kurir')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'kurir'])->name('kurir.dashboard');
        Route::get('/rating', [DashboardController::class, 'kurirRating'])->name('kurir.rating');
        Route::get('/insentif', [DashboardController::class, 'kurirInsentif'])->name('kurir.insentif');
        Route::get('/riwayat', [DashboardController::class, 'kurirRiwayat'])->name('kurir.riwayat');
        Route::get('/nota/{id?}', [DashboardController::class, 'kurirNota'])->name('kurir.nota');
        Route::get('/notifikasi', [DashboardController::class, 'kurirNotifikasi'])->name('kurir.notifikasi');
        Route::post('/notifikasi/read-all', [DashboardController::class, 'readAllNotifikasi'])->name('kurir.notifikasi.read-all');
        Route::get('/profil', [DashboardController::class, 'kurirProfil'])->name('kurir.profil');
        Route::get('/pengaturan', [DashboardController::class, 'kurirPengaturan'])->name('kurir.pengaturan');
        
        // Transaksi Execution Flow
        Route::get('/transaksi', [KurirTransactionController::class, 'index'])->name('kurir.transaksi');
        Route::post('/transaksi/{order}/update-status', [KurirTransactionController::class, 'updateStatus'])->name('kurir.transaksi.update');
        
        Route::post('/toggle-status', [DashboardController::class, 'toggleKurirStatus'])->name('kurir.toggle-status');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
        Route::post('/orders/{order}/validate-weight', [OrderController::class, 'validateWeight'])->name('orders.validate-weight');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancelOrder'])->name('orders.kurir-cancel');
    });

    // --- CUSTOMER AJAX ---
    Route::get('/api/orders/{order}/status', function (\App\Models\Order $order) {
        if ($order->customer_id !== Auth::id()) return response()->json(['error' => 'Unauthorized'], 403);
        return response()->json([
            'status_pesanan' => $order->status_pesanan,
            'status_pembayaran' => $order->status_pembayaran
        ]);
    })->name('api.orders.status');

    // --- MITRA ---
    Route::middleware('role:mitra')->prefix('mitra')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'mitra'])->name('mitra.dashboard');
        Route::get('/notifikasi', [MitraController::class, 'notifikasi'])->name('mitra.notifikasi');
        Route::post('/notifikasi/read-all', [MitraController::class, 'readAllNotifikasi'])->name('mitra.notifikasi.read-all');
        Route::get('/transaksi', [MitraController::class, 'transaksi'])->name('mitra.transaksi');
        Route::get('/kasir', [MitraController::class, 'kasir'])->name('mitra.kasir');
        Route::get('/riwayat', [MitraController::class, 'riwayat'])->name('mitra.riwayat');
        Route::get('/nota/{id}', [MitraController::class, 'nota'])->name('mitra.nota');
        Route::get('/kurir', [MitraController::class, 'kurir'])->name('mitra.kurir');
        Route::get('/radar', [MitraController::class, 'radar'])->name('mitra.radar');
        Route::get('/laporan', [MitraController::class, 'laporan'])->name('mitra.laporan');
        Route::get('/ulasan', [MitraController::class, 'ulasan'])->name('mitra.ulasan');
        Route::get('/pengaturan', [MitraController::class, 'pengaturan'])->name('mitra.pengaturan');
        Route::get('/profil', [MitraController::class, 'profil'])->name('mitra.profil');
        
        Route::patch('/orders/{order}/status', [MitraController::class, 'updateOrderStatus'])->name('mitra.orders.update-status');
        Route::post('/orders/{order}/assign', [MitraController::class, 'assignKurir'])->name('mitra.orders.assign');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancelOrder'])->name('mitra.orders.cancel');
        Route::post('/walk-in', [MitraController::class, 'walkInOrder'])->name('mitra.walk-in');
        
        // TODO: Move accKurir and deleteKurir to Admin routes
        Route::post('/kurir/{user}/acc', [MitraController::class, 'accKurir'])->name('mitra.kurir.acc');
        Route::delete('/kurir/{user}', [MitraController::class, 'deleteKurir'])->name('mitra.kurir.delete');
        Route::post('/withdrawal', [MitraController::class, 'requestWithdrawal'])->name('mitra.withdrawal');
    });

    // --- ADMIN ---
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
        Route::get('/notifikasi', [App\Http\Controllers\AdminController::class, 'notifikasi'])->name('admin.notifikasi');
        Route::post('/notifikasi/read-all', [App\Http\Controllers\AdminController::class, 'readAllNotifikasi'])->name('admin.notifikasi.read-all');
        
        // Admin Prototype UI Routes (Tahap 2 & 3 & Akhir)
        Route::get('/mitra', [App\Http\Controllers\AdminController::class, 'mitra'])->name('admin.mitra');
        Route::get('/kurir', [App\Http\Controllers\AdminController::class, 'kurir'])->name('admin.kurir');
        Route::get('/pelanggan', [App\Http\Controllers\AdminController::class, 'pelanggan'])->name('admin.pelanggan');
        
        // Admin User Management Routes
        Route::post('/users/{id}/approve', [AdminController::class, 'approveUser'])->name('admin.users.approve');
        Route::post('/users/{id}/toggle-suspend', [AdminController::class, 'toggleSuspendUser'])->name('admin.users.toggle-suspend');
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
        Route::patch('/kurir/{id}/cabang', [AdminController::class, 'updateCabang'])->name('admin.kurir.cabang');
        
        Route::get('/layanan', [App\Http\Controllers\ServiceController::class, 'adminIndex'])->name('admin.layanan');
        Route::post('/layanan', [App\Http\Controllers\ServiceController::class, 'store'])->name('admin.layanan.store');
        Route::put('/layanan/{service}', [App\Http\Controllers\ServiceController::class, 'update'])->name('admin.layanan.update');
        Route::delete('/layanan/{service}', [App\Http\Controllers\ServiceController::class, 'destroy'])->name('admin.layanan.destroy');

        Route::get('/voucher', [VoucherController::class, 'adminIndex'])->name('admin.voucher');
        Route::get('/artikel', [ArticleController::class, 'adminIndex'])->name('admin.artikel');
        Route::get('/laporan', [App\Http\Controllers\AdminController::class, 'laporan'])->name('admin.laporan');

        Route::post('/vouchers', [VoucherController::class, 'store'])->name('admin.vouchers.store');
        Route::delete('/vouchers/{voucher}', [VoucherController::class, 'destroy'])->name('admin.vouchers.destroy');

        // Artikel CRUD
        Route::get('/articles', [ArticleController::class, 'adminIndex'])->name('admin.articles.index');
        Route::post('/articles', [ArticleController::class, 'store'])->name('admin.articles.store');
        Route::put('/articles/{article}', [ArticleController::class, 'update'])->name('admin.articles.update');
        Route::delete('/articles/{article}', [ArticleController::class, 'destroy'])->name('admin.articles.destroy');
    });

});