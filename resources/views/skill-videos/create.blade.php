<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Video - {{ $skill->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <form action="{{ route('skills.videos.store', $skill->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="mb-4">
                        <label for="title">Video Title</label>
                        <input type="text"
                               name="title"
                               id="title"
                               value="{{ old('title') }}"
                               placeholder="Enter video title"
                               required
                               style="display:block; width:100%; padding:10px; color:#111; background:white; border:1px solid #ccc;">

                        @error('title')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="video_type">Choose Video Type</label>
                        <select name="video_type"
                                id="video_type"
                                required
                                style="display:block; width:100%; padding:10px; color:#111; background:white; border:1px solid #ccc;">
                            <option value="upload">Upload Video File</option>
                            <option value="youtube">YouTube URL</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="video_file">Select Video File</label>
                        <input type="file"
                               name="video_file"
                               id="video_file"
                               accept=".mp4,.webm,.mov,.ogg"
                               style="display:block; width:100%; padding:10px;">

                        <p class="text-sm text-gray-500">
                            Allowed formats: MP4, WebM, MOV, OGG. Maximum size: 1 GB.
                        </p>

                        @error('video_file')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="youtube_url">YouTube URL</label>
                        <input type="url"
                               name="youtube_url"
                               id="youtube_url"
                               value="{{ old('youtube_url') }}"
                               placeholder="Paste YouTube URL here"
                               style="display:block; width:100%; padding:10px; color:#111; background:white; border:1px solid #ccc;">

                        @error('youtube_url')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            style="background:#2563eb; color:white; padding:10px 20px; border-radius:6px;">
                        Save Video
                    </button>

                    <a href="{{ route('skills.videos.index', $skill->id) }}"
                       style="background:#6b7280; color:white; padding:10px 20px; border-radius:6px;">
                        Cancel
                    </a>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
