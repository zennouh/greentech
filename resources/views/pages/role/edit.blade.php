<x-layout>
    <x-slot:title>
        Edit Role
    </x-slot:title>

    <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <h2 class="mt-6 text-center text-3xl font-bold text-gray-900">
                Edit Role
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Update role information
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

                <form class="space-y-6 relative z-10" action="{{ route('roles.update', $role) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700">Role Name</label>
                        <div class="mt-1">
                            <input id="name" name="name" type="text" autocomplete="off" required
                                class="appearance-none block w-full px-3 py-3 border border-gray-300 rounded-xl shadow-sm placeholder-gray-400 focus:outline-none focus:ring-green-500 focus:border-green-500 sm:text-sm bg-gray-50 focus:bg-white transition-colors"
                                value="{{ old('name', $role->name) }}">
                        </div>
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Assign Permissions</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($permissions as $permission)
                                <div
                                    class="relative flex items-center bg-gray-50 p-3 rounded-lg border border-gray-200 hover:border-green-400 transition-colors">
                                    <div class="flex h-5 items-center">
                                        <input id="permission_{{ $permission->id }}"
                                            aria-describedby="permission-description" name="permissions[]" type="checkbox"
                                            value="{{ $permission->name }}"
                                            class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-500 transition-colors"
                                            {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                    </div>
                                    <div class="ml-3 text-sm">
                                        <label for="permission_{{ $permission->id }}"
                                            class="font-medium text-gray-700 cursor-pointer select-none">{{ $permission->name }}</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all transform hover:-translate-y-0.5">
                            Update Role
                        </button>
                    </div>
                </form>

                <div class="mt-6 text-center">
                    <a href="{{ route('roles.index') }}"
                        class="text-sm font-medium text-green-600 hover:text-green-500">
                        &larr; Back to Roles List
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>