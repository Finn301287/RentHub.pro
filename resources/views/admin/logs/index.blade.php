<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activity Logs - RentHUB Admin</title>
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
                <h1 class="text-3xl font-bold text-orange-500">System Activity Logs</h1>
                <p class="text-gray-400">Track every important action performed by Admins and Staff.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-white transition font-bold">← Back to Dashboard</a>
        </div>

        <!-- Logs Table -->
        <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
            <table class="w-full text-left">
                <thead class="bg-[#222] border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-5">User</th>
                        <th class="p-5">Action</th>
                        <th class="p-5">Description</th>
                        <th class="p-5 text-right">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition">
                            <td class="p-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-gray-700 rounded-full flex items-center justify-center font-bold text-gray-300 text-xs">
                                        {{ substr($log->user->name ?? 'S', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-white text-sm">{{ $log->user->name ?? 'System' }}</p>
                                        <p class="text-[10px] text-orange-500 font-bold uppercase">{{ $log->user->role ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-5">
                                <span class="bg-blue-500/10 text-blue-400 px-3 py-1 rounded-full text-xs font-bold uppercase border border-blue-500/20">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="p-5 text-gray-300 text-sm">{{ $log->description }}</td>
                            <td class="p-5 text-right text-gray-500 text-sm">{{ $log->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-gray-500">No activity logs recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </main>
</body>
</html>