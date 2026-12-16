<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $articlesQuery = Article::with(['authors.meta', 'articleCategory'])
            ->select('id', 'downloads', 'status', 'title_image', 'views', 'title', 'created_at', 'category', 'slug', 'p_color', 'a_color', 'section_bg');

        if (in_array($status, ['approved', 'processing', 'draft'], true)) {
            $articlesQuery->where('status', $status);
        }

        $articles = $articlesQuery->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.article.listing', compact('articles'));
    }

    public function search_article(Request $request)
    {
        $query = trim((string) $request->input('query', ''));
        $status = $request->input('status', 'all');

        $articlesQuery = Article::with(['authors.meta', 'articleCategory'])
            ->select('id', 'downloads', 'status', 'title_image', 'views', 'title', 'created_at', 'category', 'slug', 'p_color', 'a_color', 'section_bg');

        if ($query !== '') {
            $articlesQuery->where('title', 'LIKE', '%' . addcslashes($query, '%_') . '%');
        }

        if (in_array($status, ['approved', 'processing', 'draft'], true)) {
            $articlesQuery->where('status', $status);
        }

        $articles = $articlesQuery->orderBy('created_at', 'desc')->paginate(10);

        if ($request->ajax()) {
            return view('admin.article.partial', compact('articles'))->render();
        }

        return view('admin.article.listing', compact('articles'));
    }

    public function create()
    {
        $tags = Tag::all();
        $categories = Category::all();
        return view('admin.article.add', compact('tags', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'title_image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'half_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'content_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'tags' => 'required|array|min:1',
            'tags.*' => 'integer|exists:tags,id',
            'author_id' => 'nullable|array',
            'author_id.*' => 'integer|exists:users,id',
            'category' => 'required|integer|exists:categories,id',
            'content' => 'required|string',
            'wordcount' => 'nullable|integer|min:0',
            'created_at' => 'nullable|date',
            'status' => 'nullable|in:approved,processing,draft',
        ]);

        $uploadedFiles = [];

        try {
            $titleImage = $this->storeArticleImage($request->file('title_image'));
            $uploadedFiles[] = $titleImage;

            $halfImage = null;
            if ($request->hasFile('half_image')) {
                $halfImage = $this->storeArticleImage($request->file('half_image'));
                $uploadedFiles[] = $halfImage;
            }

            $contentImage = null;
            if ($request->hasFile('content_image')) {
                $contentImage = $this->storeArticleImage($request->file('content_image'));
                $uploadedFiles[] = $contentImage;
            }

            $article = DB::transaction(function () use ($request, $validated, $titleImage, $halfImage, $contentImage) {
                $article = Article::create([
                    'title' => $validated['title'],
                    'subtitle' => $validated['subtitle'] ?? null,
                    'content' => $validated['content'],
                    'author_id' => '',
                    'tags' => '',
                    'category' => $validated['category'],
                    'slug' => Str::slug($validated['title']),
                    'title_image' => $titleImage,
                    'half_image' => $halfImage,
                    'content_image' => $contentImage,
                    'image_caption' => $request->input('image_caption'),
                    'introduction' => $request->input('introduction'),
                    'read_time' => max(1, round(((int) ($validated['wordcount'] ?? 0)) / 200)),
                    'keywords' => $request->input('keywords'),
                    'created_at' => $request->filled('created_at') ? $request->input('created_at') : now(),
                    'p_color' => $request->input('p_color', '#ffffff'),
                    'a_color' => $request->input('a_color', '#e31f24'),
                    'section_bg' => $request->input('section_bg', '#000000'),
                    'status' => $request->input('status', 'approved'),
                ]);

                $article->articleTags()->sync($validated['tags']);
                $article->authors()->sync($request->input('author_id', []));

                return $article;
            });
        } catch (\Throwable $exception) {
            foreach ($uploadedFiles as $filename) {
                $path = public_path('images/article/' . $filename);
                if (is_file($path)) {
                    @unlink($path);
                }
            }

            throw $exception;
        }

        return redirect('yn-admin/articles')->with('success', 'Article created successfully.');
    }

    public function show($first, $second)
    {
        // Accept the historical slug/id order, but redirect it to id/slug.
        if (ctype_digit((string) $first)) {
            $id = (int) $first;
            $requestedSlug = $second;
        } else {
            $id = (int) $second;
            $requestedSlug = $first;
        }

        $article = Article::with(['authors.meta', 'articleTags', 'articleCategory'])->findOrFail($id);
        $category = $article->articleCategory;

        if (!$category) {
            abort(404);
        }

        // Category-specific article types are served by their own actions/routes.
        $canonicalUrl = $article->frontend_url;
        $canonicalPath = parse_url($canonicalUrl, PHP_URL_PATH);
        if ($requestedSlug !== $article->slug || request()->getPathInfo() !== $canonicalPath) {
            return redirect($canonicalUrl, 301);
        }

        $authors = $article->authors;
        $tags = $article->articleTags;
        $tag_ids = $tags->pluck('id')->map(function ($tagId) {
            return (int) $tagId;
        })->all();

        $categoryName = strtolower(trim($category->category));
        $isIssueBrief = in_array($categoryName, ['issue brief', 'issue briefs']);
        $isOpinionPiece = ($categoryName === 'opinion pieces');

        $relatedArticles = Article::with(['articleCategory'])
            ->where('status', 'approved')
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        if ($relatedArticles->count() < 4 && !empty($tag_ids)) {
            $existingIds = $relatedArticles->pluck('id')->push($article->id)->all();

            $similarArticles = Article::with(['articleCategory'])
                ->where('status', 'approved')
                ->whereNotIn('id', $existingIds)
                ->whereHas('articleTags', function ($query) use ($tag_ids) {
                    $query->whereIn('tags.id', $tag_ids);
                })
                ->withCount(['articleTags as similarity_score' => function ($query) use ($tag_ids) {
                    $query->whereIn('tags.id', $tag_ids);
                }])
                ->orderByDesc('similarity_score')
                ->orderByDesc('created_at')
                ->take(4 - $relatedArticles->count())
                ->get();

            $relatedArticles = $relatedArticles->concat($similarArticles)->values();
        }

        if ($category->slug === 'mapping-china') {
            return view('frontend.article.mapping-china', compact(
                'article', 'tags', 'authors', 'category',
                'isIssueBrief', 'isOpinionPiece', 'relatedArticles'
            ));
        }

        return view('frontend.article.view', compact(
            'article', 'tags', 'authors', 'category',
            'isIssueBrief', 'isOpinionPiece', 'relatedArticles'
        ));
    }

    public function edit($id)
    {
        $article = Article::find($id);
        if (!$article) {
            return abort(404);
        }

        $tags = Tag::all();
        $categories = Category::all();
        $authors = User::whereIn('role', ['author', 'administrator'])->get();

        $tag_ids = $article->articleTags()->pluck('tags.id')->map(function ($id) { return (int) $id; })->all();
        $author_ids = $article->authors()->pluck('users.id')->map(function ($id) { return (int) $id; })->all();

        return view('admin.article.edit', compact('tags', 'tag_ids', 'categories', 'article', 'authors', 'author_ids'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'title_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'half_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'content_image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'tags' => 'required|array|min:1',
            'tags.*' => 'integer|exists:tags,id',
            'author_id' => 'nullable|array',
            'author_id.*' => 'integer|exists:users,id',
            'category' => 'required|integer|exists:categories,id',
            'content' => 'required|string',
            'wordcount' => 'nullable|integer|min:0',
            'created_at' => 'nullable|date',
        ]);

        $article = Article::findOrFail($id);
        $uploadedFiles = [];

        try {
            $imageNames = [
                'title_image' => $article->title_image,
                'half_image' => $article->half_image,
                'content_image' => $article->content_image,
            ];

            foreach (array_keys($imageNames) as $field) {
                if ($request->hasFile($field)) {
                    $imageNames[$field] = $this->storeArticleImage($request->file($field));
                    $uploadedFiles[] = $imageNames[$field];
                }
            }

            DB::transaction(function () use ($article, $request, $validated, $imageNames) {
                $article->update([
                    'title' => $validated['title'],
                    'subtitle' => $validated['subtitle'] ?? null,
                    'content' => $validated['content'],
                    'category' => $validated['category'],
                    'slug' => Str::slug($validated['title']),
                    'title_image' => $imageNames['title_image'],
                    'half_image' => $imageNames['half_image'],
                    'content_image' => $imageNames['content_image'],
                    'image_caption' => $request->input('image_caption'),
                    'introduction' => $request->input('introduction'),
                    'read_time' => max(1, round(((int) ($validated['wordcount'] ?? 0)) / 200)),
                    'keywords' => $request->input('keywords'),
                    'created_at' => $request->filled('created_at') ? $request->input('created_at') : $article->created_at,
                    'p_color' => $request->input('p_color', $article->p_color ?? '#ffffff'),
                    'a_color' => $request->input('a_color', $article->a_color ?? '#e31f24'),
                    'section_bg' => $request->input('section_bg', $article->section_bg ?? '#000000'),
                ]);

                $article->articleTags()->sync($validated['tags']);
                $article->authors()->sync($request->input('author_id', []));
            });
        } catch (\Throwable $exception) {
            foreach ($uploadedFiles as $filename) {
                $path = public_path('images/article/' . $filename);
                if (is_file($path)) {
                    @unlink($path);
                }
            }

            throw $exception;
        }

        return redirect('yn-admin/articles')->with('success', 'Article updated successfully.');
    }

    /**
     * Store article images in the same public directory used by the frontend.
     * UUID filenames prevent collisions when an editor replaces an image.
     */
    private function storeArticleImage($file)
    {
        $directory = public_path('images/article');

        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            throw new \RuntimeException('Unable to create the article image directory.');
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = (string) Str::uuid() . '.' . $extension;

        $file->move($directory, $filename);

        return $filename;
    }

    public function update_status_processing(Request $request)
    {
        Article::where('id', $request['id'])->update(['status' => 'processing']);
        return redirect('yn-author/articles')->with('success', 'Send for approval');
    }

    public function update_status_approved(Request $request)
    {
        Article::where('id', $request['id'])->update(['status' => 'approved']);
        return redirect('yn-admin/articles')->with('success', 'Send for approval');
    }

    public function destroy($id)
    {
        Article::where('id', $id)->delete();
        return redirect('yn-admin/articles');
    }

    public function featured($id, $slug)
    {
        return $this->renderByIdAndView($id, $slug, 'frontend.article.featured', 'backgrounders');
    }

    // Retain legacy /{slug} links and permanently redirect them to the new featured URL.
    public function featuredLegacy($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        if (!$article->articleCategory || $article->articleCategory->slug !== 'backgrounders') {
            abort(404);
        }

        return redirect($article->frontend_url, 301);
    }

    public function cicmnews($slug)
    {
        return $this->renderBySlugAndView($slug, 'frontend.article.cicmdesign', 'cicm');
    }

    public function viewevent($slug)
    {
        return $this->renderBySlugAndView($slug, 'frontend.article.viewevents', 'events');
    }

    public function twentycc($slug)
    {
        return $this->renderBySlugAndView($slug, 'frontend.article.centralcommittee', 'central-committee');
    }

    public function graphics($slug)
    {
        return $this->renderBySlugAndView($slug, 'frontend.article.infographics', 'infographics');
    }

    public function specialreport($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        $article->load(['authors.meta', 'articleTags', 'articleCategory']);

        if (!$article->articleCategory || $article->articleCategory->slug !== 'special-report') {
            abort(404);
        }

        $authors = $article->authors;
        $category = $article->articleCategory;
        $tags = $article->articleTags;

        return view('frontend.article.special-report', compact('article', 'tags', 'authors', 'category'));
    }

    private function renderByIdAndView($id, $slug, $view, $categorySlug)
    {
        $article = Article::with(['authors.meta', 'articleTags', 'articleCategory'])->findOrFail($id);
        $category = $article->articleCategory;

        if (!$category || $category->slug !== $categorySlug) {
            abort(404);
        }

        if ($article->slug !== $slug) {
            return redirect($article->frontend_url, 301);
        }

        $tags = $article->articleTags;
        $authors = $article->authors;

        return view($view, compact('article', 'tags', 'authors', 'category'));
    }

    private function renderBySlugAndView($slug, $view, $categorySlug)
    {
        $article = Article::where('slug', $slug)->first();
        if (!$article) {
            return abort(404);
        }

        $category = $article->articleCategory;
        if (!$category || $category->slug !== $categorySlug) {
            return redirect('/');
        }

        $article->load(['authors.meta', 'articleTags']);
        $tags = $article->articleTags;
        $authors = $article->authors;

        $eventSpeakers = collect();
        $speakers = collect();
        if ($categorySlug === 'events') {
            $eventSpeakers = $article->eventSpeakers()->with('meta')->get();

            // Show both explicitly assigned event speakers and the article's authors.
            // Keep event speakers first and avoid displaying the same person twice.
            $speakers = $eventSpeakers->concat($authors)->unique('id')->values();
        }

        return view($view, compact('article', 'tags', 'authors', 'category', 'eventSpeakers', 'speakers'));
    }

    public function search(Request $request)
    {
        $key = $request->s;
        $articles = Article::with(['articleCategory', 'authors.meta'])
            ->where('status', 'approved')
            ->where(function ($query) use ($key) {
                $query->where('title', 'LIKE', "%$key%")
                    ->orWhere('content', 'LIKE', "%$key%")
                    ->orWhereHas('authors', function ($authorQuery) use ($key) {
                        $authorQuery->where('users.name', 'LIKE', "%$key%");
                    });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.search', compact('articles', 'key'));
    }

    public function ajax_search(Request $request)
    {
        $key = $request->s;
        return Article::select('id', 'title_image', 'status', 'views', 'title', 'created_at', 'category', 'slug')
            ->where('status', 'approved')
            ->where('title', 'LIKE', "%$key%")
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    public function ajax_loadmore(Request $request)
    {
        $articles = Article::with('articleCategory')->select('id', 'title', 'subtitle', 'title_image', 'slug', 'read_time', 'created_at', 'category')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('frontend.loadmore', compact('articles'));
    }

    public function pdfCounter(Request $request)
    {
        $art = Article::where('id', $request->id);
        $art->update([
            'downloads' => $art->first()->downloads + 1,
        ]);
    }
}
