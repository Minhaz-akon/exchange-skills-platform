<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SkillVideoController extends Controller
{
    // Show all videos of a skill
    public function index(Skill $skill)
    {
        $videos = $skill->videos()->latest()->get();

        return view('skill-videos.index', compact('skill', 'videos'));
    }

    // Show video upload form
    public function create(Skill $skill)
    {
        $this->authorizeSkill($skill);

        return view('skill-videos.create', compact('skill'));
    }

    // Upload video or save YouTube URL
    public function store(Request $request, Skill $skill)
    {
        $this->authorizeSkill($skill);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'video_type' => 'required|in:upload,youtube',
            'video_file' => 'required_if:video_type,upload|nullable|file|mimes:mp4,webm,mov,ogg|max:1048576',
            'youtube_url' => 'required_if:video_type,youtube|nullable|url|max:2048',
        ]);

        $videoData = [
            'title' => $validated['title'],
            'video_type' => $validated['video_type'],
        ];

        if ($validated['video_type'] === 'upload') {
            $videoData['video_path'] = $request->file('video_file')
                ->store('skill-videos', 'public');
        } else {
            $videoData['youtube_url'] = $validated['youtube_url'];
        }

        $skill->videos()->create($videoData);

        return redirect()->route('skills.videos.index', $skill)
            ->with('success', 'Video added successfully!');
    }

    // Delete a video
    public function destroy(Skill $skill, SkillVideo $video)
    {
        $this->authorizeSkill($skill);

        abort_unless($video->skill_id === $skill->id, 404);

        if ($video->video_type === 'upload' && $video->video_path) {
            Storage::disk('public')->delete($video->video_path);
        }

        $video->delete();

        return redirect()->route('skills.videos.index', $skill)
            ->with('success', 'Video deleted successfully!');
    }

    // Only the skill owner can manage its videos
    private function authorizeSkill(Skill $skill): void
    {
        abort_unless($skill->user_id === auth()->id(), 403);
    }
}
