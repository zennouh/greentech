<x-layout>
    <x-slot:title>
        My Profile
    </x-slot:title>

    <div class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Profile Card -->
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                <div class="relative h-32 bg-gradient-to-r from-green-500 to-emerald-600">
                    <div class="absolute -bottom-16 left-8">
                        <div
                            class="w-32 h-32 rounded-full border-4 border-white shadow-lg bg-gray-200 flex items-center justify-center text-gray-500 text-4xl font-bold">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    </div>
                </div>

                <div class="pt-20 pb-8 px-8">
                    <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                    <p class="text-gray-500">{{ $user->email }}</p>

                    <div class="mt-8 grid gap-8">
                        <!-- Roles Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Assigned Roles
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                @forelse($roles as $role)
                                    <span
                                        class="px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                        {{ $role }}
                                    </span>
                                @empty
                                    <span class="text-gray-500 italic">No roles assigned.</span>
                                @endforelse
                            </div>
                        </div>

                        <!-- Permissions Section -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                                Assigned Permissions
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @forelse($permissions as $permission)
                                    <div class="flex items-center p-3 rounded-lg bg-gray-50 border border-gray-200">
                                        <svg class="w-4 h-4 text-green-500 mr-3" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span class="text-gray-700 text-sm">{{ $permission->name }}</span>
                                    </div>
                                @empty
                                    <span class="text-gray-500 italic">No permissions assigned.</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>