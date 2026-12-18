<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.listing', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required',
        ]);

        $request = request()->all();

        if (isset($request['title']) && !empty($request['title'])) {
            $request['title'] = $request['title'];
        }
        $slug = Str::of($request['category'])->slug('-');

        $request['slug'] = $slug;

        Category::create($request);

        return redirect('yn-admin/category')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        if ($slug === 'special-issues' || $slug === 'special-issue') {
            return redirect('/category/special-report', 301);
        }

        $category = Category::where('slug', $slug)->first();
        if ($slug == 'cicm') {
            $editorialTeam = ['Arushi Sharma', 'Chitra Nair', 'Neha Maurya', 'Omkar Bhole', 'Ophelia Yumlembam', 'Rahul Karan Reddy'];
            $users = User::whereIn('name', $editorialTeam)->get()->sortBy(function ($user) use ($editorialTeam) {
                return array_search($user->name, $editorialTeam);
            })->values();

            $articles = Article::with([
                'authors.meta',
                'articleCategory'
            ])
            ->select(
                'id',
                'tags',
                'category',
                'title',
                'subtitle',
                'introduction',
                'slug',
                'created_at',
                'title_image'
            )
            ->where('category', $category['id'])
            ->orderBy('created_at', 'desc')
            ->get();

            $monthsYearArticle = [];
            foreach ($articles as $article) {
                $articleFormattedDate = date('F Y', strtotime($article->created_at));
                $monthsYearArticle[$articleFormattedDate][] = $article;
            }

            return view('frontend.category.cicm', compact('category', 'articles', 'monthsYearArticle', 'users'));
        } else {
            $articles = Article::select('id', 'tags', 'category', 'title', 'subtitle', 'introduction', 'slug', 'created_at', 'title_image', 'author_id')->where('category', $category['id'])->orderBy('created_at', 'desc')->get();
        }

        if ($slug == 'mapping-china') {
            return view('frontend.category.mapping-china', compact('category', 'articles'));
        }

        if ($slug == 'issue-brief') {
            $opinionTagIds = [42, 43, 44, 46, 48, 50, 51, 52, 54, 59];

            $opinionTags = Tag::whereIn('id', $opinionTagIds)
                ->orderBy('tag')
                ->get();

            return view('frontend.category.issue-brief', compact(
                'category',
                'articles',
                'opinionTags'
            ));
        } else if ($slug == 'cicm-insights') {
            return view('frontend.category.cicm-insights', compact('category', 'articles'));
        } else if ($slug == 'expert-speak') {
            return view('frontend.category.expert-speak', compact('category', 'articles'));
        } else if ($slug == 'special-report') {
            $specialReports = Article::with(['authors.meta', 'articleTags', 'articleCategory'])
                ->select('id', 'category', 'title', 'subtitle', 'introduction', 'slug', 'created_at', 'title_image')
                ->where('category', $category['id'])
                ->orderBy('created_at', 'desc')
                ->get();

            $specialIssueCategoryIds = Category::whereIn('slug', ['special-issues', 'special-issue'])->pluck('id');
            $specialIssues = collect();

            if ($specialIssueCategoryIds->isNotEmpty()) {
                $specialIssues = Article::with(['authors.meta', 'articleTags', 'articleCategory'])
                    ->select('id', 'category', 'title', 'subtitle', 'introduction', 'slug', 'created_at', 'title_image')
                    ->whereIn('category', $specialIssueCategoryIds)
                    ->orderBy('created_at', 'desc')
                    ->get();
            }

            return view('frontend.category.special-report', compact(
                'category',
                'specialReports',
                'specialIssues'
            ));
        } else if ($slug == 'opinion-pieces') {
            $opinionTagIds = [42, 43, 44, 46, 48, 50, 51, 52, 54, 59];

            $opinionTags = Tag::whereIn('id', $opinionTagIds)
                ->orderBy('tag')
                ->get();

            return view('frontend.category.opinion-pieces', compact(
                'category',
                'articles',
                'opinionTags'
            ));
        } else { //reviewing-chinese-culture,backgrounders
            return view('frontend.category.view', compact('category', 'articles'));
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $category = Category::where('id', $id)->first();
        return view('admin.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'category' => 'required',
        ]);

        $category = Category::where('id', $id);
        $slug = Str::of($request['category'])->slug('-');

        $request['slug'] = $slug;

        $category->update([
            'category' => $request['category'],
            'slug' => $request['slug'],
            'title' => isset($request['title']) && !empty($request['title']) ? $request['title'] : null,
        ]);

        return redirect('yn-admin/category')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category = Category::where('id', $id);
        $category->delete();

        return redirect('yn-admin/category')
            ->with('success', 'Category deleted successfully');
    }

    public function check_if_used(Request $request)
    {
        // $id = $request->id;
        // $articles = Article::select('title','id', 'slug')->where('category', $id)->get();
        $articles = array();
        return $articles;
    }
}
