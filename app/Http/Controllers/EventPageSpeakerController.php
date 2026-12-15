<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\EventPageSpeaker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventPageSpeakerController extends Controller
{
    public function index()
    {
        $events = Article::select('id', 'title')
            ->where('category', 31)
            ->orderByDesc('created_at')
            ->get();

        $speakers = EventPageSpeaker::with('article:id,title')
            ->orderBy('article_id')
            ->orderBy('sequence_no')
            ->orderBy('id')
            ->paginate(20);

        return view('admin.event-page-speakers.index', compact('events', 'speakers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|integer|exists:articles,id',
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'organisation' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'biography' => 'nullable|string',
            'sequence_no' => 'nullable|integer|min:0',
        ]);

        $this->ensureEvent($validated['article_id']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('event-page-speakers', 'public');
        }

        $validated['sequence_no'] = $validated['sequence_no'] ?? 0;
        EventPageSpeaker::create($validated);

        return redirect('yn-admin/event-page-speakers')
            ->with('success', 'Event speaker added successfully.');
    }

    public function edit($id)
    {
        $speaker = EventPageSpeaker::with('article')->findOrFail($id);
        $events = Article::select('id', 'title')
            ->where('category', 31)
            ->orderByDesc('created_at')
            ->get();

        return view('admin.event-page-speakers.edit', compact('speaker', 'events'));
    }

    public function update(Request $request, $id)
    {
        $speaker = EventPageSpeaker::findOrFail($id);

        $validated = $request->validate([
            'article_id' => 'required|integer|exists:articles,id',
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'organisation' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'biography' => 'nullable|string',
            'sequence_no' => 'nullable|integer|min:0',
        ]);

        $this->ensureEvent($validated['article_id']);

        if ($request->hasFile('image')) {
            if ($speaker->image) {
                Storage::disk('public')->delete($speaker->image);
            }
            $validated['image'] = $request->file('image')->store('event-page-speakers', 'public');
        } else {
            unset($validated['image']);
        }

        $validated['sequence_no'] = $validated['sequence_no'] ?? 0;
        $speaker->update($validated);

        return redirect('yn-admin/event-page-speakers')
            ->with('success', 'Event speaker updated successfully.');
    }

    public function destroy($id)
    {
        $speaker = EventPageSpeaker::findOrFail($id);

        if ($speaker->image) {
            Storage::disk('public')->delete($speaker->image);
        }

        $speaker->delete();

        return redirect('yn-admin/event-page-speakers')
            ->with('success', 'Event speaker deleted successfully.');
    }

    private function ensureEvent($articleId)
    {
        abort_unless(
            Article::where('id', $articleId)->where('category', 31)->exists(),
            422,
            'Please select a valid event.'
        );
    }
}
