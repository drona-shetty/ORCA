<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ArticleController extends Controller
{    
    public function index()
    {
        $articles = Article::with(['authors.meta', 'articleCategory'])
            ->select(
                'id',
                'print_count',
                'status',
                'title_image',
                'views',
                'title',
                'created_at',
                'category',
                'slug',
                'p_color',
                'a_color',
                'section_bg'
            )
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.article.listing', compact('articles'));
    }
    
    public function search_article(Request $request)
    {
        $query = $request->get('query');

        $articles = Article::with(['authors.meta', 'articleCategory'])
            ->select(
                'id',
                'status',
                'title_image',
                'views',
                'title',
                'created_at',
                'category',
                'slug',
                'p_color',
                'a_color',
                'section_bg'
            )
            ->where('title', 'LIKE', "%{$query}%")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        if ($request->ajax()) {
            return view('admin.article.partial', compact('articles'))->render();
        }

        return view('admin.article.listing', compact('articles'));
    }

    public function create()
    {
        $tags = Tag::all();
        $categories = Category::all();

        $authors = User::whereIn('role', [
            'author',
            'administrator'
        ])->orderBy('name')->get();

        return view('admin.article.add', compact(
            'tags',
            'categories',
            'authors'
        ));
    }

    public function store(Request $request)
    {   
        $request->validate([
            'title' => 'required|string',
            'title_image' => 'required|image|mimes:jpg,jpeg,png,webp',
            'half_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'content_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'tags' => 'required|array',
            'tags.*' => 'integer|exists:tags,id',
            'author_id' => 'required|array',
            'author_id.*' => 'integer|exists:users,id',
            'category' => 'required|exists:categories,id',
            'content' => 'required',
            'wordcount' => 'required',
        ]);

        $tagIds = array_values(array_unique(array_map('intval', $request->input('tags', []))));
        $authorIds = array_values(array_unique(array_map('intval', $request->input('author_id', []))));

        $read_time = max(1, round((int) $request['wordcount'] / 200));

        $titleImageName = $this->storeArticleImage($request->file('title_image'));
        $halfImageName = $request->hasFile('half_image') ? $this->storeArticleImage($request->file('half_image')) : '';
        $contentImageName = $request->hasFile('content_image') ? $this->storeArticleImage($request->file('content_image')) : '';

        $createdDate = $request->filled('created_at') ? date("Y-m-d H:i:s", strtotime($request['created_at'])) : now();

        $slug = Str::slug($request['title']);

        $article = Article::create([
            'title' => $request['title'],
            'subtitle' => $request['subtitle'],
            'content' => $request['content'],
            'tags' => serialize($tagIds),
            'category' => $request['category'],
            'slug' => $slug,
            'title_image' => $titleImageName,
            'half_image' => $halfImageName,
            'content_image' => $contentImageName,
            'image_caption' => $request['image_caption'],
            'introduction' => $request['introduction'],
            'read_time' => $read_time,
            'keywords' => $request['keywords'],
            'author_id' => serialize($authorIds),
            'created_at' => $createdDate,
            'p_color' => $request->p_color ?? '#ffffff',
            'a_color' => $request->a_color ?? '#e41e25',
            'section_bg' => $request['section_bg'] ?? '#000000',
            'status' => $request->input('status', 'approved'),

        ]);

        DB::transaction(function () use ($article, $tagIds, $authorIds) {
            $article->articleTags()->sync($tagIds);
            $article->authors()->sync($authorIds);
        });

        return redirect('yn-admin/articles')->with('success', 'Article created successfully.');
    }

    public function show($first, $second)
    {
        // Support both historical URL parameter orders.
        if (ctype_digit((string) $first)) {
            $id = (int) $first;
            $requestedSlug = $second;
        } else {
            $id = (int) $second;
            $requestedSlug = $first;
        }

        $article = Article::with([
            'authors.meta',
            'articleTags',
            'articleCategory'
        ])->findOrFail($id);

        $category = $article->articleCategory;

        if (!$category) {
            abort(404);
        }

        // Redirect to the correct canonical URL.
        $canonicalUrl = $article->frontend_url;
        $canonicalPath = parse_url($canonicalUrl, PHP_URL_PATH);

        if (
            $requestedSlug !== $article->slug ||
            request()->getPathInfo() !== $canonicalPath
        ) {
            return redirect($canonicalUrl, 301);
        }

        $authors = $article->authors;
        $tags = $article->articleTags;

        $tag_ids = $tags->pluck('id')
            ->map(function ($id) {
                return (int) $id;
            })
            ->all();

        $categoryName = strtolower(trim($category->category));

        $isIssueBrief = in_array($categoryName, [
            'issue brief',
            'issue briefs'
        ]);

        $isOpinionPiece = ($categoryName === 'opinion pieces');

        // Related articles from the same category.
        $relatedArticles = Article::with('articleCategory')
            ->where('status', 'approved')
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // Fill remaining slots using shared tags.
        if ($relatedArticles->count() < 4 && !empty($tag_ids)) {

            $existingIds = $relatedArticles
                ->pluck('id')
                ->push($article->id)
                ->all();

            $similarArticles = Article::with('articleCategory')
                ->where('status', 'approved')
                ->whereNotIn('id', $existingIds)
                ->whereHas('articleTags', function ($query) use ($tag_ids) {
                    $query->whereIn('tags.id', $tag_ids);
                })
                ->withCount([
                    'articleTags as similarity_score' => function ($query) use ($tag_ids) {
                        $query->whereIn('tags.id', $tag_ids);
                    }
                ])
                ->orderByDesc('similarity_score')
                ->orderByDesc('created_at')
                ->take(4 - $relatedArticles->count())
                ->get();

            $relatedArticles = $relatedArticles
                ->concat($similarArticles)
                ->values();
        }

        // Mapping China uses its dedicated article template.
        if ($category->slug === 'mapping-china') {
            return view('frontend.article.mapping-china', compact(
                'article',
                'tags',
                'authors',
                'category',
                'isIssueBrief',
                'isOpinionPiece',
                'relatedArticles'
            ));
        }

        return view('frontend.article.view', compact(
            'article',
            'tags',
            'authors',
            'category',
            'isIssueBrief',
            'isOpinionPiece',
            'relatedArticles'
        ));
    }
    
    public function edit($id)
    {
        $article = Article::findOrFail($id);

        $tags = Tag::all();
        $categories = Category::all();

        $authors = User::whereIn('role', [
            'author',
            'administrator'
        ])->get();

        $tag_ids = $article->articleTags()->pluck('tags.id')->unique()->values()->all();
        if (empty($tag_ids)) {
            $legacyTagIds = @unserialize($article->tags ?? '');
            $tag_ids = is_array($legacyTagIds) ? array_values(array_unique(array_map('intval', $legacyTagIds))) : [];
        }

        $author_ids = $article->authors()
            ->pluck('users.id')
            ->unique()
            ->values()
            ->all();

        return view('admin.article.edit', compact(
            'tags',
            'tag_ids',
            'categories',
            'article',
            'authors',
            'author_ids'
        ));
    }

    public function update(Request $request, $id)
    {  
        $request->validate([
            'title' => 'required|string',
            'title_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'half_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'content_image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'tags' => 'required|array',
            'tags.*' => 'integer|exists:tags,id',
            'author_id' => 'required|array',
            'author_id.*' => 'integer|exists:users,id',
            'category' => 'required|exists:categories,id',
            'content' => 'required',
            'wordcount' => 'required',
            'created_at' => 'nullable|date',
        ]);
        $article = Article::findOrFail($id);
        $tagIds = array_values(array_unique(array_map('intval', $request->input('tags', []))));
        $authorIds = array_values(array_unique(array_map('intval', $request->input('author_id', []))));
        $readTime = max(1, (int) round((int) $request->input('wordcount') / 200));
        $titleImage = $request->hasFile('title_image') ? $this->storeArticleImage($request->file('title_image')) : $article->title_image;
        $halfImage = $request->hasFile('half_image') ? $this->storeArticleImage($request->file('half_image')) : $article->half_image;
        $contentImage = $request->hasFile('content_image') ? $this->storeArticleImage($request->file('content_image')) : $article->content_image;

        DB::transaction(function () use ($article, $request, $tagIds, $authorIds, $titleImage, $halfImage, $contentImage, $readTime) {
            $article->update([
                'title' => $request->input('title'),
                'subtitle' => $request->input('subtitle'),
                'content' => $request->input('content'),
                'tags' => serialize($tagIds),
                'author_id' => serialize($authorIds),
                'category' => $request->input('category'),
                'slug' => Str::slug($request->input('title')),
                'title_image' => $titleImage,
                'half_image' => $halfImage,
                'content_image' => $contentImage,
                'image_caption' => $request->input('image_caption'),
                'introduction' => $request->input('introduction'),
                'read_time' => $readTime,
                'keywords' => $request->input('keywords'),
                'created_at' => $request->filled('created_at') ? $request->input('created_at') : $article->created_at,
                'p_color' => $request->input('p_color', $article->p_color),
                'a_color' => $request->input('a_color', $article->a_color),
                'section_bg' => $request->input('section_bg', $article->section_bg),
            ]);
            $article->articleTags()->sync($tagIds);
            $article->authors()->sync($authorIds);
        });

        return redirect('yn-admin/articles')
            ->with('success', 'Article updated successfully');
    }

    private function storeArticleImage(UploadedFile $file)
    {
        $directory = public_path('images/article');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        $filename = Str::uuid()->toString() . '.' . ($file->extension() ?: 'jpg');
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
        return $this->renderByIdAndView(
            $id,
            $slug,
            'frontend.article.featured',
            'backgrounders'
        );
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

        $article->load([
            'authors.meta',
            'articleTags',
            'articleCategory'
        ]);

        if (
            !$article->articleCategory ||
            $article->articleCategory->slug !== 'special-report'
        ) {
            abort(404);
        }

        $authors = $article->authors;
        $category = $article->articleCategory;
        $tags = $article->articleTags;

        return view('frontend.article.special-report', compact(
            'article',
            'tags',
            'authors',
            'category'
        ));
    }
    
    private function renderBySlugAndView($slug, $view, $categorySlug)
    {
        $article = Article::where('slug', $slug)->first();

        if (!$article) {
            abort(404);
        }

        $category = Category::find($article->category);

        if (!$category || $category->slug !== $categorySlug) {
            return redirect('/');
        }

        // Prefer the tag pivot table, with a fallback for legacy articles.
        $article->load(['authors.meta', 'articleTags']);
        $tags = $article->articleTags;

        if ($tags->isEmpty()) {
            $legacyTagIds = @unserialize($article->tags ?? '');
            $legacyTagIds = is_array($legacyTagIds) ? $legacyTagIds : [];
            $tags = Tag::whereIn('id', $legacyTagIds)->get();
        }

        // Load authors and their profile details for the event Speakers section.

        $authors = $article->authors;

        // For event articles, every assigned author is a speaker.
        $speakers = $categorySlug === 'events'
            ? $authors
            : collect();

        return view($view, compact(
            'article',
            'tags',
            'authors',
            'category',
            'speakers'
        ));
    }
        
    public function search(Request $request)
    {
        $key = $request->s;

        $articles = Article::with([
            'articleCategory',
            'authors.meta'
        ])
            ->where('status', 'approved')
            ->where(function ($query) use ($key) {
                $query->where('title', 'LIKE', "%{$key}%")
                    ->orWhere('content', 'LIKE', "%{$key}%")
                    ->orWhereHas('authors', function ($authorQuery) use ($key) {
                        $authorQuery->where(
                            'users.name',
                            'LIKE',
                            "%{$key}%"
                        );
                    });
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.search', compact('articles', 'key'));
    }

    public function ajax_search(Request $request)
    {
        $key = $request->s;
        return Article::select('id', 'title_image', 'status', 'views', 'author_id', 'title', 'created_at', 'category', 'slug')
            ->where('status', 'approved')
            ->where('title', 'LIKE', "%$key%")
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    }

    public function ajax_loadmore(Request $request)
    {
        $articles = Article::select('id', 'title', 'subtitle', 'title_image', 'slug', 'read_time', 'created_at', 'category')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('frontend.loadmore', compact('articles'));
    }

    /**
     * Download a CiCM edition as a cached PDF.
     * Generate the PDF only when the cached file is missing.
     */
    public function cicmPdf($id)
    {
        $article = Article::with(['authors.meta', 'articleCategory'])->findOrFail($id);

        abort_unless(optional($article->articleCategory)->slug === 'cicm', 404);

        // Keep serving the historical date-based PDF when one already exists.
        $legacyPdfPath = public_path('images/cicmpdf/' . optional($article->created_at)->format('d.m.y') . '.pdf');
        if (File::exists($legacyPdfPath)) {
            return response()->download(
                $legacyPdfPath,
                Str::slug($article->title ?: 'cicm-edition') . '.pdf',
                ['Content-Type' => 'application/pdf']
            );
        }

        $directory = storage_path('app/public/cicmpdf');
        $pdfPath = $directory . DIRECTORY_SEPARATOR . $article->id . '.pdf';

        if (!File::exists($pdfPath)) {
            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true, true);
            }

            $pdf = Pdf::loadView('frontend.pdf.cicm', compact('article'))
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => false,
                    'chroot' => [public_path(), storage_path()],
                    'defaultFont' => 'DejaVu Sans',
                ]);

            $pdf->save($pdfPath);
        }

        return response()->download(
            $pdfPath,
            Str::slug($article->title ?: 'cicm-edition') . '.pdf',
            ['Content-Type' => 'application/pdf']
        );
    }

    public function pdfCounter(Request $request)
    {
        $art = Article::where('id', $request->id);
        $art->update([
            'downloads' => $art->first()->downloads + 1,
        ]);
    }

    public function trackPrint(Request $request)
    {
        $article = Article::findOrFail($request->article_id);
        $article->increment('print_count');

        return response()->json([
            'success' => true
        ]);
    }

    private function renderByIdAndView($id, $slug, $view, $categorySlug)
    {
        $article = Article::with([
            'authors.meta',
            'articleTags',
            'articleCategory'
        ])->findOrFail($id);

        $category = $article->articleCategory;

        if (!$category || $category->slug !== $categorySlug) {
            abort(404);
        }

        if ($article->slug !== $slug) {
            return redirect($article->frontend_url, 301);
        }

        $tags = $article->articleTags;
        $authors = $article->authors;

        return view($view, compact(
            'article',
            'tags',
            'authors',
            'category'
        ));
    }

    public function featuredLegacy($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();

        $category = $article->articleCategory;

        if (!$category || $category->slug !== 'backgrounders') {
            abort(404);
        }

        return redirect($article->frontend_url, 301);
    }
}
