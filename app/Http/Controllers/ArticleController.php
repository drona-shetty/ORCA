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
    public function index()
    {
        $articles = Article::with(['authors.meta', 'articleCategory'])
            ->select('id', 'downloads', 'status', 'title_image', 'views', 'title', 'created_at', 'category', 'slug', 'p_color', 'a_color', 'section_bg')

            ->orderBy('created_at', 'desc')
            ->paginate(10); // or any number per page

        return view('admin.article.listing', compact('articles'));
    }

    public function search_article(Request $request)
    {
        $query = $request->get('query');
        $articles = Article::with(['authors.meta', 'articleCategory'])
            ->select('id', 'status', 'title_image', 'views', 'title', 'created_at', 'category', 'slug', 'p_color', 'a_color', 'section_bg')
            ->where('title', 'LIKE', "%$query%")
            ->orderBy('created_at', 'desc')
            ->paginate(10); // Set desired per-page count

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
        $request->validate([
            'title' => 'required',
            'title_image' => 'required',
            'tags' => 'required',
            'category' => 'required',
            'content' => 'required',
            'wordcount' => 'required',
        ]);

        $read_time = max(1, round((int) $request['wordcount'] / 200));

        $tmpFile = $_FILES['title_image']['tmp_name'];
        $newFile = 'images/article/' . $_FILES['title_image']['name'];
        $result = move_uploaded_file($tmpFile, $newFile);

        $halfImageName = '';
        if (isset($_FILES['half_image']) && $_FILES['half_image']['error'] === UPLOAD_ERR_OK) {
            $tmpFile1 = $_FILES['half_image']['tmp_name'];
            $newFile1 = 'images/article/' . $_FILES['half_image']['name'];
            $result1 = move_uploaded_file($tmpFile1, $newFile1);
            if ($result1) {
                $halfImageName = $_FILES['half_image']['name'];
            }
        }

        $contentImageName = '';
        if (isset($_FILES['content_image'])) {
            $tmpFile2 = $_FILES['content_image']['tmp_name'];
            $newFile2 = 'images/article/' . $_FILES['content_image']['name'];
            $result2 = move_uploaded_file($tmpFile2, $newFile2);
            $contentImageName = $_FILES['content_image']['name'];
        }

        $createdDate = $request->filled('created_at') ? date("Y-m-d H:i:s", strtotime($request['created_at'])) : now();

        $slug = Str::slug($request['title']);

        $article = Article::create([
            'title' => $request['title'],
            'subtitle' => $request['subtitle'],
            'content' => $request['content'],
            'author_id' => '',
            'tags' => '',
            'category' => $request['category'],
            'slug' => $slug,
            'title_image' => $_FILES['title_image']['name'],
            'half_image' => $halfImageName,
            'content_image' => $contentImageName,
            'image_caption' => $request['image_caption'],
            'introduction' => $request['introduction'],
            'read_time' => $read_time,
            'keywords' => $request['keywords'],
            'created_at' => $createdDate,
            'p_color' => $request->p_color ?? '#ffffff',
            'a_color' => $request->a_color ?? '#e41e25',
            'section_bg' => $request['section_bg'] ?? '#000000',

        ]);

        DB::transaction(function () use ($article, $request) {
            $article->articleTags()->sync($request->input('tags', []));
            $article->authors()->sync($request->input('author_id', []));
        });

        return redirect('yn-admin/articles')->with('success', 'Article created successfully.');
    }
    
    public function show($slug, $id)
    {
        // ==========================================
        // 1. FETCH ARTICLE
        // ==========================================
        $article = Article::with(['authors.meta', 'articleTags', 'articleCategory'])->find($id);

        if (!$article) {
            return abort(404);
        }

        // ==========================================
        // 2. FETCH TAGS, AUTHORS AND CATEGORY
        // ==========================================
        $authors = $article->authors;
        $tags = $article->articleTags;
        $category = $article->articleCategory;
        $tag_ids = $tags->pluck('id')->map(function ($id) { return (int) $id; })->all();

        if (!$category) {
            return abort(404);
        }

        // ==========================================
        // 3. CATEGORY DISPLAY FLAGS
        // ==========================================

        $categoryName = strtolower(trim($category->category));

        $isIssueBrief = in_array($categoryName, [
            'issue brief',
            'issue briefs'
        ]);

        $isOpinionPiece = ($categoryName === 'opinion pieces');

        // ==========================================
        // 4. RELATED ARTICLES - OPINION PIECES
        // ==========================================

        $relatedArticles = collect();

        // --------------------------------------
        // PRIORITY 1: SAME CATEGORY
        // Newest articles first
        // --------------------------------------

        $relatedArticles = Article::where('status', 'approved')
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // --------------------------------------
        // PRIORITY 2: SIMILAR TAGS
        // Fill remaining slots
        // --------------------------------------

        if ($relatedArticles->count() < 4) {

            $currentTagIds = is_array($tag_ids)
                ? array_map('intval', $tag_ids)
                : [];

            $existingIds = $relatedArticles
                ->pluck('id')
                ->push($article->id)
                ->all();

            if (!empty($currentTagIds)) {

                $similarArticles = Article::where('status', 'approved')
                    ->whereNotIn('id', $existingIds)
                    ->whereHas('articleTags', function ($query) use ($currentTagIds) {
                        $query->whereIn('tags.id', $currentTagIds);
                    })
                    ->withCount(['articleTags as similarity_score' => function ($query) use ($currentTagIds) {
                        $query->whereIn('tags.id', $currentTagIds);
                    }])
                    ->orderByDesc('similarity_score')
                    ->orderByDesc('created_at')
                    ->take(4 - $relatedArticles->count())
                    ->get();

                $relatedArticles = $relatedArticles
                    ->concat($similarArticles)
                    ->values();
            }
        }

        // ==========================================
        // 5. ARTICLE URL REDIRECTION
        // ==========================================

        $slug = $category->slug;

        $viewMap = [
            'backgrounders' => "/{$article->slug}",
            'cicm' => "/article/{$article->slug}",
            'events' => "/events/{$article->slug}",
            'central-committee' => "/centralcommittee/20cc/{$article->slug}",
            'infographics' => "/infographics/{$article->slug}",
            'special-report' => "/specialreport/{$article->slug}",
        ];

        // ==========================================
        // 6. RETURN ARTICLE VIEW
        // ==========================================

        if (isset($viewMap[$slug])) {
            return redirect($viewMap[$slug]);
        }

        // Mapping China gets its own editorial article template.
        if ($slug === 'mapping-china') {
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
        $request->validate([
            'title' => 'required',
            'tags' => 'required',
            'category' => 'required',
            'content' => 'required',
            'wordcount' => 'required',
        ]);

        $article = Article::find($id);
        if (!$article) {
            return abort(404);
        }

        $read_time = max(1, round((int) $request['wordcount'] / 200));

        $article->title_image = $request->file('title_image') ? basename($request->file('title_image')->store('images/article', 'public')) : $article->title_image;
        $article->half_image = $request->file('half_image') ? basename($request->file('half_image')->store('images/article', 'public')) : $article->half_image;
        $article->content_image = $request->file('content_image') ? basename($request->file('content_image')->store('images/article', 'public')) : $article->content_image;

        $article->update([
            'title' => $request['title'],
            'subtitle' => $request['subtitle'],
            'content' => $request['content'],
            'category' => $request['category'],
            'slug' => Str::slug($request['title']),
            'title_image' => $article->title_image,
            'half_image' => $article->half_image,
            'content_image' => $article->content_image,
            'image_caption' => $request['image_caption'],
            'introduction' => $request['introduction'],
            'read_time' => $read_time,
            'keywords' => $request['keywords'],
            'created_at' => $request['created_at'],
            'p_color' => $request->input('p_color', $article->p_color),
            'a_color' => $request->input('a_color', $article->a_color),
            'section_bg' => $request->input('section_bg', $article->section_bg),

        ]);

        DB::transaction(function () use ($article, $request) {
            $article->articleTags()->sync($request->input('tags', []));
            $article->authors()->sync($request->input('author_id', []));
        });

        return redirect('yn-admin/articles')->with('success', 'Article updated successfully');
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

    public function featured($slug)
    {
        return $this->renderBySlugAndView($slug, 'frontend.article.featured', 'backgrounders');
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
        $authors = $article->authors;
        $category = $article->articleCategory;
        $tags = $article->articleTags;

        return view('frontend.article.special-report', compact('article', 'tags', 'authors', 'category'));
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
        $articles = Article::select('id', 'title', 'subtitle', 'title_image', 'slug', 'read_time', 'created_at', 'category')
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
