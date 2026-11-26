<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Videos - {{ $skill->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">
                        Skill Videos
                    </h3>

                    @if ($skill->user_id === auth()->id())
                        <a href="{{ route('skills.videos.create', $skill->id) }}"
                           style="background: #2563eb; color: white; padding: 10px 18px; border-radius: 6px; font-weight: bold; text-decoration: none;">
                            Add Video
                        </a>
                    @endif
                </div>

                @if (session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @forelse ($videos as $video)
                    <div class="border rounded-lg p-4 mb-6">

                        <h4 class="text-lg font-bold text-gray-800 mb-3">
                            {{ $video->title }}
                        </h4>

                        @if ($video->video_type === 'upload' && $video->video_path)
                            <video controls style="width: 100%; max-width: 800px;">
                                <source src="{{ asset('storage/' . $video->video_path) }}">
                                Your browser does not support video playback.
                            </video>

                        @elseif ($video->video_type === 'youtube' && $video->youtube_url)
                            @php
                                $youtubeId = null;
                                $host = parse_url($video->youtube_url, PHP_URL_HOST);

                                if (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'])) {
                                    parse_str(parse_url($video->youtube_url, PHP_URL_QUERY) ?? '', $query);
                                    $youtubeId = $query['v'] ?? null;

                                    if (str_contains(parse_url($video->youtube_url, PHP_URL_PATH) ?? '', '/embed/')) {
                                        $youtubeId = basename(parse_url($video->youtube_url, PHP_URL_PATH));
                                    }
                                } elseif (in_array($host, ['youtu.be', 'www.youtu.be'])) {
                                    $youtubeId = trim(parse_url($video->youtube_url, PHP_URL_PATH), '/');
                                }
                            @endphp

                            @if ($youtubeId && preg_match('/^[a-zA-Z0-9_-]{11}$/', $youtubeId))
                                <iframe
                                    width="100%"
                                    height="400"
                                    style="max-width: 800px;"
                                    src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}"
                                    title="{{ $video->title }}"
                                    frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen>
                                </iframe>
                            @else
                                <p class="text-red-600">
                                    Invalid YouTube URL.
                                </p>
                            @endif
                        @endif

                        @if ($skill->user_id === auth()->id())
                            <form action="{{ route('skills.videos.destroy', [$skill->id, $video->id]) }}"
                                  method="POST"
                                  class="mt-4"
                                  onsubmit="return confirm('Are you sure you want to delete this video?');">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        style="background: #dc2626; color: white; padding: 8px 16px; border-radius: 6px; font-weight: bold; border: none; cursor: pointer;">
                                    Delete Video
                                </button>
                            </form>
                        @endif

                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">
                        No videos added to this skill yet.
                    </p>
                @endforelse

                <div class="mt-6">
                    <a href="{{ route('skills.index') }}"
                       style="background: #6b7280; color: white; padding: 9px 16px; border-radius: 6px; text-decoration: none;">
                        Back to Skills
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
