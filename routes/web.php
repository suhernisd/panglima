<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookReaderController;
use App\Http\Controllers\ProfilePhotoController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LiteraryWorkController;
use App\Http\Controllers\ContentInteractionController;
use App\Http\Controllers\Admin\LiteraryWorkVerificationController;
use App\Http\Controllers\DigitalLibraryController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\BookLoanController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\AIExamController;
use App\Http\Controllers\Admin\ActivityQuizController;
use App\Http\Controllers\Admin\ActivityGameController;
use App\Http\Controllers\Admin\QuestionTopicController;
use App\Http\Controllers\Admin\QuestionGroupController;
use App\Http\Controllers\Admin\QuestionBankController;
use App\Http\Controllers\Admin\LiteracyDomainController;
use App\Http\Controllers\MemberQuizController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\Admin\ContributionTypeController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\Admin\ActivityGamePackageController;
use App\Http\Controllers\Admin\ActivityGamePackageReviewController;
use App\Http\Controllers\MemberGameController;
use App\Http\Controllers\GamePackageAssetController;
use App\Http\Controllers\LiteracyJourneyController;

Route::get('/', function () {
    return redirect()->route('panglima.landing');
});

Route::get('/panglima', function () {
    return view('panglima.landing');
})->name('panglima.landing');

// Autentikasi
Route::get('/panglima/login', [LoginController::class, 'create'])
    ->name('login');

Route::post('/panglima/login', [LoginController::class, 'store'])
    ->name('login.store');

Route::get('/panglima/daftar', [RegisterController::class, 'create'])
    ->name('register');

Route::post('/panglima/daftar', [RegisterController::class, 'store'])
    ->name('register.store');

Route::post('/panglima/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Sudah Login
Route::middleware('auth')->group(function () {

    // Dashboard profil pribadi
    Route::get('/panglima/profil', [ProfileController::class, 'show'])
        ->name('profile.show');

    
    Route::put('/panglima/pengaturan-akun/password', [ProfileController::class, 'updateAccount'])
        ->middleware('auth')
        ->name('profile.account.update');


    // Dashboard profil member    
    Route::get('/panglima/anggota/{user}', [
        ProfileController::class,
        'publicShow'
    ])
    ->whereNumber('user')
    ->name('panglima.members.show');

    // Form edit profil
    Route::get('/panglima/profil/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/panglima/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Daftar desa berdasarkan kecamatan
    Route::get(
        '/panglima/kecamatan/{kecamatan}/desa',
        [ProfileController::class, 'getDesas']
    )->name('profile.desas');

    Route::post('/panglima/profil/foto', [ProfilePhotoController::class, 'update'])
        ->name('profile.photo.update');

    Route::delete('/panglima/profil/foto', [ProfilePhotoController::class, 'destroy'])
        ->name('profile.photo.destroy');

    // Beranda anggota
    Route::get('/panglima/beranda', [HomeController::class, 'index'])
        ->name('panglima.home');


    // AI PANDU
    Route::post('/panglima/ai-pandu/chat', [
        \App\Http\Controllers\AIPanduController::class,
        'chat'
    ])
        ->middleware('throttle:10,1')
        ->name('panglima.ai-pandu.chat');

    // AI PANDU STREAMING (SSE)
    Route::post('/panglima/ai-pandu/stream', [
        \App\Http\Controllers\AIPanduController::class,
        'stream'
    ])
        ->middleware('throttle:10,1')
        ->name('panglima.ai-pandu.stream');

    
    // AI PANDU HISTORY
    Route::get('/panglima/ai-pandu/history', [
        \App\Http\Controllers\AIPanduController::class,
        'history'
    ])
        ->name('panglima.ai-pandu.history');


    // JELAJAH LITERASI
    Route::get('/panglima/jelajah-literasi', [
        LiteracyJourneyController::class,
        'index'
    ])->name('panglima.literacy-journey');


    // KARYA LITERASI PUBLIK
    Route::get(
        '/panglima/karya-literasi/{id}',
        [LiteraryWorkController::class, 'show']
    )->whereNumber('id')
    ->name('panglima.literary-works.show');

    Route::get(
        '/panglima/karya-literasi/{id}/baca',
        [LiteraryWorkController::class, 'read']
    )->whereNumber('id')
    ->name('panglima.literary-works.read');

    // KARYA LITERASI ANGGOTA
    Route::middleware('auth')->prefix('panglima/karya-literasi')
        ->name('panglima.literary-works.')
        ->controller(LiteraryWorkController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/buat', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}/revisi', 'resubmit')->name('resubmit');
            Route::get('/galeri', 'gallery')->name('gallery');
        });

    Route::post(
        '/panglima/karya-literasi/{id}/like',
        [LiteraryWorkController::class, 'toggleLike']
    )->name('panglima.literary-works.like');

    Route::post(
        '/panglima/karya-literasi/{id}/komentar',
        [LiteraryWorkController::class, 'storeComment']
    )->name('panglima.literary-works.comments.store');

    Route::post(
        '/panglima/karya-literasi/{id}/favorit',
        [LiteraryWorkController::class, 'toggleFavorite']
    )->name('panglima.literary-works.favorite');


    // INTERAKSI
    Route::prefix('panglima/interaksi')
        ->name('panglima.interactions.')
        ->middleware('auth')
        ->controller(ContentInteractionController::class)
        ->group(function () {

            // Like
            Route::post('/{type}/{id}/like', 'toggleLike')
                ->name('like');

            // Favorit
            Route::post('/{type}/{id}/favorit', 'toggleFavorite')
                ->name('favorite');

            // Komentar dan balasan
            Route::post('/{type}/{id}/komentar', 'storeComment')
                ->name('comment');

            // Hapus komentar utama milik sendiri
            Route::delete(
                '/{type}/{id}/komentar/{commentId}',
                'deleteComment'
            )->whereNumber('commentId')
            ->name('comment.delete');
        });


    // PERPUSTAKAAN DIGITAL
    Route::get('/panglima/perpustakaan', [DigitalLibraryController::class, 'index'])
        ->name('panglima.digital-library.landing');

    Route::get('/panglima/perpustakaan/{book:slug}', [DigitalLibraryController::class, 'show'])
        ->name('panglima.digital-library.show');

    // AI PENGUJI
    Route::get(
        '/panglima/ai-penguji/{book:slug}',
        [AIExamController::class, 'create']
    )->name('panglima.ai-exam.create');

    // PINJAM BUKU
    Route::post('/panglima/buku/{book}/baca', [BookLoanController::class, 'store'])
        ->name('panglima.books.borrow');

    Route::get('/panglima/baca/{loan}', [BookReaderController::class, 'show'])
        ->name('panglima.books.read');


    // Kuis Member
    Route::prefix('panglima/kuis')
        ->name('panglima.quizzes.')
        ->controller(MemberQuizController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');

            Route::post('/{activity:slug}/mulai', 'start')
                ->name('start');

            Route::post('/{activity:slug}/periksa', 'checkAnswer')
                ->name('check-answer');

            Route::get('/{activity:slug}/hasil/{attempt}', 'result')
                ->name('result');

            Route::post('/{activity:slug}/selesai', 'complete')
                ->name('complete');

            Route::get('/{activity:slug}/kerjakan', 'take')
                ->name('take');

            Route::get('/{activity:slug}/peringkat', 'ranking')
                ->name('ranking');
        });

    /*
    |--------------------------------------------------------------------------
    | Game PANGLIMA
    |--------------------------------------------------------------------------
    */
    Route::prefix('panglima/game')
        ->name('panglima.games.')
        ->controller(MemberGameController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');

            Route::post('/{activity:slug}/mulai', 'start')
                ->name('start');

            Route::get('/{activity:slug}/main/{attempt}', 'play')
                ->name('play');

            Route::get('/{activity:slug}/hasil/{attempt}', 'result')
                ->name('result');

            Route::post('/{activity:slug}/selesai/{attempt}', 'submit')
                ->name('submit');

            Route::post('/{activity:slug}/hasil/{attempt}', 'receiveResult')
                ->name('result.receive');
        });

    /*
    |--------------------------------------------------------------------------
    | Aset Paket Game
    |--------------------------------------------------------------------------
    */
    Route::get(
        '/panglima/game-assets/{activity}/{attempt}/{path}',
        [GamePackageAssetController::class, 'show']
    )
        ->where('path', '.*')
        ->name('panglima.games.assets');

    // PAPAN PERINGKAT
    Route::get('/panglima/papan-peringkat', [
        LeaderboardController::class,
        'index'
    ])->name('panglima.leaderboard');

    // KONTRIBUSI LITERASI ANGGOTA
    Route::prefix('panglima/kontribusi')
        ->name('panglima.contributions.')
        ->controller(ContributionController::class)
        ->group(function () {

            // Daftar kontribusi anggota
            Route::get('/', 'index')
                ->name('index');

            // Form pengajuan kontribusi
            Route::get('/buat', 'create')
                ->name('create');

            // Simpan pengajuan kontribusi
            Route::post('/', 'store')
                ->name('store');

            // Detail kontribusi
            Route::get('/{id}', 'show')
                ->whereNumber('id')
                ->name('show');

            // Kirim perbaikan kontribusi
            Route::put('/{id}/revisi', 'resubmit')
                ->whereNumber('id')
                ->name('resubmit');
        });


    // ==========================================
    // KOMUNITAS PANGLIMA
    // ==========================================

    Route::prefix('panglima/komunitas')
        ->name('panglima.community.')
        ->controller(CommunityController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/buat', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/post/{post}', 'show')->name('show');

            Route::get('/post/{post}/edit', 'edit')->name('edit');

            Route::put('/post/{post}', 'update')->name('update');

            Route::delete('/post/{post}', 'destroy')->name('destroy');
        });

});

// PORTAL ADMIN PANGLIMA
Route::middleware(['auth', 'permission:admin.access'])
    ->prefix('panglima/admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        // ROLE AND PERMISSION
        Route::prefix('roles')
            ->name('roles.')
            ->middleware('permission:roles.manage')
            ->controller(\App\Http\Controllers\Admin\RoleController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('/{role}/edit', 'edit')->name('edit');
                Route::put('/{role}', 'update')->name('update');
                Route::delete('/{role}', 'destroy')->name('destroy');

                // Pengaturan hak akses
                Route::get('/{role}/permissions', 'permissions')
                    ->name('permissions');

                Route::put('/{role}/permissions', 'updatePermissions')
                    ->name('permissions.update');
            });

        Route::prefix('permissions')
            ->name('permissions.')
            ->middleware('permission:roles.manage')
            ->controller(\App\Http\Controllers\Admin\PermissionController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('/{permission}/edit', 'edit')->name('edit');
                Route::put('/{permission}', 'update')->name('update');
                Route::delete('/{permission}', 'destroy')->name('destroy');
            });

        // VERIFIKASI KARYA LITERASI
        Route::prefix('literary-works')
            ->name('literary-works.')
            ->controller(LiteraryWorkVerificationController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{id}', 'show')->name('show');

                Route::post('/{id}/decision', 'decide')->name('decision');

                Route::post('/{id}/approve', 'approve')->name('approve');
                Route::post('/{id}/revision', 'requestRevision')->name('revision');
                Route::post('/{id}/reject', 'reject')->name('reject');
            });

        // MANAJEMEN MODUL
        // MANAJEMEN MODUL
        Route::middleware('permission:roles.manage')->group(function () {
            Route::resource('modules', ModuleController::class)
                ->except(['show'])
                ->names('modules');
        });


        // MANAJEMEN KUIS
        Route::prefix('activities/quizzes')
            ->name('activities.quizzes.')
            ->controller(ActivityQuizController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');

                Route::get('/{activity}/edit', 'edit')->name('edit');
                Route::put('/{activity}', 'update')->name('update');
                Route::delete('/{activity}', 'destroy')->name('destroy');
                Route::patch('/{activity}/publish', 'publish')->name('publish');
                Route::patch('/{activity}/unpublish', 'unpublish')->name('unpublish');
            });

        //MANAJEMEN SOAL KUIS

        //MANAJEMEN BANK SOAL
        // ========================================
        // MANAJEMEN BANK SOAL
        // ========================================

        Route::get('/question-bank', [QuestionBankController::class, 'landing'])
            ->name('question-bank.index');


        // ========================================
        // MANAJEMEN SOAL DALAM KELOMPOK JUDUL
        // ========================================

        Route::prefix('question-bank/{questionGroup}/questions')
            ->name('question-bank.questions.')
            ->controller(QuestionBankController::class)
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/create', 'create')->name('create');

                Route::post('/', 'store')->name('store');

                Route::get('/{question}/edit', 'edit')->name('edit');

                Route::put('/{question}', 'update')->name('update');

                Route::delete('/{question}', 'destroy')->name('destroy');

            });

        // MANAJEMEN GAME
        Route::prefix('activities/games')
            ->name('activities.games.')
            ->controller(ActivityGameController::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->middleware('permission:games.view')
                    ->name('index');

                Route::get('/create', 'create')
                    ->middleware('permission:games.create')
                    ->name('create');

                Route::post('/', 'store')
                    ->middleware('permission:games.create')
                    ->name('store');

                Route::get('/{activity}/edit', 'edit')
                    ->middleware('permission:games.edit')
                    ->name('edit');

                Route::put('/{activity}', 'update')
                    ->middleware('permission:games.edit')
                    ->name('update');

                Route::delete('/{activity}', 'destroy')
                    ->middleware('permission:games.delete')
                    ->name('destroy');

                Route::patch('/{activity}/publish', 'publish')
                    ->middleware('permission:games.publish')
                    ->name('publish');

                Route::patch('/{activity}/unpublish', 'unpublish')
                    ->middleware('permission:games.publish')
                    ->name('unpublish');
            });

        // UPLOAD PAKET GAME
        Route::post(
            'activities/games/{activity}/package',
            [ActivityGamePackageController::class, 'upload']
        )
            ->middleware('permission:games.package.manage')
            ->name('activities.games.package.upload');

        // PERSETUJUAN PAKET GAME
        Route::patch(
            'activities/games/{activity}/package/approve',
            [ActivityGamePackageReviewController::class, 'approve']
        )
            ->middleware('permission:games.package.manage')
            ->name('activities.games.package.approve');

        Route::patch(
            'activities/games/{activity}/package/reject',
            [ActivityGamePackageReviewController::class, 'reject']
        )
            ->middleware('permission:games.package.manage')
            ->name('activities.games.package.reject');



        // MANAJEMEN DOMAIN LITERASI
        Route::resource('literacy-domains', LiteracyDomainController::class)
            ->except(['show'])
            ->names('literacy-domains');

        // MANAJEMEN TOPIK
        Route::resource('question-topics', QuestionTopicController::class)
            ->except(['show'])
            ->names('question-topics');

        // MANAJEMEN KELOMPOK JUDUL
        Route::resource('question-groups', QuestionGroupController::class)
            ->except(['show'])
            ->names('question-groups');

        // MANAJEMEN SOAL DALAM KELOMPOK JUDUL
        Route::prefix('question-groups/{questionGroup}/questions')
            ->name('question-groups.questions.')
            ->controller(QuestionBankController::class)
            ->group(function () {
                Route::get('/', 'index')
                    ->middleware('permission:questions.view')
                    ->name('index');

                Route::get('/create', 'create')
                    ->middleware('permission:questions.create')
                    ->name('create');

                Route::post('/', 'store')
                    ->middleware('permission:questions.create')
                    ->name('store');

                Route::get('/{question}/edit', 'edit')
                    ->middleware('permission:questions.edit')
                    ->name('edit');

                Route::put('/{question}', 'update')
                    ->middleware('permission:questions.edit')
                    ->name('update');

                Route::delete('/{question}', 'destroy')
                    ->middleware('permission:questions.delete')
                    ->name('destroy');
            });



        // PERPUSTAKAAN DIGITAL
        Route::resource('books', BookController::class)
            ->names('books');

        Route::post('books/{book}/publish', [BookController::class, 'publish'])
            ->name('books.publish');

        // MANAJEMEN KONTRIBUSI
        // MANAJEMEN JENIS KONTRIBUSI
        Route::resource('contribution-types', ContributionTypeController::class)
            ->except(['show'])
            ->names('contribution-types');


        // MANAJEMEN ANGGOTA
        Route::prefix('members')
            ->name('members.')
            ->middleware('permission:members.view')
            ->controller(MemberController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');

                Route::get('/{user}/activity', 'activity')
                    ->name('activity');

                Route::get('/{user}/roles', 'editRoles')
                    ->name('roles.edit');

                Route::post('/{user}/reset-password', 'resetPassword')
                    ->name('password.reset');

                Route::patch('/{user}/status', 'toggleStatus')
                    ->name('status');

                Route::put('/{user}/roles', 'updateRoles')
                    ->name('roles.update');

                Route::post('/{user}/generate-public-id', 'generatePublicId')
                    ->name('public-id.generate');

            });

        // MANAJEMEN PENGETAHUAN AI
        Route::prefix('ai-knowledge')
            ->name('ai-knowledge.')
            ->group(function () {

                // KATEGORI PENGETAHUAN
                Route::middleware('permission:ai-knowledge.categories.manage')
                    ->resource(
                        'categories',
                        \App\Http\Controllers\Admin\AIKnowledgeCategoryController::class
                    )
                    ->except(['show'])
                    ->names('categories');

                // MATERI PENGETAHUAN AI
                Route::middleware('permission:ai-knowledge.documents.manage')
                    ->prefix('documents')
                    ->name('documents.')
                    ->controller(\App\Http\Controllers\Admin\AIKnowledgeDocumentController::class)
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/create', 'create')->name('create');
                        Route::post('/', 'store')->name('store');
                        Route::get('/{document}/edit', 'edit')->name('edit');
                        Route::put('/{document}', 'update')->name('update');
                        Route::patch('/{document}/publish', 'publish')->name('publish');
                        Route::patch('/{document}/archive', 'archive')->name('archive');
                        Route::delete('/{document}', 'destroy')->name('destroy');
                    });
            });


});

// FORUM PANGLIMA
Route::prefix('panglima/forum')
    ->name('panglima.forums.')
    ->controller(ForumController::class)
    ->group(function () {

        // Halaman utama forum
        Route::get('/', 'index')->name('index');

        // Buat diskusi umum: pilih kategori setelah mengisi form
        Route::middleware('auth')->group(function () {
            Route::get('/buat', 'createGeneral')
                ->name('create.general');

            Route::post('/buat', 'storeGeneral')
                ->name('store.general');
        });

        Route::get('/semua', 'all')->name('all');

        // Diskusi berdasarkan kategori
        Route::get('/{forum:slug}', 'show')
            ->name('show');

        // Fitur anggota
        Route::middleware('auth')->group(function () {

            Route::get('/{forum:slug}/buat', 'create')
                ->name('create');

            Route::post('/{forum:slug}', 'store')
                ->name('store');


            

            // Detail diskusi
            Route::get('/{forum:slug}/diskusi/{topic}', 'discussion')
                ->name('discussion');

            // Balasan diskusi
            Route::post(
                '/{forum:slug}/diskusi/{topic}/balasan',
                'storeReply'
            )->name('replies.store');
        });
});

