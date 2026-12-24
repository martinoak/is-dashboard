<?php

use App\Http\Middleware\RequireTwoFactorForAgency;
use App\Livewire\Account;
use App\Livewire\Admin;
use App\Livewire\Auth;
use App\Livewire\Portal;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::livewire('/login', Auth\Login::class)->name('login');
    Route::livewire('/register', Auth\Register::class)->name('register');
    Route::livewire('/forgot-password', Auth\ForgotPassword::class)->name('password.request');
    Route::livewire('/reset-password/{token}', Auth\ResetPassword::class)->name('password.reset');
    Route::livewire('/two-factor-challenge', Auth\TwoFactorChallenge::class)->name('two-factor.login');
    Route::livewire('/invitation/{user}', Auth\AcceptInvitation::class)->name('invitation.accept')->middleware('signed');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route(auth()->user()->role->homeRoute()))->name('home');
    Route::livewire('/email/verify', Auth\VerifyEmail::class)->name('verification.notice');
    Route::livewire('/user/confirm-password', Auth\ConfirmPassword::class)->name('password.confirm');
    Route::livewire('/security', Account\Security::class)->name('security')->middleware('verified');

    Route::middleware(['role:admin', 'verified', RequireTwoFactorForAgency::class])->prefix('admin')->name('admin.')->group(function () {
        Route::livewire('/', Admin\Dashboard::class)->name('dashboard');

        Route::livewire('/surrogates', Admin\Surrogates\Index::class)->name('surrogates.index');
        Route::livewire('/surrogates/create', Admin\Surrogates\Edit::class)->name('surrogates.create');
        Route::livewire('/surrogates/{surrogate}', Admin\Surrogates\Show::class)->name('surrogates.show');
        Route::livewire('/surrogates/{surrogate}/edit', Admin\Surrogates\Edit::class)->name('surrogates.edit');

        Route::livewire('/parents', Admin\Parents\Index::class)->name('parents.index');
        Route::livewire('/parents/create', Admin\Parents\Edit::class)->name('parents.create');
        Route::livewire('/parents/{parent}', Admin\Parents\Show::class)->name('parents.show');
        Route::livewire('/parents/{parent}/edit', Admin\Parents\Edit::class)->name('parents.edit');

        Route::livewire('/matches', Admin\Journeys\Index::class)->name('journeys.index');
        Route::livewire('/matches/{journey}', Admin\Journeys\Show::class)->name('journeys.show');

        Route::livewire('/messages', Admin\Messages::class)->name('messages');
        Route::livewire('/schedule', Admin\Schedule::class)->name('schedule');
        Route::livewire('/todos', Admin\Tasks::class)->name('tasks');
    });

    Route::middleware(['role:surrogate,parent', 'verified'])->prefix('portal')->name('portal.')->group(function () {
        Route::livewire('/', Portal\Dashboard::class)->name('dashboard');
        Route::livewire('/messages', Portal\Messages::class)->name('messages');
        Route::livewire('/profile', Portal\Profile::class)->name('profile');
        Route::livewire('/questionnaire', Portal\Questionnaire::class)->name('questionnaire')->middleware('role:surrogate');
        Route::livewire('/surrogates', Portal\Surrogates::class)->name('surrogates')->middleware('role:parent');
    });
});
