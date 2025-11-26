<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactMergeController;
use App\Http\Controllers\CustomFieldDefinitionController;
use App\Http\Controllers\ContactFileController;

Route::get('/', fn() => view('welcome'));

Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    /* -------------------------------------------------------
     * MERGE ROUTES MUST COME BEFORE resource('contacts')
     * -----------------------------------------------------*/
    
    Route::get('/contacts/merge', [ContactMergeController::class, 'showMergePage'])
        ->name('contacts.merge.page');

    Route::post('/contacts/merge/preview', [ContactMergeController::class, 'preview'])
        ->name('contacts.merge.preview');

Route::get('/contacts/merge-preview', [ContactMergeController::class, 'previewPage'])
    ->name('contacts.merge.previewPage');



    Route::post('/contacts/merge/execute', [ContactMergeController::class, 'merge'])
        ->name('contacts.merge.execute');

    /* Contacts CRUD */
    Route::resource('contacts', ContactController::class);

    /* File Actions */
    Route::get('/contacts/files/{id}/download', [ContactFileController::class, 'download'])
        ->name('contacts.files.download');

    Route::delete('/contacts/files/{id}', [ContactFileController::class, 'destroy'])
        ->name('contacts.files.destroy');

    /* Custom Fields */
    Route::resource('custom-fields', CustomFieldDefinitionController::class)
        ->except(['show']);
});

require __DIR__.'/auth.php';
