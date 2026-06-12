<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\RequirementController;
use App\Http\Controllers\JoinController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'registerPage']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'loginPage'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/dashboard/communities', [AdminController::class, 'dashboardCommunities']);
    Route::get('/admin/dashboard/users', [AdminController::class, 'dashboardUsers']);
    Route::get('/admin/dashboard/admins', [AdminController::class, 'dashboardAdmins']);

    Route::get('/admin/communities', [CommunityController::class, 'adminIndex']);
    Route::get('/admin/communities/create', [CommunityController::class, 'create']);
    Route::get('/admin/communities/{id}/edit', [CommunityController::class, 'edit']);
    Route::post('/admin/communities', [CommunityController::class, 'store']);
    Route::post('/admin/communities/{id}/update', [CommunityController::class, 'update']);
    Route::get('/admin/communities/{id}/delete', [CommunityController::class, 'deleteConfirm']);
    Route::delete('/admin/communities/{id}', [CommunityController::class, 'destroy']);

    Route::get('/admin/requirements', [RequirementController::class, 'index']);
    Route::get('/admin/requirements/community/{communityName}', [RequirementController::class, 'communityRequirements']);
    Route::get('/admin/requirements/create', [RequirementController::class, 'create']);
    Route::post('/admin/requirements', [RequirementController::class, 'store']);
    Route::get('/admin/requirements/{id}/edit', [RequirementController::class, 'edit']);
    Route::post('/admin/requirements/{id}/update', [RequirementController::class, 'update']);
    Route::delete('/admin/requirements/{id}', [RequirementController::class, 'destroy']);

    Route::get('/admin/requests', [AdminController::class, 'requests']);
    Route::get('/admin/requests/status/{status}', [AdminController::class, 'requestsByStatus']);
    Route::get('/admin/requests/{id}/reject-form', [AdminController::class, 'rejectForm']);
    Route::get('/admin/requests/{id}', [AdminController::class, 'viewRequest']);
    Route::post('/admin/requests/{id}/approve', [AdminController::class, 'approve']);
    Route::post('/admin/requests/{id}/reject', [AdminController::class, 'reject']);
    Route::get('/admin/feedbacks', [AdminController::class, 'feedbacks']);
});

Route::middleware(['auth', 'user'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard']);
    Route::get('/user/communities', [CommunityController::class, 'userIndex']);
    Route::get('/user/communities/{id}', [CommunityController::class, 'userShow']);
    Route::get('/user/join/{id}', [JoinController::class, 'form']);
    Route::post('/user/join/{id}', [JoinController::class, 'submit']);
    Route::get('/user/my-requests', [UserController::class, 'myRequests']);
    Route::post('/user/requests/{id}/cancel', [UserController::class, 'cancelRequest']);
    Route::get('/user/leave/{id}', [UserController::class, 'leaveForm']);
    Route::post('/user/leave/{id}', [UserController::class, 'leaveSubmit']);
    Route::get('/user/history', [UserController::class, 'history']);
    
    Route::get('/user/communities/{id}/feedback', [UserController::class, 'feedbackForm']);
    Route::post('/user/communities/{id}/feedback', [UserController::class, 'submitFeedback']);
});