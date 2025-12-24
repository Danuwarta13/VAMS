<?php

use App\Models\Video;
use App\Livewire\Auth\Login;
use App\Livewire\Admin\UserAdmin;
use App\Livewire\Admin\VideosAdmin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VideoController;
use App\Livewire\Customer\Home as CustomerHome;
use App\Livewire\Admin\Dashboard as AdminDashboard;

Route::get('/', Login::class)->name('login');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', AdminDashboard::class)->name('admin.dashboard');
    Route::get('/admin/videos', VideosAdmin::class)->name('admin.videos');
    Route::get('/admin/user', UserAdmin::class)->name('admin.user');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/customer/home', CustomerHome::class)->name('customer.home');
    Route::get('/videos/preview/{id}', [VideoController::class, 'preview'])->name('video.preview');
});



Route::get('/admin/videos/stream/{video}', function (Video $video) {
    abort_if(!Auth::check(), 403);

    return response()->file(
        storage_path('app/private/' . $video->video_path)
    );
})->name('admin.videos.stream');


// Logout route
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');
