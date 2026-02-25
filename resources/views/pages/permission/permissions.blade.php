<x-layout>
    <x-slot:title>
        Permission Management
    </x-slot:title>

    <div class="relative min-h-screen bg-gray-50">
        <!-- Hero Section -->
        <div class="relative bg-gray-900 py-16 overflow-hidden">
            <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
            </div>
            <div class="absolute inset-0 bg-gradient-to-b from-transparent to-gray-900/90"></div>
            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4 tracking-tight">
                    Permission Management
                </h1>
                <p class="text-gray-400 text-lg max-w-2xl mx-auto font-light">
                    Define and manage user permissions.
                </p>
                <div class="mt-8">
                    <a href="{{ route('permissions.create') }}"
                        class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-full text-white bg-green-600 hover:bg-green-700 shadow-lg hover:shadow-green-500/30 transition-all duration-300 transform hover:-translate-y-1">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Add New Permission
                    </a>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">

            <!-- Permissions List -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-gray-50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500 font-semibold">
                                <th class="p-6">Permission Name</th>
                                <th class="p-6">Created At</th>
                                <th class="p-6 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($permissions as $permission)
                                <tr class="group hover:bg-green-50/30 transition-colors duration-200">
                                    <td class="p-6">
                                        <div class="flex items-center gap-4">
                                            <div
                                                class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-700 font-bold text-lg shadow-sm">
                                                {{ substr($permission->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div
                                                    class="font-bold text-gray-900 group-hover:text-green-700 transition-colors">
                                                    {{ $permission->name }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-6">
                                        <span
                                            class="text-sm text-gray-500">{{ $permission->created_at->format('M d, Y') }}</span>
                                    </td>
                                    <td class="p-6 text-right">
                                        <div
                                            class="flex items-center justify-end gap-3 opacity-100 transition-opacity duration-200">
                                            <a href="{{ route('permissions.edit', $permission->id) }}"
                                                class="p-2 bg-white text-gray-600 rounded-lg hover:bg-green-50 hover:text-green-600 shadow-sm border border-gray-100 transition-all hover:scale-105"
                                                title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST"
                                                class="inline-block"
                                                onsubmit="return confirm('Are you sure you want to delete this permission?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="p-2 bg-white text-gray-600 rounded-lg hover:bg-red-50 hover:text-red-600 shadow-sm border border-gray-100 transition-all hover:scale-105"
                                                    title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="p-12 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                            </svg>
                                            <p class="text-lg font-medium">No permissions found</p>
                                            <p class="text-sm mt-1">Get started by creating a new permission.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($permissions->hasPages())
                    <div class="p-6 border-t border-gray-100 bg-gray-50 text-center">
                        {{ $permissions->links() }}
                    </div>
                @endif
            </div>

            <div class="h-20"></div> <!-- Spacer -->
        </div>
    </div>
</x-layout>