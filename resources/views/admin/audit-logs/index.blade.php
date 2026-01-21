<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Audit Log
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-500 border-b">
                                <th class="py-2">Waktu</th>
                                <th class="py-2">User</th>
                                <th class="py-2">Aksi</th>
                                <th class="py-2">Target</th>
                                <th class="py-2">IP</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $log)
                                <tr class="border-b">
                                    <td class="py-2">{{ $log->created_at->format('d-m-Y H:i') }}</td>
                                    <td class="py-2">{{ $log->user?->name ?? 'System' }}</td>
                                    <td class="py-2">{{ $log->action }}</td>
                                    <td class="py-2">{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</td>
                                    <td class="py-2">{{ $log->ip_address ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-gray-500">Belum ada audit log.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
