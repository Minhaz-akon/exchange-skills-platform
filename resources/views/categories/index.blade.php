<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Categories
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">
                        All Categories
                    </h3>

                    <a href="{{ route('categories.create') }}"
                       style="background-color: #2563eb !important; color: #ffffff !important; padding: 8px 16px; border-radius: 6px; text-decoration: none;">
                        Add Category
                    </a>
                </div>

                @if ($categories->count() > 0)

                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border border-gray-300">

                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border border-gray-300 p-3 text-left">#</th>
                                    <th class="border border-gray-300 p-3 text-left">Category Name</th>
                                    <th class="border border-gray-300 p-3 text-left">Description</th>
                                    <th class="border border-gray-300 p-3 text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td class="border border-gray-300 p-3">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="border border-gray-300 p-3">
                                            {{ $category->name }}
                                        </td>

                                        <td class="border border-gray-300 p-3">
                                            {{ $category->description ?? 'No description' }}
                                        </td>

                                        <td class="border border-gray-300 p-3">
                                            <div class="flex justify-center gap-2">

                                                <a href="{{ route('categories.show', $category) }}"
                                                   style="background-color: #16a34a !important; color: #ffffff !important; padding: 4px 12px; border-radius: 5px; text-decoration: none;">
                                                    View
                                                </a>

                                                <a href="{{ route('categories.edit', $category) }}"
                                                   style="background-color: #eab308 !important; color: #ffffff !important; padding: 4px 12px; border-radius: 5px; text-decoration: none;">
                                                    Edit
                                                </a>

                                                <form action="{{ route('categories.destroy', $category) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this category?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            style="background-color: #dc2626 !important; color: #ffffff !important; padding: 4px 12px; border-radius: 5px; border: none; cursor: pointer;">
                                                        Delete
                                                    </button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                @else

                    <p class="text-gray-600 text-center py-6">
                        No categories found. Please add your first category.
                    </p>

                @endif

            </div>
        </div>
    </div>
</x-app-layout>
