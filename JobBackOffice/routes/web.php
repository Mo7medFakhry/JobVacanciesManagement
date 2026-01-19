<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobCategoryController;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Models\Company;
use Illuminate\Support\Facades\Route;
use PHPUnit\Util\PHP\Job;

Route::middleware(['auth', 'role:admin,companyOwner'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Job Vacancy Routes
    Route::resource('jobVacancies', JobVacancyController::class);
    Route::post('jobVacancies/{id}/restore', [JobVacancyController::class, 'restore'])->name('jobVacancies.restore');

    // Job Application Routes
    Route::resource('jobApplications', JobApplicationController::class);
    Route::post('jobApplications/{id}/restore', [JobApplicationController::class, 'restore'])->name('jobApplications.restore');

});

//company Routes
Route::middleware(['auth', 'role:companyOwner'])->group(function () {
    Route::get('/myCompany' , [CompanyController::class, 'show'])->name('myCompany.show');
    Route::get('/myCompany/edit' , [CompanyController::class, 'edit'])->name('myCompany.edit');
    Route::put('/myCompany' , [CompanyController::class, 'update'])->name('myCompany.update');
});

//Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    // User Routes
    Route::resource('users', UserController::class);
    Route::post('users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');

    // Company Routes
    Route::resource('companies', CompanyController::class);
    Route::post('companies/{id}/restore', [CompanyController::class, 'restore'])->name('companies.restore');

    // Job Category Routes
    Route::resource('jobCategories', JobCategoryController::class);
    Route::post('jobCategories/{id}/restore', [JobCategoryController::class, 'restore'])->name('jobCategories.restore');

});
require __DIR__ . '/auth.php';
