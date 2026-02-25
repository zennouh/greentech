<x-layout>
    <x-slot:title>
        Role Permissions
    </x-slot:title>

    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="mt-6 text-center text-3xl font-bold text-gray-900">
                Permissions for {{ $role->name }}
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                View assigned permissions
            </p>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div
                class="bg-white py-8 px-4 shadow-xl sm:rounded-2xl border border-gray-100 sm:px-10 relative overflow-hidden">
                <!-- Decorative background elements -->
                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 rounded-full bg-green-50 opacity-50 blur-xl">
                </div>
                <div class="absolute bottom-0 left-0 -ml-4 -mb-4 w-20 h-20 rounded-full bg-blue-50 opacity-50 blur-xl">
                </div>

                <div class="relative z-10">
                    @if ($permissions->isEmpty())
                        <div class="text-center py-4">
                            <p class="text-gray-500">No permissions assigned to this role.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-3">
                            @foreach ($permissions as $permission)
                                <div class="flex items-center bg-green-50/50 p-3 rounded-lg border border-green-100">
                                    <svg class="h-5 w-5 text-green-500 mr-3" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-700 font-medium">{{ $permission->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-8 text-center space-y-3">
                    <a href="{{ route('roles.edit', $role->id) }}"
                        class="block w-full py-2 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                        Edit Permissions
                    </a>
                    <a href="{{ route('roles.index') }}"
                        class="block text-sm font-medium text-gray-500 hover:text-gray-700">
                        &larr; Back to Roles List
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>