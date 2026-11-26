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
                       style="background: #2563eb; color: white; padding: 10px 18px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                        Add New Skill
                    </a>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @forelse ($skills as $skill)
                    <div class="border rounded-lg p-4 mb-4">

                        <h4 class="text-lg font-bold text-gray-800">
                            {{ $skill->name }}
                        </h4>

                        <p class="text-gray-600 mt-2">
                            {{ $skill->description ?? 'No description available.' }}
                        </p>

                        <p class="text-sm text-gray-500 mt-3">
                            Added by: {{ $skill->user->name }}
                        </p>

                        <div class="flex gap-3 mt-4">

                            <a href="{{ route('skills.videos.index', $skill->id) }}"
                               style="background: #059669; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                                View Videos
                            </a>

                            @if ($skill->user_id === auth()->id())

                                <a href="{{ route('skills.edit', $skill->id) }}"
                                   style="background: #2563eb; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                                    Edit
                                </a>

                                <form action="{{ route('skills.destroy', $skill->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this skill?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="background: #dc2626; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                                        Delete
                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">
                        No skills available yet.
                    </p>
                @endforelse

                <div class="mt-6">
                    {{ $skills->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
