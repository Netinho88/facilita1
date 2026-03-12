<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminSecurityController;
use App\Http\Controllers\Admin\SystemSettingsController;
use App\Http\Controllers\Admin\HospitalAdminController;
use App\Http\Controllers\Admin\FacilitaVida\AdminAuditController;
use App\Http\Controllers\Admin\FacilitaVida\AdminDashboardController;
use App\Http\Controllers\Admin\FacilitaVida\AdminEmergencyController;
use App\Http\Controllers\Admin\FacilitaVida\AdminHospitalController;
use App\Http\Controllers\Admin\FacilitaVida\AdminPointsController;
use App\Http\Controllers\Admin\FacilitaVida\AdminSettingsController;
use App\Http\Controllers\Admin\AdminWalletController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Company\CompanyProductController;
use App\Http\Controllers\Company\MyCompanyController;
use App\Http\Controllers\Dashboard\FeedController;
use App\Http\Controllers\Dashboard\DashboardRedirectController;
use App\Http\Controllers\Dashboard\OverviewController;
use App\Http\Controllers\Dashboard\UserLocationController;
use App\Http\Controllers\Dashboard\SearchController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\FacilitaVida\AdvancedAppointmentController;
use App\Http\Controllers\FacilitaVida\BloodStockController;
use App\Http\Controllers\FacilitaVida\DonationResponseController;
use App\Http\Controllers\FacilitaVida\DonationRequestController;
use App\Http\Controllers\FacilitaVida\DonorController;
use App\Http\Controllers\FacilitaVida\FacilitaVidaController;
use App\Http\Controllers\FacilitaVida\HospitalDashboardController;
use App\Http\Controllers\FacilitaVida\HospitalNetworkController;
use App\Http\Controllers\FacilitaVida\HospitalMedicationController;
use App\Http\Controllers\FacilitaVida\HospitalPharmacyController;
use App\Http\Controllers\FacilitaVida\MedicalDocumentController;
use App\Http\Controllers\FacilitaVida\PrescriptionValidationController;
use App\Http\Controllers\FacilitaVida\PrescriptionController;
use App\Http\Controllers\FacilitaVida\ReviewController;
use App\Http\Controllers\FacilitaVida\SpecialistController;
use App\Http\Controllers\FacilitaVida\TeleconsultationController;
use App\Http\Controllers\FacilitaVida\TriageController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderHistoryController;
use App\Http\Controllers\PublicProfileController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\NeedyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::view('/', 'welcome')->middleware('guest')->name('welcome');
Route::get('/perfil/{user}', [PublicProfileController::class, 'show'])->name('profile.public');

Route::middleware(['auth'])->group(function () {
    Route::post('/perfil/{user}/seguir', [PublicProfileController::class, 'toggleFollow'])->name('profile.follow.toggle');
    Route::get('/dashboard', DashboardRedirectController::class)->name('dashboard');
    Route::get('/dashboard/home', [FeedController::class, 'home'])->name('home.index');
    Route::view('/dashboard/company', 'dashboard.company')->name('company.dashboard');
    Route::get('/dashboard/overview', OverviewController::class)->name('overview.index');
    Route::get('/facilita-vida', [FacilitaVidaController::class, 'index'])->name('facilita-vida.index');
    Route::get('/facilita-vida/triagem-inteligente', [TriageController::class, 'create'])
        ->middleware('triage.access')
        ->name('facilita-vida.triage.create');
    Route::post('/facilita-vida/triagem-inteligente', [TriageController::class, 'store'])
        ->middleware(['triage.access', 'throttle:triage'])
        ->name('facilita-vida.triage.store');
    Route::get('/facilita-vida/minhas-consultas', [AdvancedAppointmentController::class, 'myAppointments'])->name('facilita-vida.my-appointments');
    Route::delete('/facilita-vida/triagens/{triageSession}', [AdvancedAppointmentController::class, 'dismissTriage'])->name('facilita-vida.triage.dismiss');
    Route::get('/facilita-vida/ranking', [DonorController::class, 'ranking'])->name('facilita-vida.ranking');
    Route::get('/facilita-vida/ranking/{provincia}', [DonorController::class, 'ranking'])->name('facilita-vida.ranking.province');
    Route::post('/facilita-vida/emergencies/{donationRequest}/response', [DonationResponseController::class, 'store'])->name('facilita-vida.emergencies.response');
    Route::view('/hospital/pending', 'hospital.pending')->name('hospital.pending');

    Route::get('/dashboard/needy', [NeedyController::class, 'index'])->name('needy.index');
    Route::post('/dashboard/needy/{user}/donate', [NeedyController::class, 'donate'])->name('needy.donate');
    Route::view('/dashboard/blood', 'dashboard.blood')->name('blood.index');
    Route::get('/dashboard/search', [SearchController::class, 'global'])->name('search.global');
    Route::post('/dashboard/location', [UserLocationController::class, 'update'])->name('location.update');
    Route::get('/dashboard/companies', [FeedController::class, 'companies'])->name('companies.index');
    Route::get('/dashboard/purchases', [OrderHistoryController::class, 'purchases'])->name('orders.purchases');
    Route::get('/dashboard/sales', [OrderHistoryController::class, 'sales'])->name('orders.sales');
    Route::get('/dashboard/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/dashboard/cart/count', [CartController::class, 'count'])->name('cart.count');
    Route::post('/dashboard/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/dashboard/cart/buy-now/{product}', [CartController::class, 'buyNow'])->name('cart.buyNow');
    Route::post('/dashboard/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/dashboard/cart/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/dashboard/cart/delivery-estimate', [CartController::class, 'estimateCartDeliveryTotal'])->name('cart.delivery.estimate');
    Route::post('/dashboard/offers/{product}', [OfferController::class, 'create'])->name('offers.create');
    Route::post('/dashboard/offers/{offer}/accept', [OfferController::class, 'accept'])->name('offers.accept');
    Route::post('/dashboard/offers/{offer}/reject', [OfferController::class, 'reject'])->name('offers.reject');
    Route::post('/dashboard/orders/{order}/confirm', [OrderController::class, 'confirmPayment'])->name('orders.confirm');
    Route::post('/dashboard/orders/{order}/reject', [OrderController::class, 'reject'])->name('orders.reject');
    Route::get('/dashboard/orders-pending-count', [OrderController::class, 'pendingCount'])->name('orders.pendingCount');
    Route::post('/dashboard/orders/{order}/delete-buyer', [OrderController::class, 'destroyBuyer'])->name('orders.deleteBuyer');
    Route::post('/dashboard/orders/{order}/delete-seller', [OrderController::class, 'destroySeller'])->name('orders.deleteSeller');
    Route::get('/dashboard/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/dashboard/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/dashboard/chat/start', [ChatController::class, 'start'])->name('chat.start');
    Route::post('/dashboard/chat/{conversation}/messages', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/dashboard/chat/{conversation}/messages', [ChatController::class, 'poll'])->name('chat.poll');
    Route::delete('/dashboard/chat/messages/{message}', [ChatController::class, 'deleteMessage'])->name('chat.deleteMessage');
    Route::get('/dashboard/chat-unread', [ChatController::class, 'unreadCount'])->name('chat.unread');
    Route::get('/dashboard/my-company', [MyCompanyController::class, 'show'])->name('my-company.index');
    Route::put('/dashboard/my-company', [MyCompanyController::class, 'update'])->name('my-company.update');
    Route::get('/dashboard/my-company/products', [CompanyProductController::class, 'index'])->name('my-company.products.index');
    Route::post('/dashboard/my-company/products', [CompanyProductController::class, 'store'])->name('my-company.products.store');
    Route::get('/dashboard/my-company/products/{product}/edit', [CompanyProductController::class, 'edit'])->name('my-company.products.edit');
    Route::put('/dashboard/my-company/products/{product}', [CompanyProductController::class, 'update'])->name('my-company.products.update');
    Route::delete('/dashboard/my-company/products/{product}', [CompanyProductController::class, 'destroy'])->name('my-company.products.destroy');
    Route::get('/dashboard/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::post('/dashboard/wallet/pin', [WalletController::class, 'updatePin'])->name('wallet.pin');
    Route::post('/dashboard/wallet/pin/code', [WalletController::class, 'sendPinCode'])->name('wallet.pin.code');
    Route::post('/dashboard/wallet/pin/verify', [WalletController::class, 'verifyPin'])->name('wallet.pin.verify');
    Route::view('/dashboard/entertainment', 'dashboard.entertainment')->name('entertainment.index');
    Route::get('/dashboard/profile', [ProfileController::class, 'edit'])->name('profile.index');
    Route::put('/dashboard/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/dashboard/profile/company', [ProfileController::class, 'createCompany'])->name('profile.company.create');
    Route::delete('/dashboard/profile/company', [ProfileController::class, 'destroyCompany'])->name('profile.company.destroy');
    Route::get('/lojas/{company}', [MarketplaceController::class, 'companyProfile'])->name('market.company.profile');
    Route::post('/products/{product}/review', [MarketplaceController::class, 'reviewProduct'])->name('market.products.review');
    Route::post('/products/{product}/react', [MarketplaceController::class, 'reactProduct'])->name('market.products.react');

    Route::prefix('hospital')->name('hospital.')->middleware(['hospital.verified'])->group(function () {
        Route::get('/dashboard', [HospitalDashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/blood-groups', [HospitalDashboardController::class, 'bloodGroups'])->name('blood-groups');
        Route::get('/settings', [HospitalDashboardController::class, 'settings'])->name('settings');
        Route::put('/settings', [HospitalDashboardController::class, 'updateSettings'])->name('settings.update');
        Route::get('/logs', [HospitalDashboardController::class, 'logs'])->name('logs');

        Route::get('/specialists', [SpecialistController::class, 'index'])->name('specialists.index');
        Route::post('/specialists', [SpecialistController::class, 'store'])->name('specialists.store');
        Route::put('/specialists/{specialist}', [SpecialistController::class, 'update'])->name('specialists.update');
        Route::post('/specialists/{specialist}/toggle', [SpecialistController::class, 'toggle'])->name('specialists.toggle');
        Route::delete('/specialists/{specialist}', [SpecialistController::class, 'destroy'])->name('specialists.destroy');

        Route::get('/blood-stocks', [BloodStockController::class, 'index'])->name('blood-stocks.index');
        Route::post('/blood-stocks', [BloodStockController::class, 'upsert'])->name('blood-stocks.upsert');

        Route::get('/emergencies', [DonationRequestController::class, 'index'])->name('emergencies.index');
        Route::post('/emergencies', [DonationRequestController::class, 'store'])->name('emergencies.store');
        Route::post('/emergencies/{donationRequest}/close', [DonationRequestController::class, 'close'])->name('emergencies.close');
        Route::get('/emergencies/{donationRequest}/match', [DonationRequestController::class, 'match'])->name('emergencies.match');
        Route::put('/emergency-responses/{donationResponse}', [DonationResponseController::class, 'updateStatus'])->name('emergency-responses.status');
        Route::post('/emergency-responses/{donationResponse}/confirm-donation', [DonationResponseController::class, 'confirmDonation'])->name('emergency-responses.confirm-donation');

        Route::get('/appointments', [AdvancedAppointmentController::class, 'index'])->name('appointments.index');
        Route::put('/appointments/{appointment}/status', [AdvancedAppointmentController::class, 'updateStatus'])->name('appointments.status');
        Route::post('/appointments/{appointment}/prescriptions', [PrescriptionController::class, 'store'])->name('appointments.prescriptions.store');

        Route::get('/teleconsultations', [TeleconsultationController::class, 'index'])->name('teleconsultations.index');
        Route::post('/teleconsultations', [TeleconsultationController::class, 'store'])->name('teleconsultations.store');
        Route::put('/teleconsultations/{teleconsultation}', [TeleconsultationController::class, 'updateStatus'])->name('teleconsultations.update');
        Route::post('/teleconsultations/{teleconsultation}/start', [TeleconsultationController::class, 'startRoom'])->name('teleconsultations.start');
        Route::post('/teleconsultations/{teleconsultation}/end', [TeleconsultationController::class, 'endRoom'])->name('teleconsultations.end');
        Route::post('/teleconsultations/{teleconsultation}/summary', [TeleconsultationController::class, 'saveSummary'])->name('teleconsultations.summary');
        Route::post('/teleconsultations/{teleconsultation}/prescription', [TeleconsultationController::class, 'createPrescription'])->name('teleconsultations.prescription');

        Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
        Route::get('/pharmacies', [HospitalPharmacyController::class, 'index'])->name('pharmacies.index');
        Route::post('/pharmacies', [HospitalPharmacyController::class, 'store'])->name('pharmacies.store');
        Route::put('/pharmacies/{hospitalPharmacy}', [HospitalPharmacyController::class, 'update'])->name('pharmacies.update');
        Route::post('/pharmacies/{hospitalPharmacy}/toggle', [HospitalPharmacyController::class, 'toggle'])->name('pharmacies.toggle');
        Route::get('/medications', [HospitalMedicationController::class, 'index'])->name('medications.index');
        Route::post('/medications', [HospitalMedicationController::class, 'store'])->name('medications.store');
        Route::put('/medications/{hospitalMedication}', [HospitalMedicationController::class, 'update'])->name('medications.update');
        Route::post('/medications/{hospitalMedication}/toggle', [HospitalMedicationController::class, 'toggle'])->name('medications.toggle');
        Route::get('/prescriptions/pending', [PrescriptionValidationController::class, 'pending'])->name('prescriptions.pending');
        Route::post('/prescriptions/validate', [PrescriptionValidationController::class, 'validateByCode'])->name('prescriptions.validate');
        Route::post('/prescriptions/{prescription}/use', [PrescriptionValidationController::class, 'markUsed'])->name('prescriptions.use');
        Route::get('/prescriptions/validations', [PrescriptionValidationController::class, 'history'])->name('prescriptions.validations');
        Route::get('/network', [HospitalNetworkController::class, 'index'])->name('network');
    });

    Route::get('/hospital/{hospital}/appointments/create', [AdvancedAppointmentController::class, 'create'])->name('hospital.appointments.create');
    Route::post('/hospital/{hospital}/appointments', [AdvancedAppointmentController::class, 'store'])->name('hospital.appointments.store');
    Route::get('/appointments/{appointment}/documents', [MedicalDocumentController::class, 'index'])->name('appointments.documents');
    Route::post('/appointments/{appointment}/documents', [MedicalDocumentController::class, 'store'])->name('appointments.documents.store');
    Route::post('/appointments/{appointment}/reviews', [ReviewController::class, 'store'])->name('appointments.reviews.store');
    Route::get('/teleconsultations/{teleconsultation}', [TeleconsultationController::class, 'show'])
        ->middleware('teleconsultation.access')
        ->name('hospital.teleconsultations.show');
    Route::post('/teleconsultations/{teleconsultation}/messages', [TeleconsultationController::class, 'sendMessage'])
        ->middleware('teleconsultation.access')
        ->name('hospital.teleconsultations.messages.send');
    Route::get('/teleconsultations/{teleconsultation}/messages', [TeleconsultationController::class, 'messages'])
        ->middleware('teleconsultation.access')
        ->name('hospital.teleconsultations.messages.index');
    Route::get('/teleconsultations/{teleconsultation}/prescription/download', [TeleconsultationController::class, 'downloadPrescription'])
        ->middleware('teleconsultation.access')
        ->name('hospital.teleconsultations.prescription.download');
    Route::get('/medical-documents/{medicalDocument}/download', [MedicalDocumentController::class, 'download'])->name('medical-documents.download');
    Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');

    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::get('/companies', [AdminController::class, 'companies'])->name('companies');
        Route::get('/hospitals', [HospitalAdminController::class, 'index'])->name('hospitals');
        Route::post('/hospitals/{hospital}/approve', [HospitalAdminController::class, 'approve'])->name('hospitals.approve');
        Route::post('/hospitals/{hospital}/reject', [HospitalAdminController::class, 'reject'])->name('hospitals.reject');
        Route::get('/needy', [AdminController::class, 'needy'])->name('needy');
        Route::get('/auditoria-geral', [AdminController::class, 'auditIndex'])->name('audit.index');
        Route::post('/auditoria-geral/unlock', [AdminController::class, 'auditUnlock'])->name('audit.unlock');
        Route::post('/auditoria-geral/lock', [AdminController::class, 'auditLock'])->name('audit.lock');
        Route::get('/auditoria-geral/export', [AdminController::class, 'auditExport'])->name('audit.export');
        Route::get('/wallets', [AdminWalletController::class, 'index'])->name('wallets');
        Route::get('/security', [AdminSecurityController::class, 'index'])->name('security');
        Route::post('/security/admin-key/send-otp', [AdminSecurityController::class, 'sendAdminKeyOtp'])->name('security.admin-key.send-otp');
        Route::post('/security/admin-key', [AdminSecurityController::class, 'updateAdminKey'])->name('security.admin-key.update');
        Route::post('/wallets/deposit', [AdminWalletController::class, 'deposit'])->name('wallets.deposit');
        Route::post('/wallets/send-2fa-code', [AdminWalletController::class, 'sendDepositCode'])->name('wallets.send-2fa-code');
        Route::post('/wallets/{user}/reset-pin', [AdminWalletController::class, 'resetPin'])->name('wallets.resetPin');
        Route::get('/settings/system', [SystemSettingsController::class, 'edit'])->name('settings.system.edit');
        Route::put('/settings/system', [SystemSettingsController::class, 'update'])->name('settings.system.update');
    });

    Route::prefix('admin/facilita-vida')->name('admin.facilita-vida.')->middleware(['check.admin', 'can:manage-facilita-admin'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/relatorios/provincias/csv', [AdminDashboardController::class, 'exportProvinceCsv'])->name('reports.provinces.csv');
        Route::get('/relatorios/provincias/pdf', [AdminDashboardController::class, 'exportProvincePdf'])->name('reports.provinces.pdf');

        Route::get('/hospitais', [AdminHospitalController::class, 'index'])->name('hospitals.index');
        Route::get('/hospitais/{hospital}', [AdminHospitalController::class, 'show'])->name('hospitals.show');
        Route::post('/hospitais/{hospital}/aprovar', [AdminHospitalController::class, 'approve'])->name('hospitals.approve');
        Route::post('/hospitais/{hospital}/rejeitar', [AdminHospitalController::class, 'reject'])->name('hospitals.reject');
        Route::post('/hospitais/{hospital}/suspender', [AdminHospitalController::class, 'suspend'])->name('hospitals.suspend');
        Route::post('/hospitais/{hospital}/reativar', [AdminHospitalController::class, 'reactivate'])->name('hospitals.reactivate');

        Route::get('/emergencias', [AdminEmergencyController::class, 'index'])->name('emergencies.index');
        Route::post('/emergencias/{donationRequest}/encerrar', [AdminEmergencyController::class, 'close'])->name('emergencies.close');

        Route::get('/configuracoes', [AdminSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/configuracoes', [AdminSettingsController::class, 'update'])->name('settings.update');

        Route::get('/auditoria', [AdminAuditController::class, 'index'])->name('audit.index');

        Route::get('/pontos', [AdminPointsController::class, 'index'])->name('points.index');
        Route::post('/pontos/{user}/ajustar', [AdminPointsController::class, 'adjust'])->name('points.adjust');
    });
});

Route::get('/hospital/{id}', [HospitalDashboardController::class, 'publicShow'])->name('hospital.public');

require __DIR__.'/auth.php';
