<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\CarController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\StaffBookingController;
use App\Http\Controllers\CustomerBookingController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\ProfileController; 
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Car;
use App\Models\House;
use App\Models\User;
use App\Models\ActivityLog;
use App\Models\Setting;

// PUBLIC ROUTES
Route::get('/', [CatalogController::class, 'landing'])->name('home');
Route::get('/cars', [CatalogController::class, 'cars'])->name('cars.index');
Route::get('/houses', [CatalogController::class, 'houses'])->name('houses.index');

// Every "Rent" button goes through here: guests must log in first
Route::get('/rent/{type}/{id}', [CatalogController::class, 'rent'])->name('rent');

// AUTHENTICATED ROUTES
Route::middleware(['auth'])->group(function () {
    Route::get('/book/{type}/{id}', [BookingController::class, 'create'])->name('book.create');
    Route::post('/book/{type}/{id}', [BookingController::class, 'store'])->name('book.store');
    
    Route::get('/my-bookings/{id}/confirmation', [CustomerBookingController::class, 'confirmation'])->name('customer.booking.confirmation');
    Route::post('/my-bookings/{id}/cancel', [CustomerBookingController::class, 'cancel'])->name('customer.booking.cancel');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'staff') {
            if ($user->is_approved) return redirect()->route('staff.dashboard');
            Auth::logout();
            return redirect('/login')->with('status', 'Your Manager account is pending Admin approval.');
        }
        return app(CustomerBookingController::class)->dashboard();
    })->name('dashboard');
});

// STAFF ROUTES
Route::middleware(['auth', 'staff'])->prefix('staff')->group(function () {
    Route::get('/dashboard', [StaffBookingController::class, 'dashboard'])->name('staff.dashboard');
    Route::post('/booking/{id}/approve', [StaffBookingController::class, 'approve'])->name('staff.approve');
    Route::post('/booking/{id}/decline', [StaffBookingController::class, 'decline'])->name('staff.decline');

    // Lookups
    Route::get('/inventory', [StaffBookingController::class, 'inventory'])->name('staff.inventory');
    Route::post('/inventory/{type}/{id}/availability', [StaffBookingController::class, 'toggleAvailability'])->name('staff.inventory.toggle');
    Route::get('/customers', [StaffBookingController::class, 'customers'])->name('staff.customers');

    // Service tracking (preparing a booking for the customer)
    Route::get('/booking/{id}', [StaffBookingController::class, 'show'])->name('staff.booking.show');
    Route::post('/booking/{id}/checklist/{key}', [StaffBookingController::class, 'toggleChecklist'])->name('staff.booking.checklist');
    Route::post('/booking/{id}/advance', [StaffBookingController::class, 'advance'])->name('staff.booking.advance');
    Route::post('/booking/{id}/notes', [StaffBookingController::class, 'updateNotes'])->name('staff.booking.notes');
});

// ADMIN ROUTES
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    
    // Admin Dashboard
    Route::get('/dashboard', function () {
        $totalCars = Car::count();
        $totalHouses = House::count();
        $pendingCount = User::where('role', 'staff')->where('is_approved', false)->count();
        $totalUsers = User::count();

        $revenueData = [];
        $revenueLabels = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenueLabels[] = $month->format('M');
            $revenueData[] = Booking::where('status', 'approved')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('total_price');
        }

        $userData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $userData[] = User::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
        }

        $settings = [
            'site_name' => Setting::get('site_name', 'RentHUB'),
            'site_email' => Setting::get('site_email', 'support@renthub.com'),
            'site_phone' => Setting::get('site_phone', '+63 912 345 6789'),
            'site_address' => Setting::get('site_address', 'Manila, Philippines'),
            'commission_rate' => Setting::get('commission_rate', '10'),
        ];
        $commissionEarned = Booking::where('status', 'approved')->sum('total_price') * ((float) $settings['commission_rate'] / 100);

        return view('admin.dashboard', compact('totalCars', 'totalHouses', 'pendingCount', 'totalUsers', 'revenueLabels', 'revenueData', 'userData', 'settings', 'commissionEarned'));
    })->name('admin.dashboard');

    // Manage Bookings
    Route::get('/bookings', function (Request $request) {
        $search = $request->input('search');
        $query = Booking::with('user')->latest();

        if ($search) {
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            })->orWhere('status', 'like', "%{$search}%");
        }

        $bookings = $query->get();
        $totalRevenue = Booking::where('status', 'approved')->sum('total_price');
        $pendingRevenue = Booking::where('status', 'pending')->sum('total_price');
        return view('admin.bookings.index', compact('bookings', 'totalRevenue', 'pendingRevenue', 'search'));
    })->name('admin.bookings.index');

    // Update Booking Status (WITH LOG)
    Route::post('/bookings/{id}/status', function (Request $request, $id) {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);
        if ($request->status === 'approved' && $booking->service_stage === 'new') {
            $booking->update(['service_stage' => 'confirmed', 'confirmed_at' => now(), 'checklist' => []]);
        }
        ActivityLog::record('Booking Updated', 'Admin changed booking #' . $id . ' status to ' . $request->status);
        return redirect()->back()->with('success', 'Booking status updated.');
    })->name('admin.bookings.status');

    // Manage Users
    Route::get('/users', function (Request $request) {
        $search = $request->input('search');
        $staffQuery = User::where('role', 'staff')->latest();
        $customerQuery = User::where('role', 'customer')->latest();

        if ($search) {
            $staffQuery->where(function($q) use ($search) { $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"); });
            $customerQuery->where(function($q) use ($search) { $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"); });
        }

        $staff = $staffQuery->get();
        $customers = $customerQuery->get();
        return view('admin.users.index', compact('staff', 'customers', 'search'));
    })->name('admin.users.index');

    // Approve User (WITH LOG)
    Route::post('/users/{id}/approve', function ($id) {
        $user = User::findOrFail($id);
        $user->update(['is_approved' => true]);
        ActivityLog::record('Manager Approved', 'Approved manager account for: ' . $user->name);
        return redirect()->back()->with('success', 'Manager approved!');
    })->name('admin.users.approve');

    // Reject/Delete User (WITH LOG)
    Route::delete('/users/{id}/reject', function ($id) {
        $user = User::findOrFail($id);
        $name = $user->name;
        $user->delete();
        ActivityLog::record('User Removed', 'Removed user account: ' . $name);
        return redirect()->back()->with('success', 'User removed.');
    })->name('admin.users.reject');

    // Activity Logs Page
    Route::get('/logs', function () {
        $logs = ActivityLog::with('user')->latest()->get();
        return view('admin.logs.index', compact('logs'));
    })->name('admin.logs.index');

    // --- SETTINGS PAGE ---
    Route::get('/settings', function () {
        $settings = [
            'site_name' => Setting::get('site_name', 'RentHUB'),
            'site_email' => Setting::get('site_email', 'support@renthub.com'),
            'site_phone' => Setting::get('site_phone', '+63 912 345 6789'),
            'site_address' => Setting::get('site_address', 'Manila, Philippines'),
            'commission_rate' => Setting::get('commission_rate', '10'),
        ];
        return view('admin.settings.index', compact('settings'));
    })->name('admin.settings.index');

    // Save Settings (WITH LOG)
    Route::post('/settings', function (Request $request) {
        Setting::set('site_name', $request->site_name);
        Setting::set('site_email', $request->site_email);
        Setting::set('site_phone', $request->site_phone);
        Setting::set('site_address', $request->site_address);
        Setting::set('commission_rate', $request->commission_rate);

        ActivityLog::record('Settings Updated', 'Admin updated the global platform settings.');

        return redirect()->back()->with('success', 'Settings saved successfully!');
    })->name('admin.settings.update');

    // Cars CRUD
    Route::resource('cars', App\Http\Controllers\Admin\CarController::class)->names('admin.cars');
    Route::post('/cars/{id}/restore', [App\Http\Controllers\Admin\CarController::class, 'restore'])->name('admin.cars.restore');
    Route::delete('/cars/{id}/force-delete', [App\Http\Controllers\Admin\CarController::class, 'forceDelete'])->name('admin.cars.forceDelete');

    // Houses CRUD
    Route::resource('houses', App\Http\Controllers\Admin\HouseController::class)->names('admin.houses');
    Route::post('/houses/{id}/restore', [App\Http\Controllers\Admin\HouseController::class, 'restore'])->name('admin.houses.restore');
    Route::delete('/houses/{id}/force-delete', [App\Http\Controllers\Admin\HouseController::class, 'forceDelete'])->name('admin.houses.forceDelete');
});

require __DIR__.'/auth.php';