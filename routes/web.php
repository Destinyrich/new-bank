<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\SiteController;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;

/* ------------------------------------------------------------------ public site */
Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/branches', 'branches')->name('branches');
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSend')->middleware('throttle:6,1')->name('contact.send');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/policy/{slug}', 'page')->name('page');
    Route::post('/subscribe', 'subscribe')->middleware('throttle:6,1')->name('subscribe');
    Route::get('/lang/{code}', [SiteController::class, 'locale'])->name('locale');

    Route::post('/cookie-accept', 'cookie')->name('cookie.accept');
});

/* ------------------------------------------------------------------ customer authentication */
Route::controller(AuthController::class)->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/user/login', 'showLogin')->name('login');
        Route::post('/user/login', 'login')->name('login.post');
        Route::get('/user/two-factor', 'showTwoFactor')->name('login.2fa');
        Route::post('/user/two-factor', 'twoFactor')->name('login.2fa.post');
        Route::get('/user/register', 'showRegister')->name('register');
        Route::post('/user/register', 'register')->name('register.post');
        Route::get('/user/forgot-password', 'showForgot')->name('password.request');
        Route::post('/user/forgot-password', 'sendReset')->middleware('throttle:5,1')->name('password.email');
        Route::get('/user/reset-password/{token}', 'showReset')->name('password.reset');
        Route::post('/user/reset-password', 'reset')->name('password.update');
        Route::get('/user/social/{provider}', 'socialRedirect')->name('social.redirect');
        Route::get('/user/social/{provider}/callback', 'socialCallback')->name('social.callback');
    });
    Route::post('/user/logout', 'logout')->name('logout');

    Route::middleware('auth')->prefix('user')->name('user.')->group(function () {
        Route::get('/verify/{type}', 'showVerify')->name('verify');
        Route::post('/verify/{type}', 'verify')->name('verify.post');
        Route::post('/verify/{type}/resend', 'resendVerify')->name('verify.resend');
        Route::get('/complete-profile', 'showProfileComplete')->name('profile.complete');
        Route::post('/complete-profile', 'profileComplete')->name('profile.complete.post');
    });
});

/* ------------------------------------------------------------------ customer area */
Route::middleware(['auth', 'user.ready'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [User\DashboardController::class, 'index'])->name('dashboard');

    Route::controller(User\ProfileController::class)->group(function () {
        Route::get('/profile', 'profile')->name('profile');
        Route::post('/profile', 'update')->name('profile.update');
        Route::get('/password', 'security')->name('password');
        Route::post('/password', 'password')->name('password.update');
        Route::post('/pin', 'pin')->name('pin.update');
        Route::get('/two-factor-setup', 'twoFactor')->name('2fa');
        Route::post('/two-factor-setup/enable', 'enableTwoFactor')->name('2fa.enable');
        Route::post('/two-factor-setup/disable', 'disableTwoFactor')->name('2fa.disable');
    });

    Route::controller(User\AuthorizeController::class)->prefix('authorize')->name('authorize')->group(function () {
        Route::get('/', 'show')->name('');
        Route::post('/', 'confirm')->name('.confirm');
        Route::post('/resend', 'resend')->name('.resend');
        Route::post('/cancel', 'cancel')->name('.cancel');
    });

    Route::controller(User\FundsController::class)->group(function () {
        Route::get('/deposit', 'depositForm')->name('deposit');
        Route::post('/deposit', 'depositInsert')->name('deposit.insert');
        Route::get('/deposit/manual/{trx}', 'depositManual')->name('deposit.manual');
        Route::post('/deposit/manual/{trx}', 'depositManualSubmit')->name('deposit.manual.submit');
        Route::get('/deposit/history', 'depositHistory')->name('deposit.history');
        Route::get('/withdraw', 'withdrawForm')->name('withdraw');
        Route::post('/withdraw', 'withdrawSubmit')->name('withdraw.submit');
        Route::get('/withdraw/history', 'withdrawHistory')->name('withdraw.history');
    });

    Route::controller(User\SchemesController::class)->group(function () {
        Route::get('/fdr/plans', 'fdrPlans')->name('fdr.plans');
        Route::post('/fdr/apply', 'fdrApply')->name('fdr.apply');
        Route::get('/fdr', 'fdrIndex')->name('fdr.index');
        Route::get('/fdr/{fdr}', 'fdrShow')->name('fdr.show');
        Route::post('/fdr/{fdr}/close', 'fdrClose')->name('fdr.close');

        Route::get('/dps/plans', 'dpsPlans')->name('dps.plans');
        Route::post('/dps/apply', 'dpsApply')->name('dps.apply');
        Route::get('/dps', 'dpsIndex')->name('dps.index');
        Route::get('/dps/{dps}', 'dpsShow')->name('dps.show');
        Route::post('/dps/{dps}/pay', 'dpsPay')->name('dps.pay');
        Route::post('/dps/{dps}/withdraw', 'dpsWithdraw')->name('dps.withdraw');

        Route::get('/loan/plans', 'loanPlans')->name('loan.plans');
        Route::post('/loan/apply', 'loanApply')->name('loan.apply');
        Route::get('/loans', 'loanIndex')->name('loans.index');
        Route::get('/loans/{loan}', 'loanShow')->name('loans.show');
        Route::post('/loans/{loan}/pay', 'loanPay')->name('loans.pay');
    });

    Route::get('/top-up', [User\TopupController::class, 'index'])->name('topup');
    Route::post('/top-up', [User\TopupController::class, 'store'])->name('topup.store');

    Route::controller(User\TransferController::class)->prefix('transfer')->name('transfer.')->group(function () {
        Route::get('/history', 'history')->name('history');
        Route::get('/own-bank', 'own')->name('own');
        Route::post('/own-bank', 'ownStore')->name('own.store');
        Route::get('/other-bank', 'other')->name('other');
        Route::post('/other-bank', 'otherStore')->name('other.store');
        Route::get('/wire', 'wire')->name('wire');
        Route::post('/wire', 'wireStore')->name('wire.store');
    });
    Route::controller(User\TransferController::class)->prefix('beneficiaries')->name('beneficiaries')->group(function () {
        Route::get('/lookup', 'lookup')->name('.lookup');
        Route::get('/{type}', 'beneficiaries')->whereIn('type', ['own', 'other'])->name('');
        Route::post('/{type}', 'beneficiaryStore')->whereIn('type', ['own', 'other'])->name('.store');
        Route::delete('/{beneficiary}', 'beneficiaryDestroy')->name('.destroy');
    });

    Route::get('/transactions', [User\TransactionController::class, 'index'])->name('transactions');
    Route::get('/statement', [User\TransactionController::class, 'statement'])->name('statement');
    Route::post('/statement/download', [User\TransactionController::class, 'download'])->name('statement.download');
    Route::get('/referral', [User\ReferralController::class, 'index'])->name('referral');

    Route::controller(User\TicketController::class)->prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/new', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{ticket}', 'show')->name('show');
        Route::post('/{ticket}/reply', 'reply')->name('reply');
        Route::post('/{ticket}/close', 'close')->name('close');
        Route::get('/file/{message}/{i}', 'download')->name('download');
    });
});

/* ------------------------------------------------------------------ admin panel */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Admin\AuthController::class, 'login'])->name('login.post');

    Route::middleware('admin')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [Admin\AuthController::class, 'profile'])->name('profile');
        Route::post('/profile', [Admin\AuthController::class, 'profileUpdate'])->name('profile.update');

        Route::controller(Admin\UserController::class)->group(function () {
            Route::get('/users/list/{filter?}', 'index')->name('users');
            Route::get('/users/{user}', 'show')->name('users.show');
            Route::post('/users/{user}', 'update')->name('users.update');
            Route::post('/users/{user}/balance', 'balance')->name('users.balance');
            Route::post('/users/{user}/status', 'status')->name('users.status');
            Route::post('/users/{user}/email', 'email')->name('users.email');
            Route::post('/users/{user}/login', 'loginAs')->name('users.login');
            Route::get('/login-history', 'logins')->name('logins');
        });

        Route::controller(Admin\FinanceController::class)->group(function () {
            Route::get('/deposits/{status?}', 'deposits')->name('deposits');
            Route::post('/deposit/{deposit}/approve', 'depositApprove')->name('deposit.approve');
            Route::post('/deposit/{deposit}/reject', 'depositReject')->name('deposit.reject');
            Route::get('/withdrawals/{status?}', 'withdrawals')->name('withdrawals');
            Route::post('/withdrawal/{withdrawal}/approve', 'withdrawalApprove')->name('withdrawal.approve');
            Route::post('/withdrawal/{withdrawal}/reject', 'withdrawalReject')->name('withdrawal.reject');
            Route::get('/transfers', 'transfers')->name('transfers');
            Route::post('/transfer/{transfer}/approve', 'transferApprove')->name('transfer.approve');
            Route::post('/transfer/{transfer}/reject', 'transferReject')->name('transfer.reject');
            Route::get('/topups/{status?}', 'topups')->name('topups');
            Route::post('/topup/{topup}/approve', 'topupApprove')->name('topup.approve');
            Route::post('/topup/{topup}/reject', 'topupReject')->name('topup.reject');
            Route::get('/loans/{status?}', 'loans')->name('loans');
            Route::get('/loan/{loan}', 'loanShow')->name('loan.show');
            Route::post('/loan/{loan}/approve', 'loanApprove')->name('loan.approve');
            Route::post('/loan/{loan}/reject', 'loanReject')->name('loan.reject');
            Route::get('/fdr-list/{status?}', 'fdrs')->name('fdrs');
            Route::get('/dps-list/{status?}', 'dps')->name('dps');
            Route::get('/transactions', 'transactions')->name('transactions');
        });

        Route::controller(Admin\SupportController::class)->group(function () {
            Route::get('/tickets/{status?}', 'tickets')->name('tickets');
            Route::get('/ticket/{ticket}', 'ticket')->name('ticket');
            Route::post('/ticket/{ticket}/reply', 'reply')->name('ticket.reply');
            Route::post('/ticket/{ticket}/close', 'closeTicket')->name('ticket.close');
            Route::get('/ticket-file/{message}/{i}', 'download')->name('ticket.download');
            Route::get('/messages', 'messages')->name('messages');
            Route::get('/message/{message}', 'message')->name('message');
            Route::post('/message/{message}/reply', 'messageReply')->name('message.reply');
            Route::delete('/message/{message}', 'messageDestroy')->name('message.destroy');
            Route::get('/subscribers', 'subscribers')->name('subscribers');
            Route::get('/subscribers/export', 'subscribersExport')->name('subscribers.export');
            Route::delete('/subscriber/{subscriber}', 'subscriberDestroy')->name('subscriber.destroy');
        });

        Route::controller(Admin\ResourceController::class)->prefix('r/{resource}')->where(['resource' => '[a-z-]+', 'id' => '[0-9]+'])->name('resource.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        Route::middleware('admin:super')->controller(Admin\SettingsController::class)->group(function () {
            Route::get('/settings/{group?}', 'edit')->name('settings');
            Route::post('/settings/{group}', 'update')->name('settings.update');
            Route::post('/run-scheduler', 'runCron')->name('cron.run');
        });
    });
});
