<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Skill
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('skills.update', $skill->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Skill Name -->
                    <div class="mb-4">
                        <label for="name" class="block font-medium text-gray-700">
                            Skill Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $skill->name) }}"
                            style="color: #111827; background-color: #ffffff;"
                            class="w-full border border-gray-300 rounded-md shadow-sm mt-1 px-3 py-2"
                            required
                        >

                        @error('name')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-4">
                        <label for="category_id" class="block font-medium text-gray-700">
                            Select Category
                        </label>

                        <select
                            name="category_id"
                            id="category_id"
                            style="color: #111827; background-color: #ffffff;"
                            class="w-full border border-gray-300 rounded-md shadow-sm mt-1 px-3 py-2"
                            required
                        >
                            <option value="">-- Select a Category --</option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id', $skill->category_id) == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label for="description" class="block font-medium text-gray-700">
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="4"
                            style="color: #111827; background-color: #ffffff;"
                            class="w-full border border-gray-300 rounded-md shadow-sm mt-1 px-3 py-2"
                        >{{ old('description', $skill->description) }}</textarea>

                        @error('description')
                            <p class="text-red-600 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-3">

                        <button
                            type="submit"
                            style="background-color: #2563eb !important; color: #ffffff !important;"
                            class="inline-block font-semibold px-5 py-2 rounded-lg hover:opacity-90"
                        >
                            Update Skill
                        </button>

                        <a
                            href="{{ route('skills.index') }}"
                            style="background-color: #6b7280 !important; color: #ffffff !important;"
                            class="inline-block font-semibold px-5 py-2 rounded-lg hover:opacity-90"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>
