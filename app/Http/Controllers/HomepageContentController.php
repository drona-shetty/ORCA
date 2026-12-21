<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\HomepageContentSetting;
use App\Models\HomepageVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class HomepageContentController extends Controller
{
    public function index()
    {
        $settings = HomepageContentSetting::firstOrCreate(['id' => 1], [
            'featured_article_id' => Article::where('status', 'approved')->latest('updated_at')->value('id'),
        ]);

        $articles = Article::with('articleCategory')
            ->where('status', 'approved')
            ->orderByDesc('updated_at')
            ->get(['id', 'title', 'category', 'title_image', 'updated_at']);

        $videos = HomepageVideo::orderByDesc('created_at')->get();

        return view('admin.homepage.index', compact('settings', 'articles', 'videos'));
    }

    public function saveSettings(Request $request)
    {
        $request->validate([
            'featured_article_id' => [
                'nullable',
                'integer',
                Rule::exists('articles', 'id')->where(function ($query) {
                    $query->where('status', 'approved');
                }),
            ],
            'spotlight_article_id' => [
                'nullable',
                'integer',
                Rule::exists('articles', 'id')->where(function ($query) {
                    $query->where('status', 'approved');
                }),
            ],
            'video_one_id' => 'nullable|integer|exists:homepage_videos,id',
            'video_two_id' => 'nullable|integer|exists:homepage_videos,id',
        ]);

        if ($request->filled('featured_article_id') &&
            $request->input('featured_article_id') == $request->input('spotlight_article_id')) {
            return back()->withErrors([
                'spotlight_article_id' => 'The Featured and Second Spotlight articles must be different.',
            ])->withInput();
        }

        if ($request->filled('video_one_id') &&
            $request->input('video_one_id') == $request->input('video_two_id')) {
            return back()->withErrors([
                'video_two_id' => 'Please select two different videos for the homepage.',
            ])->withInput();
        }

        foreach (['video_one_id', 'video_two_id'] as $field) {
            if ($request->filled($field) &&
                !HomepageVideo::where('id', $request->input($field))->where('is_active', true)->exists()) {
                return back()->withErrors([$field => 'Please select an active video.'])->withInput();
            }
        }

        HomepageContentSetting::updateOrCreate(['id' => 1], $request->only([
            'featured_article_id',
            'spotlight_article_id',
            'video_one_id',
            'video_two_id',
        ]));

        return redirect()->route('admin.homepage.index')->with('success', 'Homepage selections updated.');
    }

    public function storeVideo(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:180',
            'source_type' => 'required|in:upload,hosted',
            'video_file' => 'required_if:source_type,upload|nullable|file|mimes:mp4|max:128000',
            'video_url' => 'required_if:source_type,hosted|nullable|string|max:2048',
            'thumbnail' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $videoUrl = trim((string) $request->input('video_url'));
        if ($request->source_type === 'hosted') {
            $isLocalPath = strpos($videoUrl, '/') === 0 && strpos($videoUrl, '//') !== 0
                && strpos($videoUrl, '..') === false;
            $isHttpUrl = filter_var($videoUrl, FILTER_VALIDATE_URL)
                && in_array(parse_url($videoUrl, PHP_URL_SCHEME), ['http', 'https'], true);

            if (!$isLocalPath && !$isHttpUrl) {
                return back()->withErrors([
                    'video_url' => 'Enter a valid http(s) video URL or a site-relative server path.',
                ])->withInput();
            }
        }

        $video = new HomepageVideo();
        $video->title = $request->title;
        $video->source_type = $request->source_type;
        $video->is_active = true;

        if ($request->source_type === 'upload') {
            $video->video_path = $request->file('video_file')
                ->store('homepage-videos', 'public');
        } else {
            $video->video_url = $videoUrl;
        }

        if ($request->hasFile('thumbnail')) {
            $video->thumbnail_path = $request->file('thumbnail')
                ->store('homepage-video-thumbnails', 'public');
        }

        $video->save();

        return redirect()->route('admin.homepage.index')->with('success', 'Video added to the library.');
    }

    public function destroyVideo($id)
    {
        $video = HomepageVideo::findOrFail($id);

        if ($video->video_path) {
            Storage::disk('public')->delete($video->video_path);
        }
        if ($video->thumbnail_path) {
            Storage::disk('public')->delete($video->thumbnail_path);
        }

        HomepageContentSetting::where(function ($query) use ($id) {
            $query->where('video_one_id', $id)->orWhere('video_two_id', $id);
        })->update([
            'video_one_id' => null,
            'video_two_id' => null,
        ]);

        $video->delete();

        return redirect()->route('admin.homepage.index')->with('success', 'Video removed from the library.');
    }
}
