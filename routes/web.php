<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvitationPublicationController;
use App\Http\Controllers\InvitationWorkspaceController;
use App\Http\Middleware\CheckInvitationContent;
use App\Http\Controllers\Admin\InvitationController;
use App\Http\Controllers\Admin\GuestController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Front\InvitationController as FrontInvitationController;
use App\Http\Controllers\Front\InvitationPreviewController;
use App\Http\Controllers\Front\CatalogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\RSVPController;
use App\Http\Controllers\Front\WishController;
use App\Http\Controllers\Front\VisitorLogController;

/*
|--------------------------------------------------------------------------
| Root Route (Gerbang Utama)
|--------------------------------------------------------------------------
*/
Route::get('/', [CatalogController::class, 'home'])->name('home');

/*
|--------------------------------------------------------------------------
| Frontend Routes (Untuk Tamu Undangan)
|--------------------------------------------------------------------------
*/
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{slug}/layanan', [CatalogController::class, 'services'])->name('catalog.services');
Route::get('/katalog/{slug}/pesan', [CatalogController::class, 'services'])->name('catalog.order');
Route::get('/demo/{slugTema}', [InvitationPreviewController::class, 'demo'])->name('demo.show');
Route::get('/maps/embed', \App\Http\Controllers\Front\EventMapController::class)
    ->middleware(['signed:relative', 'throttle:30,1'])->name('maps.embed');

Route::get('/invitation/{slug}/{token}', [FrontInvitationController::class, 'show'])
    ->name('invitation.show')
    ->middleware('guest.token');

Route::post('/invitation/{slug}/{token}/rsvp', [RSVPController::class, 'store'])->name('front.rsvp.store');
Route::get('/invitation/{slug}/{token}/wishes', [WishController::class, 'index'])->name('front.wishes.index');
Route::post('/invitation/{slug}/{token}/wishes', [WishController::class, 'store'])->name('front.wishes.store');
Route::post('/wishes/{wish}/like', [WishController::class, 'like'])->name('front.wishes.like');
Route::post('/invitation/{slug}/{token}/log', [VisitorLogController::class, 'log'])
    ->name('front.visitor.log');
/*
|--------------------------------------------------------------------------
| Authenticated Routes (User Panel & Admin Panel)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'user.active'])->group(function () {
    Route::get('/invitations/{invitation}/preview', [InvitationPreviewController::class, 'preview'])
        ->middleware(['role:super_admin,admin,customer', 'invitation.owner'])
        ->name('invitations.preview');
    Route::get('/invitations/{invitation}/musics/{music}/preview', [InvitationController::class, 'previewMusic'])
        ->middleware(['role:customer', 'invitation.owner'])->scopeBindings()->name('invitations.musics.preview');

    Route::post('/invitations/{invitation}/approve', [InvitationPublicationController::class, 'approve'])
        ->middleware('role:customer')->name('invitations.approve');
    Route::post('/invitations/{invitation}/publish', [InvitationPublicationController::class, 'publish'])
        ->middleware('role:super_admin,admin,customer')->name('invitations.publish');

    Route::middleware(['role:super_admin,admin,customer', 'invitation.owner'])
        ->prefix('workspace/invitations/{invitation}')->name('workspace.')
        ->scopeBindings()->group(function () {
            Route::controller(InvitationWorkspaceController::class)->group(function () {
                Route::get('/', 'show')->name('show');
                Route::post('/revision', 'requestRevision')->middleware('role:customer')->name('revision');
                Route::post('/service-notes', 'recordServiceNote')->name('service-notes');
                Route::get('/editor', 'editor')->name('editor');
                Route::put('/color', 'updateColor')->name('color');
            });
             Route::get('/responses', [\App\Http\Controllers\WorkspaceDistributionController::class, 'responses'])->name('responses');
            Route::post('/map-details', [InvitationController::class, 'mapDetails'])
                ->middleware('throttle:20,1')->name('map-details');
            Route::post('/places', \App\Http\Controllers\EventPlaceController::class)
                ->middleware('throttle:15,1,places')->name('places');
            Route::controller(GuestController::class)->prefix('/guests')->name('guests.')->group(function () {
                Route::get('/', 'workspaceIndex')->name('index');
                Route::get('/share', [\App\Http\Controllers\WorkspaceDistributionController::class, 'share'])->name('share');
                Route::post('/bulk', [\App\Http\Controllers\WorkspaceDistributionController::class, 'bulk'])->name('bulk');
                Route::get('/create', 'workspaceCreate')->name('create');
                Route::post('/', 'workspaceStore')->name('store');
                Route::get('/import', [\App\Http\Controllers\GuestImportController::class, 'create'])->name('import');
                Route::post('/import', [\App\Http\Controllers\GuestImportController::class, 'preview'])->name('import.preview');
                Route::post('/import/review', [\App\Http\Controllers\GuestImportController::class, 'recheck'])->name('import.review');
                Route::post('/import/store', [\App\Http\Controllers\GuestImportController::class, 'recheck'])->name('import.store');
                Route::get('/import/example/{format}', [\App\Http\Controllers\GuestImportController::class, 'example'])->whereIn('format', ['csv', 'xlsx'])->name('import.example');
                Route::get('/{guest}', 'workspaceShow')->name('show');
                Route::get('/{guest}/edit', 'workspaceEdit')->name('edit');
                Route::put('/{guest}', 'workspaceUpdate')->name('update');
                Route::delete('/{guest}', 'workspaceDestroy')->name('destroy');
            });
        });


    // Dashboard & Profile (Untuk semua role yang login)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    | Admin & Editor Routes
    | Menggunakan middleware role:super_admin,admin
    */
    Route::middleware(['role:super_admin,admin'])->prefix('admin')->name('admin.')->scopeBindings()->group(function () {

        // Invitations Routes (Manual)
        Route::get('/invitations', [InvitationController::class, 'index'])->name('invitations.index');
        Route::get('/invitations/create', [InvitationController::class, 'create'])->name('invitations.create');
        Route::post('/invitations', [InvitationController::class, 'store'])->name('invitations.store');
        Route::post('/invitations/{invitation}/access', [\App\Http\Controllers\Auth\CustomerActivationController::class, 'sendAccess'])
            ->middleware('throttle:6,1')->name('invitations.access');
        Route::get('/invitations/{invitation}', [InvitationController::class, 'show'])->name('invitations.show');
        Route::get('/invitations/{invitation}/edit', [InvitationController::class, 'edit'])->name('invitations.edit');
        Route::put('/invitations/{invitation}', [InvitationController::class, 'update'])->name('invitations.update');
        Route::delete('/invitations/{invitation}', [InvitationController::class, 'destroy'])->name('invitations.destroy');
        Route::get('/invitations/{invitation}/musics/{music}/preview', [InvitationController::class, 'previewMusic'])->name('invitations.musics.preview');
    });

    $content = function () {
        Route::put('/invitations/{invitation}/couple', [InvitationController::class, 'updateCouple'])->name('invitations.couple.update');
        Route::post('/invitations/{invitation}/events', [InvitationController::class, 'storeEvent'])->name('invitations.events.store');
        Route::put('/invitations/{invitation}/events/{event}', [InvitationController::class, 'updateEvent'])->name('invitations.events.update');
        Route::delete('/invitations/{invitation}/events/{event}', [InvitationController::class, 'destroyEvent'])->name('invitations.events.destroy');
                // Gallery Routes
        Route::post('/invitations/{invitation}/galleries', [InvitationController::class, 'storeGallery'])->name('invitations.galleries.store');
        Route::put('/invitations/{invitation}/galleries', [InvitationController::class, 'orderGalleries'])->name('invitations.galleries.order');
        Route::delete('/invitations/{invitation}/galleries', [InvitationController::class, 'deleteGalleries'])->name('invitations.galleries.delete');
        Route::delete('/invitations/{invitation}/galleries/{gallery}', [InvitationController::class, 'destroyGallery'])->name('invitations.galleries.destroy');

        // Gift Routes
        Route::post('/invitations/{invitation}/gifts', [InvitationController::class, 'storeGift'])->name('invitations.gifts.store');
        Route::put('/invitations/{invitation}/gifts/{gift}', [InvitationController::class, 'updateGift'])->name('invitations.gifts.update');
        Route::delete('/invitations/{invitation}/gifts/{gift}', [InvitationController::class, 'destroyGift'])->name('invitations.gifts.destroy');

        // Story Routes
        Route::post('/invitations/{invitation}/stories', [InvitationController::class, 'storeStory'])->name('invitations.stories.store');
        Route::put('/invitations/{invitation}/stories/{story}', [InvitationController::class, 'updateStory'])->name('invitations.stories.update');
        Route::delete('/invitations/{invitation}/stories/{story}', [InvitationController::class, 'destroyStory'])->name('invitations.stories.destroy');

                // Music Routes
        Route::post('/invitations/{invitation}/musics', [InvitationController::class, 'storeMusic'])->name('invitations.musics.store');
        Route::put('/invitations/{invitation}/musics/{music}/activate', [InvitationController::class, 'activateMusic'])->name('invitations.musics.activate');
        Route::put('/invitations/{invitation}/musics/{music}', [InvitationController::class, 'updateMusic'])->name('invitations.musics.update');
        Route::delete('/invitations/{invitation}/musics/{music}', [InvitationController::class, 'destroyMusic'])->name('invitations.musics.destroy');
    };
    Route::middleware(['role:super_admin,admin', CheckInvitationContent::class])->prefix('admin')->name('admin.')->scopeBindings()->group($content);
    Route::middleware(['role:customer', CheckInvitationContent::class])->scopeBindings()->group($content);

    Route::middleware(['role:super_admin,admin'])->prefix('admin')->name('admin.')->scopeBindings()->group(function () {
        // Guests Routes (Manual)
        Route::get('/guests', [GuestController::class, 'index'])->name('guests.index');
        Route::get('/guests/create', [GuestController::class, 'create'])->name('guests.create');
        Route::post('/guests', [GuestController::class, 'store'])->name('guests.store');
        Route::get('/guests/{guest}', [GuestController::class, 'show'])->name('guests.show');
        Route::get('/guests/{guest}/edit', [GuestController::class, 'edit'])->name('guests.edit');
        Route::put('/guests/{guest}', [GuestController::class, 'update'])->name('guests.update');
        Route::delete('/guests/{guest}', [GuestController::class, 'destroy'])->name('guests.destroy');

        // Themes Routes (Manual)
        Route::get('/prices', [ThemeController::class, 'prices'])->name('prices.index');
        Route::put('/prices', [ThemeController::class, 'updatePrices'])->name('prices.update');
        Route::get('/themes', [ThemeController::class, 'index'])->name('themes.index');
        Route::get('/themes/create', [ThemeController::class, 'create'])->name('themes.create');
        Route::post('/themes', [ThemeController::class, 'store'])->name('themes.store');
        Route::get('/themes/{theme}', [ThemeController::class, 'show'])->name('themes.show');
        Route::get('/themes/{theme}/edit', [ThemeController::class, 'edit'])->name('themes.edit');
        Route::put('/themes/{theme}', [ThemeController::class, 'update'])->name('themes.update');
        Route::delete('/themes/{theme}', [ThemeController::class, 'destroy'])->name('themes.destroy');

        Route::view('/customers/create', 'admin.customers.create')->name('customers.create');
        Route::post('/customers', [UserController::class, 'storeCustomer'])->name('customers.store');
        Route::post('/customers/activation', [\App\Http\Controllers\Auth\CustomerActivationController::class, 'send'])
            ->middleware('throttle:6,1')->name('customers.activation');

        // Users Routes (Manual)
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });

    /*
    | Super Admin Only Routes
    | Menggunakan middleware role:super_admin
    */
    Route::middleware(['role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
        // Admins Management Routes (Manual)
        Route::get('/admins', [AdminController::class, 'index'])->name('admins.index');
        Route::get('/admins/create', [AdminController::class, 'create'])->name('admins.create');
        Route::post('/admins', [AdminController::class, 'store'])->name('admins.store');
        Route::get('/admins/{admin}', [AdminController::class, 'show'])->name('admins.show');
        Route::get('/admins/{admin}/edit', [AdminController::class, 'edit'])->name('admins.edit');
        Route::put('/admins/{admin}', [AdminController::class, 'update'])->name('admins.update');
        Route::delete('/admins/{admin}', [AdminController::class, 'destroy'])->name('admins.destroy');
    });
});

require __DIR__.'/auth.php';
