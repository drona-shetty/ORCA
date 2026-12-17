<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use App\Models\UserMeta;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuthorController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $user_meta = UserMeta::where('user_id', $user->id)->first();
        return view('author.dashboard', compact('user', 'user_meta'));
    }

    public function update_profile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        $user = Auth::user();
        $user_meta = UserMeta::where('user_id', $user->id)->firstOrFail();
        $input = $request->all();
        $input['avatar'] = $request->hasFile('avatar') ? $this->storeImage($request->file('avatar'), 'images/author') : $user_meta->avatar;

        $user->update(['name' => $input['name'], 'email' => $input['email']]);
        foreach (['facebook', 'linkedin', 'instagram', 'twitter'] as $network) {
            $input[$network] = !empty($input[$network]) ? $input[$network] : '#';
        }
        $user_meta->update([
            'about' => $input['about'] ?? null,
            'gender' => $input['gender'] ?? null,
            'facebook' => $input['facebook'],
            'linkedin' => $input['linkedin'],
            'instagram' => $input['instagram'],
            'twitter' => $input['twitter'],
            'avatar' => $input['avatar'],
            'slug' => Str::slug($input['name']),
        ]);

        return redirect('yn-author')->with('success', 'Profile updated successfully');
    }

    public function articles()
    {
        $a = Article::select('id', 'category', 'status', 'title', 'slug', 'created_at', 'views', 'author_id')->get();
        $articles = [];
        foreach ($a as $article) {
            $authors = unserialize($article->author_id);
            if (in_array(Auth::user()->id, $authors)) {
                $articles[] = $article;
            }
        }
        return view('author.listing', compact('articles'));
    }

    public function update_article(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tags' => 'required|array',
            'tags.*' => 'integer|exists:tags,id',
            'category' => 'required|exists:categories,id',
            'content' => 'required',
            'wordcount' => 'required|integer|min:0',
            'created_at' => 'nullable|date',
        ]);

        $article = Article::findOrFail($id);
        $legacyAuthors = @unserialize($article->author_id ?? '');
        $legacyAuthors = is_array($legacyAuthors) ? array_map('intval', $legacyAuthors) : [];
        $assigned = $article->authors()->where('users.id', Auth::id())->exists()
            || in_array((int) Auth::id(), $legacyAuthors, true);
        abort_unless($assigned, 403);
        $titleImage = $request->hasFile('title_image') ? $this->storeImage($request->file('title_image'), 'images/article') : $article->title_image;
        $readTime = max(1, (int) round((int) $request->input('wordcount') / 200));
        $tagIds = array_values(array_unique(array_map('intval', $request->input('tags', []))));
        $article->update([
            'title' => $request->input('title'),
            'content' => $request->input('content'),
            'tags' => serialize($tagIds),
            'category' => $request->input('category'),
            'slug' => Str::slug($request->input('title')),
            'title_image' => $titleImage,
            'image_caption' => $request->input('image_caption'),
            'introduction' => $request->input('introduction'),
            'read_time' => $readTime,
            'created_at' => $request->filled('created_at') ? $request->input('created_at') : $article->created_at,
        ]);

        return redirect('yn-author/articles')
            ->with('success', 'Article updated successfully');
    }

    public function edit_article($id)
    {
        $tags = Tag::all();
        $categories = Category::all();
        $article = Article::where('id', $id)->first();
        $tag_ids = unserialize($article->tags);
        return view('author.edit-article', compact('tags', 'categories', 'article', 'tag_ids'));
    }

    public function delete_article($id)
    {
        $article = Article::where('id', $id);
        $article->delete();

        return redirect('yn-author/articles');
    }

    public function add_article()
    {
        $tags = Tag::all();
        $categories = Category::all();
        return view('author.add-article', compact('tags', 'categories'));
    }

    public function store_article(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'title_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tags' => 'required|array',
            'tags.*' => 'integer|exists:tags,id',
            'category' => 'required|exists:categories,id',
            'content' => 'required',
            'wordcount' => 'required|integer|min:0',
            'created_at' => 'nullable|date',
        ]);

        $read_time = round((int) $request['wordcount'] / 200);
        if ($read_time < 1) {
            $read_time = 1;
        }

        $slug = Str::slug($request->input('title'));
        $tagIds = array_values(array_unique(array_map('intval', $request->input('tags', []))));
        $titleImage = $this->storeImage($request->file('title_image'), 'images/article');
        Article::create([
            'title' => $request->input('title'),
            'subtitle' => $request->input('subtitle'),
            'content' => $request->input('content'),
            'tags' => serialize($tagIds),
            'author_id' => serialize([Auth::id()]),
            'category' => $request->input('category'),
            'slug' => $slug,
            'title_image' => $titleImage,
            'image_caption' => $request->input('image_caption'),
            'introduction' => $request->input('introduction'),
            'read_time' => $read_time,
            'created_at' => $request->filled('created_at') ? $request->input('created_at') : now(),
            'status' => 'draft',
        ]);

        return redirect('yn-author/articles')
            ->with('success', 'Article created successfully.');
    }

    private function storeImage(UploadedFile $file, $relativeDirectory)
    {
        $directory = public_path($relativeDirectory);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        $filename = Str::uuid()->toString() . '.' . ($file->extension() ?: 'jpg');
        $file->move($directory, $filename);
        return $filename;
    }

    public function show($slug)
    {

    }

    public function hasArticle($id)
    {
        $a = Article::select('title', 'id')->get();
        $articles = [];
        foreach ($a as $article) {
            $authors = unserialize($article->author_id);
            if (in_array($id, $authors)) {
                $articles[] = $article;
            }
        }

        return $articles;
    }
}
