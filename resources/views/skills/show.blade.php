<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Skill Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <!-- Skill Information -->
                <h3 class="text-2xl font-bold text-gray-800 mb-4">
                    {{ $skill->name }}
                </h3>

                <div class="mb-4">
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
                </div>

                <div class="mb-4">
                    <strong>Description:</strong>

                    <p class="text-gray-600 mt-2">
                        {{ $skill->description ?? 'No description available.' }}
                    </p>
                </div>

                <div class="mb-6">
                    <strong>Added by:</strong>
                    <span class="text-gray-600">
                        {{ $skill->user->name }}
                    </span>
                </div>

                <hr class="my-6">

                <!-- Skill Videos -->
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    Learning Videos
                </h3>

                @forelse ($skill->videos as $video)

                    <div class="border rounded-lg p-4 mb-6">

                        <h4 class="text-lg font-semibold mb-3">
                            {{ $video->title }}
                        </h4>

                        @if ($video->video_type === 'upload' && $video->video_path)

                            <video controls
                                   class="w-full rounded-lg"
                                   style="max-height: 450px; background: black;">

                                <source
                                    src="{{ asset('storage/' . $video->video_path) }}"
                                    type="video/mp4">

                                Your browser does not support video playback.

                            </video>

                        @elseif ($video->video_type === 'youtube' && $video->youtube_url)

                            @php
                                $youtubeId = null;

                                if (preg_match(
                                    '/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/',
                                    $video->youtube_url,
                                    $matches
                                )) {
                                    $youtubeId = $matches[1];
                                }
                            @endphp

                            @if ($youtubeId)

                                <div class="relative w-full overflow-hidden rounded-lg"
                                     style="padding-bottom: 56.25%;">

                                    <iframe
                                        src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}"
                                        title="{{ $video->title }}"
                                        class="absolute top-0 left-0 w-full h-full"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen>
                                    </iframe>

                                </div>

                            @else
                                <p class="text-red-600">
                                    Invalid YouTube URL.
                                </p>
                            @endif

                        @endif

                    </div>

                @empty

                    <p class="text-gray-500 text-center py-6">
                        No videos available for this skill yet.
                    </p>

                @endforelse

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-3 mt-6">

                    <a href="{{ route('skills.index') }}"
                       style="background: #6b7280 !important; color: white !important; padding: 10px 18px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                        Back to All Skills
                    </a>

                    <a href="{{ route('skills.videos.index', $skill->id) }}"
                       style="background: #059669 !important; color: white !important; padding: 10px 18px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                        View All Videos
                    </a>

                    @if ($skill->user_id === auth()->id())

                        <a href="{{ route('skills.edit', $skill->id) }}"
                           style="background: #2563eb !important; color: white !important; padding: 10px 18px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                            Edit Skill
                        </a>

                    @endif

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
