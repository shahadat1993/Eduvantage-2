<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Video;
use App\Services\FileUploadService;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Module $module)
    {
        $videos = $module->videos()->orderBy('order')->get();
        return view('admin.videos.index', [
            'module' => $module,
            'videos' => $videos,
            'course' => $module->course,
        ]);
    }

    public function create(Module $module)
    {
        return view('admin.videos.create', [
            'module' => $module,
            'course' => $module->course,
        ]);
    }

    public function store(Request $request, Module $module)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string|max:1000',
            'video_type'       => 'required|in:upload,youtube,vimeo,external',
            'video_url'        => 'nullable|string|max:500',
            'duration_seconds' => 'nullable|integer|min:0',
            'order'            => 'nullable|integer|min:0',
            'video_file'       => 'nullable|file|mimes:mp4,mov,avi,mkv,webm|max:512000',
            'thumbnail_file'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Cross-field validation: URL required unless uploading a file
        if ($data['video_type'] !== 'upload' && empty($data['video_url'])) {
            return back()->withErrors(['video_url' => 'A video URL is required for this source type.'])->withInput();
        }
        if ($data['video_type'] === 'upload' && !$request->hasFile('video_file')) {
            return back()->withErrors(['video_file' => 'Please select a video file to upload.'])->withInput();
        }

        $data['module_id']  = $module->id;
        $data['course_id']  = $module->course_id;
        $data['order']      = $data['order'] ?? ($module->videos()->max('order') + 1);
        $data['is_preview'] = $request->boolean('is_preview');
        $data['is_active']  = $request->boolean('is_active', true);

        if ($data['video_type'] === 'youtube') {
            $data['youtube_id'] = Video::extractYoutubeId($data['video_url']);
            if (!$data['youtube_id']) {
                return back()->withErrors(['video_url' => 'Could not extract a YouTube video ID from this URL.'])->withInput();
            }
        } elseif ($data['video_type'] === 'vimeo') {
            $data['vimeo_id'] = Video::extractVimeoId($data['video_url']);
            if (!$data['vimeo_id']) {
                return back()->withErrors(['video_url' => 'Could not extract a Vimeo video ID from this URL.'])->withInput();
            }
        } elseif ($data['video_type'] === 'upload' && $request->hasFile('video_file')) {
            $data['video_path'] = FileUploadService::store($request->file('video_file'), 'videos');
        }

        if ($request->hasFile('thumbnail_file')) {
            $data['thumbnail'] = FileUploadService::store($request->file('thumbnail_file'), 'thumbnails');
        }

        Video::create($data);

        $this->updateModuleCounts($module);

        return redirect()
            ->route('admin.modules.videos.index', $module)
            ->with('success', 'Video added successfully!');
    }

    public function edit(Video $video)
    {
        return view('admin.videos.edit', [
            'video'  => $video,
            'module' => $video->module,
            'course' => $video->course,
        ]);
    }

    public function update(Request $request, Video $video)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string|max:1000',
            'video_type'       => 'required|in:upload,youtube,vimeo,external',
            'video_url'        => 'nullable|string|max:500',
            'duration_seconds' => 'nullable|integer|min:0',
            'order'            => 'nullable|integer|min:0',
            'video_file'       => 'nullable|file|mimes:mp4,mov,avi,mkv,webm|max:512000',
            'thumbnail_file'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['is_preview'] = $request->boolean('is_preview');
        $data['is_active']  = $request->boolean('is_active', true);

        if ($data['video_type'] === 'youtube' && !empty($data['video_url'])) {
            $ytId = Video::extractYoutubeId($data['video_url']);
            if (!$ytId) {
                return back()->withErrors(['video_url' => 'Could not extract a YouTube video ID from this URL.'])->withInput();
            }
            $data['youtube_id'] = $ytId;
            $data['vimeo_id']   = null;
            $data['video_path'] = null;
        } elseif ($data['video_type'] === 'vimeo' && !empty($data['video_url'])) {
            $vmId = Video::extractVimeoId($data['video_url']);
            if (!$vmId) {
                return back()->withErrors(['video_url' => 'Could not extract a Vimeo video ID from this URL.'])->withInput();
            }
            $data['vimeo_id']   = $vmId;
            $data['youtube_id'] = null;
            $data['video_path'] = null;
        } elseif ($data['video_type'] === 'upload' && $request->hasFile('video_file')) {
            FileUploadService::delete($video->video_path, 'videos');
            $data['video_path'] = FileUploadService::store($request->file('video_file'), 'videos');
            $data['youtube_id'] = null;
            $data['vimeo_id']   = null;
        }

        if ($request->hasFile('thumbnail_file')) {
            FileUploadService::delete($video->thumbnail, 'thumbnails');
            $data['thumbnail'] = FileUploadService::store($request->file('thumbnail_file'), 'thumbnails');
        }

        $video->update($data);
        $this->updateModuleCounts($video->module);

        return back()->with('success', 'Video updated successfully!');
    }

    public function destroy(Video $video)
    {
        $module = $video->module;

        FileUploadService::delete($video->video_path, 'videos');
        FileUploadService::delete($video->thumbnail, 'thumbnails');

        $video->delete();
        $this->updateModuleCounts($module);

        return redirect()->route('admin.modules.videos.index', $module)->with('success', 'Video deleted!');
    }

    public function toggle(Video $video)
    {
        $video->update(['is_active' => !$video->is_active]);
        return back()->with('success', 'Video visibility updated!');
    }

    public function reorder(Request $request)
    {
        foreach ($request->orders as $item) {
            Video::find($item['id'])?->update(['order' => $item['order']]);
        }
        return response()->json(['success' => true]);
    }

    private function updateModuleCounts(Module $module): void
    {
        $module->update([
            'lessons_count'    => $module->videos()->count(),
            'duration_minutes' => intdiv((int) $module->videos()->sum('duration_seconds'), 60),
        ]);

        $course = $module->course;
        $course->update([
            'total_lectures'   => $course->videos()->count(),
            'duration_minutes' => intdiv((int) $course->videos()->sum('duration_seconds'), 60),
        ]);
    }
}
