<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add New Category
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('categories.store') }}" method="POST">

                    @csrf

                    <div class="mb-4">
                        <label for="name" class="block font-medium text-gray-700 mb-2">
                            Category Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            placeholder="Enter category name"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                            required
                        >

                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block font-medium text-gray-700 mb-2">
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="4"
                            placeholder="Enter category description"
                            class="w-full border-gray-300 rounded-md shadow-sm"
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">

                        <button
                            type="submit"
                            style="background-color: #2563eb !important; color: #ffffff !important; padding: 10px 20px; border-radius: 6px; border: none; cursor: pointer;"
                        >
                            Save Category
                        </button>

                        <a
                            href="{{ route('categories.index') }}"
                            style="background-color: #6b7280 !important; color: #ffffff !important; padding: 10px 20px; border-radius: 6px; text-decoration: none;"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
