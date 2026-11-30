<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            All Skills
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">
                        Available Skills
                    </h3>

                    <a href="{{ route('skills.create') }}"
                       style="background: #2563eb !important; color: white !important; padding: 10px 18px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                        Add New Skill
                    </a>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Search and Category Filter -->
                <form action="{{ route('skills.index') }}" method="GET"
                      class="mb-6 p-4 border rounded-lg">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                        <!-- Search by Skill Name -->
                        <div>
                            <label for="search" class="block text-sm font-semibold mb-2">
                                Search Skill
                            </label>

                            <input
                                type="text"
                                name="search"
                                id="search"
                                value="{{ request('search') }}"
                                placeholder="Enter skill name..."
                                class="w-full border-gray-300 rounded-md shadow-sm"
                            >
                        </div>

                        <!-- Filter by Category -->
                        <div>
                            <label for="category_id" class="block text-sm font-semibold mb-2">
                                Filter by Category
                            </label>

                            <select
                                name="category_id"
                                id="category_id"
                                class="w-full border-gray-300 rounded-md shadow-sm"
                            >
                                <option value="">All Categories</option>

                                @foreach ($categories as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Search and Reset Buttons -->
                        <div class="flex items-end gap-2">

                            <button type="submit"
                                    style="background: #2563eb !important; color: white !important; padding: 10px 18px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                                Search
                            </button>

                            <a href="{{ route('skills.index') }}"
                               style="background: #6b7280 !important; color: white !important; padding: 10px 18px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                                Reset
                            </a>

                        </div>

                    </div>
                </form>

                <!-- Skills List -->
                @forelse ($skills as $skill)

                    <div class="border rounded-lg p-4 mb-4">

                        <h4 class="text-lg font-bold text-gray-800">
                            {{ $skill->name }}
                        </h4>

                        <!-- Category Name -->
                        <p class="text-sm mt-2">
                            <strong>Category:</strong>

                            @if ($skill->category)
                                <span style="color: #2563eb; font-weight: 600;">
                                    {{ $skill->category->name }}
                                </span>
                            @else
                                <span class="text-gray-500">
                                    No category assigned
                                </span>
                            @endif
                        </p>

                        <!-- Description -->
                        <p class="text-gray-600 mt-2">
                            {{ $skill->description ?? 'No description available.' }}
                        </p>

                        <!-- Skill Owner -->
                        <p class="text-sm text-gray-500 mt-3">
                            Added by: {{ $skill->user->name }}
                        </p>

                        <!-- Action Buttons -->
                        <div class="flex gap-3 mt-4 flex-wrap">

                            <!-- View Details -->
                            <a href="{{ route('skills.show', $skill->id) }}"
                               style="background: #7c3aed !important; color: white !important; padding: 8px 16px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                                View Details
                            </a>

                            <!-- View Videos -->
                            <a href="{{ route('skills.videos.index', $skill->id) }}"
                               style="background: #059669 !important; color: white !important; padding: 8px 16px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                                View Videos
                            </a>

                            @if ($skill->user_id === auth()->id())

                                <!-- Edit Skill -->
                                <a href="{{ route('skills.edit', $skill->id) }}"
                                   style="background: #2563eb !important; color: white !important; padding: 8px 16px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                                    Edit
                                </a>

                                <!-- Delete Skill -->
                                <form action="{{ route('skills.destroy', $skill->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this skill?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="background: #dc2626 !important; color: white !important; padding: 8px 16px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                                        Delete
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                @empty

                    <p class="text-gray-500 text-center py-8">
                        No skills found. Try another search or category.
                    </p>

                @endforelse

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $skills->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
