<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Add New User</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto mt-6 bg-white p-6 rounded shadow">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Name</label>
                    <input type="text" name="name" class="w-full border rounded px-3 py-2 mt-1" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input type="email" name="email" class="w-full border rounded px-3 py-2 mt-1" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Position / Jabatan</label>
                    <input type="text" name="position" placeholder="Contoh: IT Support" class="w-full border rounded px-3 py-2 mt-1">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Role</label>
                    <select name="role" class="w-full border rounded px-3 py-2 mt-1">
                        <option value="admin">Admin</option>
                        <option value="superadmin">Super Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2 mt-1" required>
                </div>

                <div class="flex justify-end gap-2 pt-4">
                    <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-200 rounded text-sm">Cancel</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">Save User</button>
                </div>
            </div>
        </form>
    </div>
</x-app-layout>