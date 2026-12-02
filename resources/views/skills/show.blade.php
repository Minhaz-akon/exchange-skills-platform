<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Skill Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <!-- Success and Error Messages -->
                @if (session('success'))
                    <div style="background:#dcfce7;color:#166534;padding:12px;margin-bottom:15px;border-radius:6px;">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div style="background:#fee2e2;color:#991b1b;padding:12px;margin-bottom:15px;border-radius:6px;">
                        {{ session('error') }}
                    </div>
                @endif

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

                <!-- Exchange Request Section -->
                @if ($skill->user_id !== auth()->id())

                    @php
                        $hasActiveRequest = $skill->exchangeRequests()
                            ->where('sender_id', auth()->id())
                            ->whereIn('status', ['pending', 'accepted'])
                            ->exists();
                    @endphp

                    <hr class="my-6">

                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        Request Skill Exchange
                    </h3>

                    @if ($hasActiveRequest)

                        <p style="background:#fef3c7;color:#92400e;padding:12px;border-radius:6px;">
                            You have already sent an active request for this skill.
                        </p>

                    @else

                        <form action="{{ route('exchange-requests.store', $skill->id) }}" method="POST">

                            @csrf

                            <div class="mb-4">
                                <label for="message" class="block font-semibold text-gray-700 mb-2">
                                    Message (Optional)
                                </label>

                                <textarea
                                    name="message"
                                    id="message"
                                    rows="4"
                                    maxlength="1000"
                                    placeholder="Write a message to the skill owner..."
                                    class="w-full border-gray-300 rounded-md shadow-sm"
                                >{{ old('message') }}</textarea>

                                @error('message')
                                    <p class="text-red-600 text-sm mt-2">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                style="background:#2563eb;color:white;padding:10px 20px;border-radius:6px;font-weight:bold;border:none;cursor:pointer;"
                            >
                                Send Exchange Request
                            </button>

                        </form>

                    @endif

                @endif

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
