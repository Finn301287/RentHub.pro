<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Overview - RentHUB</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">

    @include('admin._sidebar')

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-y-auto relative">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-orange-500/5 rounded-full blur-[100px] pointer-events-none"></div>

        <header class="bg-[#111111]/80 backdrop-blur-md border-b border-gray-800 p-6 flex justify-between items-center sticky top-0 z-10">
            <h2 class="text-2xl font-bold">Welcome back, <span class="text-orange-500">{{ Auth::user()->name }}</span></h2>
            <div class="flex items-center space-x-4">
                <span class="text-xs bg-gray-800 text-gray-300 px-3 py-1 rounded-full border border-gray-700">Role: <span class="text-orange-500 font-bold uppercase">{{ Auth::user()->role }}</span></span>
                <div class="w-10 h-10 bg-gradient-to-tr from-orange-500 to-yellow-500 rounded-full flex items-center justify-center font-bold text-black border-2 border-[#111]">{{ substr(Auth::user()->name, 0, 1) }}</div>
            </div>
        </header>

        <div class="p-8 max-w-7xl mx-auto w-full">

            <!-- LARGE QUICK ACTIONS (Pushed to the right) -->
            <div class="bg-gradient-to-r from-[#1a1a1a] to-[#222] border border-gray-800 rounded-2xl p-8 mb-8 shadow-2xl flex flex-col md:flex-row items-center gap-6">
                <div>
                    <h3 class="text-2xl font-black text-white mb-2">Quick Actions</h3>
                    <p class="text-gray-400">Manage your inventory instantly. Add new vehicles or properties to the platform.</p>
                </div>
                <!-- Added ml-auto here to push buttons to the right -->
                <div class="flex flex-col sm:flex-row gap-4 w-full md:w-auto ml-auto">
                    <a href="{{ route('admin.cars.create') }}" class="bg-orange-500 hover:bg-orange-600 text-black font-bold py-4 px-8 rounded-xl transition shadow-[0_0_20px_rgba(249,115,22,0.4)] flex justify-center items-center gap-2 text-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Add New Car
                    </a>
                    <a href="{{ route('admin.houses.create') }}" class="bg-white hover:bg-gray-200 text-black font-bold py-4 px-8 rounded-xl transition shadow-xl flex justify-center items-center gap-2 text-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Add New House
                    </a>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 shadow-xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-orange-500/5 rounded-bl-full"></div>
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">Total Cars</h3>
                    <p class="text-4xl font-black text-white">{{ $totalCars }}</p>
                </div>
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 shadow-xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-orange-500/5 rounded-bl-full"></div>
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">Total Houses</h3>
                    <p class="text-4xl font-black text-white">{{ $totalHouses }}</p>
                </div>
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 shadow-xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-orange-500/5 rounded-bl-full"></div>
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">System Users</h3>
                    <p class="text-4xl font-black text-white">{{ $totalUsers }}</p>
                </div>
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 shadow-xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-orange-500/5 rounded-bl-full"></div>
                    <h3 class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">Pending Staff</h3>
                    <p class="text-4xl font-black text-orange-500">{{ $pendingCount }}</p>
                </div>
            </div>

            <!-- CHARTS SECTION -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 shadow-xl relative">
                    <h3 class="text-lg font-bold mb-4">Revenue Overview (Last 6 Months)</h3>
                    <div class="h-64 w-full"><canvas id="revenueChart"></canvas></div>
                </div>
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 shadow-xl relative">
                    <h3 class="text-lg font-bold mb-4">New User Registrations (Last 6 Months)</h3>
                    <div class="h-64 w-full"><canvas id="userChart"></canvas></div>
                </div>
            </div>

            <!-- PLATFORM SETTINGS SUMMARY -->
            <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 shadow-xl mb-8">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-xl font-bold">Platform Settings</h3>
                        <p class="text-gray-400 text-sm mt-1">Current global configuration for your platform.</p>
                    </div>
                    <a href="{{ route('admin.settings.index') }}" class="bg-orange-500 hover:bg-orange-600 text-black font-bold py-2 px-5 rounded-lg text-sm transition">Edit Settings</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="bg-[#222] border border-gray-800 rounded-xl p-4">
                        <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mb-1">Platform Name</p>
                        <p class="font-bold text-white break-words">{{ $settings['site_name'] }}</p>
                    </div>
                    <div class="bg-[#222] border border-gray-800 rounded-xl p-4">
                        <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mb-1">Support Email</p>
                        <p class="font-bold text-white break-words">{{ $settings['site_email'] }}</p>
                    </div>
                    <div class="bg-[#222] border border-gray-800 rounded-xl p-4">
                        <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mb-1">Contact Phone</p>
                        <p class="font-bold text-white break-words">{{ $settings['site_phone'] }}</p>
                    </div>
                    <div class="bg-[#222] border border-gray-800 rounded-xl p-4">
                        <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mb-1">Headquarters</p>
                        <p class="font-bold text-white break-words">{{ $settings['site_address'] }}</p>
                    </div>
                    <div class="bg-[#222] border border-orange-500/20 rounded-xl p-4">
                        <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest mb-1">Commission Rate</p>
                        <p class="font-black text-orange-500 text-2xl">{{ $settings['commission_rate'] }}%</p>
                        <p class="text-xs text-gray-500 mt-1">Est. earned: ₱{{ number_format($commissionEarned, 2) }}</p>
                    </div>
                </div>
            </div>

            <!-- PENDING APPROVALS -->
            <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 shadow-xl">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-xl font-bold">Pending Manager Applications</h3>
                        <p class="text-gray-400 text-sm mt-1">Approve or reject new staff members trying to join the platform.</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-orange-500 hover:text-orange-400">View All Users &rarr;</a>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-[#222] border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="p-4 rounded-tl-lg">Manager</th>
                                <th class="p-4">Email</th>
                                <th class="p-4">Date Applied</th>
                                <th class="p-4 text-right rounded-tr-lg">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\User::where('role', 'staff')->where('is_approved', false)->latest()->take(5)->get() as $staff)
                                <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition">
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-gray-700 rounded-full flex items-center justify-center font-bold text-gray-300">{{ substr($staff->name, 0, 1) }}</div>
                                            <p class="font-bold text-white">{{ $staff->name }}</p>
                                        </div>
                                    </td>
                                    <td class="p-4 text-gray-400">{{ $staff->email }}</td>
                                    <td class="p-4 text-gray-400">{{ $staff->created_at->format('M d, Y') }}</td>
                                    <td class="p-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <form method="POST" action="{{ route('admin.users.approve', $staff->id) }}">@csrf<button class="bg-green-500 hover:bg-green-400 text-black font-bold py-2 px-6 rounded-lg text-sm transition shadow-[0_0_10px_rgba(34,197,94,0.3)]">Approve</button></form>
                                            <form method="POST" action="{{ route('admin.users.reject', $staff->id) }}" onsubmit="return confirm('Reject?');">@csrf @method('DELETE')<button class="bg-red-500/20 text-red-500 hover:bg-red-500 hover:text-white font-bold py-2 px-6 rounded-lg text-sm transition border border-red-500/30">Reject</button></form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="p-10 text-center text-gray-500">
                                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        No pending manager applications right now. You're all caught up!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <!-- Chart.js Script -->
    <script>
        Chart.defaults.color = '#9CA3AF'; 
        Chart.defaults.font.family = "'Segoe UI', sans-serif";

        const revCtx = document.getElementById('revenueChart').getContext('2d');
        const revGradient = revCtx.createLinearGradient(0, 0, 0, 300);
        revGradient.addColorStop(0, 'rgba(249, 115, 22, 0.4)'); 
        revGradient.addColorStop(1, 'rgba(249, 115, 22, 0.0)'); 

        new Chart(revCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($revenueLabels) !!},
                datasets: [{
                    label: 'Revenue (₱)',
                    data: {!! json_encode($revenueData) !!},
                    borderColor: '#F97316',
                    backgroundColor: revGradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#111',
                    pointBorderColor: '#F97316',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { callback: function(value) { return '₱' + value; } } },
                    x: { grid: { display: false } }
                }
            }
        });

        const userCtx = document.getElementById('userChart').getContext('2d');
        new Chart(userCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($revenueLabels) !!},
                datasets: [{
                    label: 'New Users',
                    data: {!! json_encode($userData) !!},
                    backgroundColor: '#3B82F6',
                    borderRadius: 6,
                    hoverBackgroundColor: '#60A5FA'
                }]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(255, 255, 255, 0.05)' }, ticks: { stepSize: 1 } },
                    x: { grid: { display: false } }
                }
            }
        });
    </script>
</body>
</html>