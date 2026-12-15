<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EventPageSpeakerController extends Controller
{
    public function index()
    {
        $events = Article::with(['eventSpeakers.meta'])
            ->select('id', 'title', 'category', 'created_at')
            ->where('category', 31)
            ->orderByDesc('created_at')
            ->get();

        $authors = User::with('meta')
            ->whereIn('role', ['author', 'administrator'])
            ->orderBy('name')
            ->get();

        return view('admin.event-page-speakers.index', compact('events', 'authors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|integer|exists:articles,id',
            'speaker_ids' => 'nullable|array',
            'speaker_ids.*' => 'integer|distinct|exists:users,id',
        ]);

        $article = $this->event($validated['article_id']);
        $this->syncSpeakers($article, $validated['speaker_ids'] ?? []);

        return redirect('yn-admin/event-page-speakers')
            ->with('success', 'Event speakers updated successfully.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'speaker_ids' => 'nullable|array',
            'speaker_ids.*' => 'integer|distinct|exists:users,id',
        ]);

        $article = $this->event($id);
        $this->syncSpeakers($article, $validated['speaker_ids'] ?? []);

        return redirect('yn-admin/event-page-speakers')
            ->with('success', 'Event speakers updated successfully.');
    }

    private function syncSpeakers(Article $article, array $speakerIds)
    {
        $sync = [];
        foreach (array_values($speakerIds) as $position => $userId) {
            $sync[$userId] = ['sequence_no' => $position + 1];
        }

        DB::transaction(function () use ($article, $sync) {
            $article->eventSpeakers()->sync($sync);
        });
    }

    private function event($id)
    {
        return Article::where('id', $id)
            ->where('category', 31)
            ->firstOrFail();
    }
}
