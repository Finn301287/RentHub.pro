<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - RentHUB Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">
    @include('admin._sidebar')
    <main class="flex-1 h-full overflow-y-auto">
    <div class="max-w-7xl mx-auto py-10 px-4">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-orange-500">System Users</h1>
                <p class="text-gray-400">Manage all customers and rent managers in the platform.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-white transition font-bold">← Back to Dashboard</a>
        </div>

        @if(session('success'))
            <div class="bg-green-500/10 text-green-500 p-4 rounded-xl mb-6 text-sm font-bold border border-green-500/20">{{ session('success') }}</div>
        @endif

        <div class="grid grid-cols-1 gap-10">
            
            <!-- SECTION 1: RENT MANAGERS / STAFF -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-2 h-6 bg-blue-500 rounded-full"></div>
                    <h2 class="text-2xl font-bold">Rent Managers (Staff)</h2>
                    <span class="bg-blue-500/20 text-blue-400 text-xs font-bold px-3 py-1 rounded-full">{{ $staff->count() }} Total</span>
                </div>
                
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
                    <table class="w-full text-left">
                        <thead class="bg-[#222] border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="p-5">Manager</th>
                                <th class="p-5">Status</th>
                                <th class="p-5">Joined</th>
                                <th class="p-5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staff as $user)
                                <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition">
                                    <td class="p-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 bg-blue-900/50 text-blue-400 rounded-full flex items-center justify-center font-bold border border-blue-500/30">{{ substr($user->name, 0, 1) }}</div>
                                            <div>
                                                <p class="font-bold text-white">{{ $user->name }}</p>
                                                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-5">
                                        @if($user->is_approved)
                                            <span class="flex items-center gap-1 text-green-500 text-sm font-bold"><span class="w-2 h-2 bg-green-500 rounded-full"></span> Active</span>
                                        @else
                                            <span class="flex items-center gap-1 text-yellow-500 text-sm font-bold"><span class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></span> Pending Approval</span>
                                        @endif
                                    </td>
                                    <td class="p-5 text-gray-400 text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                                    <td class="p-5 text-right">
                                        @if(!$user->is_approved)
                                            <!-- Pending Actions: Approve or Reject -->
                                            <div class="flex justify-end gap-2">
                                                <form method="POST" action="{{ route('admin.users.approve', $user->id) }}">
                                                    @csrf
                                                    <button class="bg-green-500 hover:bg-green-600 text-black font-bold py-1 px-4 rounded-lg text-sm transition shadow-[0_0_10px_rgba(34,197,94,0.3)]">Approve</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.users.reject', $user->id) }}" onsubmit="return confirm('Delete this manager application?');">
                                                    @csrf @method('DELETE')
                                                    <button class="bg-red-500/20 text-red-500 hover:bg-red-500 hover:text-white font-bold py-1 px-4 rounded-lg text-sm transition border border-red-500/30">Reject</button>
                                                </form>
                                            </div>
                                        @else
                                            <!-- Active Actions: Delete (Remove from system) -->
                                            <form method="POST" action="{{ route('admin.users.reject', $user->id) }}" onsubmit="return confirm('Are you sure you want to remove this manager from the system?');">
                                                @csrf @method('DELETE')
                                                <button class="bg-red-500/10 text-red-500 hover:bg-red-500 hover:text-white font-bold py-1 px-4 rounded-lg text-sm transition border border-red-500/20 flex items-center gap-1 ml-auto">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    Remove
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="p-8 text-center text-gray-500">No rent managers found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SECTION 2: CUSTOMERS -->
            <div>
                <div class="flex items-center gap-3 mb-4 mt-4">
                    <div class="w-2 h-6 bg-orange-500 rounded-full"></div>
                    <h2 class="text-2xl font-bold">Customers (Guests)</h2>
                    <span class="bg-orange-500/20 text-orange-500 text-xs font-bold px-3 py-1 rounded-full">{{ $customers->count() }} Total</span>
                </div>

                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
                    <table class="w-full text-left">
                        <thead class="bg-[#222] border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="p-5">Customer</th>
                                <th class="p-5">Role</th>
                                <th class="p-5">Joined</th>
                                <th class="p-5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $user)
                                <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition">
                                    <td class="p-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 bg-gray-800 text-gray-400 rounded-full flex items-center justify-center font-bold border border-gray-700">{{ substr($user->name, 0, 1) }}</div>
                                            <div>
                                                <p class="font-bold text-white">{{ $user->name }}</p>
                                                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-5">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-gray-700 text-gray-300">
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    <td class="p-5 text-gray-400 text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                                    <td class="p-5 text-right">
                                        <!-- Customers can also be deleted if needed -->
                                        <form method="POST" action="{{ route('admin.users.reject', $user->id) }}" onsubmit="return confirm('Are you sure you want to delete this customer account?');">
                                            @csrf @method('DELETE')
                                            <button class="text-gray-600 hover:text-red-500 transition font-bold text-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="p-8 text-center text-gray-500">No customers registered yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
    </main>
</body>
</html>