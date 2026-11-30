<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Category Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-2xl font-bold text-gray-800 mb-4">
                    {{ $category->name }}
                </h3>

                <div class="mb-6">
                    <h4 class="font-semibold text-gray-700 mb-2">
                        Description
                    </h4>

                    <p class="text-gray-600">
                        {{ $category->description ?? 'No description available.' }}
                    </p>
                </div>

                <div class="mb-6">
                    <h4 class="font-semibold text-gray-700 mb-2">
                        Total Skills in this Category
                    </h4>

                    <p class="text-gray-600">
                        {{ $category->skills()->count() }}
                    </p>
                </div>

                <div class="flex gap-3">

                    <a
                        href="{{ route('categories.edit', $category) }}"
                        style="background-color: #eab308 !important; color: #ffffff !important; padding: 10px 20px; border-radius: 6px; text-decoration: none;"
                    >
                        Edit Category
                    </a>

                    <a
                        href="{{ route('categories.index') }}"
                        style="background-color: #6b7280 !important; color: #ffffff !important; padding: 10px 20px; border-radius: 6px; text-decoration: none;"
                    >
                        Back to Categories
                    </a>

                </div>

            </div>
        </div>
    </div>
</x-app-layout>
