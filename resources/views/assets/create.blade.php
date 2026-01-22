<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold">Add Asset</h2>
    </x-slot>

    <form action="{{ route('assets.store') }}" method="POST"
          class="bg-white p-6 rounded shadow max-w-xl">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Asset Code</label>
            <input type="text" name="asset_code"
                   class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Asset Name</label>
            <input type="text" name="asset_name"
                   class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Category</label>
            <input type="text" name="category"
                   class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Location</label>
            <input type="text" name="location"
                   class="w-full border rounded p-2" required>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Save
        </button>
    </form>
</x-app-layout>
