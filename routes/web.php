<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLookupController;
use App\Http\Controllers\AdminModerationController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\ReplyController;
use App\Http\Controllers\ReplyVoteController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ThreadBookmarkController;
use App\Http\Controllers\ThreadController;
use App\Http\Controllers\ThreadVoteController;
use App\Http\Controllers\UserProfileController;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

Route::get('/', function (): View {
    $communities = Category::query()->orderBy('name')->get()->keyBy('name');
    $requestedAuthMode = request()->query('auth');
    $authOpen = in_array($requestedAuthMode, ['login', 'register'], true);
    $authMode = $authOpen ? $requestedAuthMode : 'login';

    return view('welcome', compact('communities', 'authMode', 'authOpen'));
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', function (): RedirectResponse {
        return redirect()->route('home', ['auth' => 'register']);
    })->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    Route::get('/login', function (): RedirectResponse {
        return redirect()->route('home', ['auth' => 'login']);
    })->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'can:manage-moderation'])->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/moderation', [AdminModerationController::class, 'index'])->name('moderation.index');
    Route::delete('/moderation/threads/{thread}', [AdminModerationController::class, 'destroyThread'])
        ->whereNumber('thread')
        ->name('moderation.threads.destroy');
    Route::delete('/moderation/replies/{reply}', [AdminModerationController::class, 'destroyReply'])
        ->whereNumber('reply')
        ->name('moderation.replies.destroy');
    Route::patch('/moderation/reports/{report}', [AdminModerationController::class, 'updateReportStatus'])
        ->whereNumber('report')
        ->name('moderation.reports.update');
    Route::post('/moderation/reports/{report}/approve', [AdminModerationController::class, 'approveReport'])
        ->whereNumber('report')
        ->name('moderation.reports.approve');
    Route::post('/moderation/reports/{report}/remove', [AdminModerationController::class, 'removeReportedContent'])
        ->whereNumber('report')
        ->name('moderation.reports.remove');

    Route::middleware('can:manage-lookups')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])
            ->whereNumber('user')
            ->name('users.role.update');
        Route::get('/tags', [AdminLookupController::class, 'tags'])->name('tags.index');
        Route::get('/lookups', [AdminLookupController::class, 'index'])->name('lookups.index');
        Route::put('/categories/{category}', [AdminLookupController::class, 'updateCategory'])
            ->whereNumber('category')
            ->name('categories.update');
        Route::delete('/categories/{category}', [AdminLookupController::class, 'destroyCategory'])
            ->whereNumber('category')
            ->name('categories.destroy');
        Route::post('/tags', [AdminLookupController::class, 'storeTag'])->name('tags.store');
        Route::put('/tags/{tag}', [AdminLookupController::class, 'updateTag'])
            ->whereNumber('tag')
            ->name('tags.update');
        Route::delete('/tags/{tag}', [AdminLookupController::class, 'destroyTag'])
            ->whereNumber('tag')
            ->name('tags.destroy');
    });
});

Route::resource('threads', ThreadController::class)
    ->except(['create', 'store'])
    ->middlewareFor(['edit', 'update', 'destroy'], 'auth')
    ->where(['thread' => '[0-9]+']);

Route::get('/categories/{category}/threads/create', [ThreadController::class, 'create'])
    ->middleware('auth')
    ->whereNumber('category')
    ->name('categories.threads.create');

Route::post('/categories/{category}/threads', [ThreadController::class, 'store'])
    ->middleware('auth')
    ->whereNumber('category')
    ->name('categories.threads.store');

Route::get('/users/{user}', [UserProfileController::class, 'show'])
    ->whereNumber('user')
    ->name('users.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [UserProfileController::class, 'own'])->name('profile.show');
    Route::put('/profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::post('/reports', ReportController::class)->name('reports.store');
    Route::delete('/profile/threads/{thread}', [UserProfileController::class, 'destroyThread'])
        ->whereNumber('thread')
        ->name('profile.threads.destroy');
});

Route::resource('categories', CategoryController::class)
    ->only(['show'])
    ->where(['category' => '[0-9]+']);

Route::resource('tags', TagController::class)
    ->only(['index', 'show'])
    ->where(['tag' => '[0-9]+']);

Route::middleware('auth')->group(function () {
    Route::put('/threads/{thread}/bookmark', [ThreadBookmarkController::class, 'store'])
        ->whereNumber('thread')
        ->name('threads.bookmarks.store');
    Route::delete('/threads/{thread}/bookmark', [ThreadBookmarkController::class, 'destroy'])
        ->whereNumber('thread')
        ->name('threads.bookmarks.destroy');

    Route::post('/threads/{thread}/votes', [ThreadVoteController::class, 'store'])
        ->whereNumber('thread')
        ->name('threads.votes.store');
});

Route::scopeBindings()->group(function () {
    Route::middleware('auth')->group(function () {
        Route::resource('threads.replies', ReplyController::class)
            ->only(['store', 'update', 'destroy']);

        Route::post('/threads/{thread}/replies/{reply}/votes', [ReplyVoteController::class, 'store'])
            ->where(['thread' => '[0-9]+', 'reply' => '[0-9]+'])
            ->name('threads.replies.votes.store');
    });
});
