<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
        <h2 class="font-black text-2xl text-gray-800 ">User <span class="text-indigo-600">Management</span></h2>

            {{-- PERBAIKAN DI SINI: Ganti <button> jadi <a> --}}
            <a href="{{ route('users.create') }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                + Add User
            </a>
        </div>
    </x-slot>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- TABLE --}}
    <div class="bg-white rounded shadow overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="p-3 text-left">Name</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Position</th>
                    <th class="p-3 text-center">Role</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $user->name }}</td>
                        <td class="p-3">{{ $user->email }}</td>
                        <td class="p-3">{{ $user->position ?? '-' }}</td>

                        <td class="p-3 text-center align-middle">
                            <span class="inline-flex items-center justify-center px-3 py-1 text-xs font-semibold rounded-full
                                {{ $user->role === 'superadmin' 
                                    ? 'bg-red-100 text-red-800' 
                                    : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst($user->role ?? 'Admin') }}
                            </span>
                        </td>

                        <td class="p-3 text-center">
                            <div class="flex justify-center gap-2 text-sm">
                                <a href="{{ route('users.edit', $user->id) }}" 
                                   class="bg-yellow-500 text-white px-2.5 py-1 rounded hover:bg-yellow-600">
                                    Edit
                                </a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-600 text-white px-2.5 py-1 rounded hover:bg-red-700">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500">
                            No users found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>