<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use App\Models\UserMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
            'name' => 'required',
            'email' => 'required|email',
        ]);

        $request = request()->all();
        $user = User::where('id', Auth::user()->id)->first();
        $user_meta = UserMeta::where('user_id', $user->id)->first();
        //var_dump($request['avatar']);die;
        if ($_FILES['avatar']['name'] != '') {
            $tmpFile = $_FILES['avatar']['tmp_name'];
            $newFile = 'images/author/' . $_FILES['avatar']['name'];
            $result = move_uploaded_file($tmpFile, $newFile);

            $request['avatar'] = $_FILES['avatar']['name'];
        } else {
            $request['avatar'] = $user_meta->avatar;
        }

        $user->update([
            'name' => $request['name'],
            'email' => $request['email'],
        ]);
        if ($request['facebook'] == '') {
            $request['facebook'] = '#';
        }

        if ($request['linkedin'] == '') {
            $request['linkedin'] = '#';
        }

        if ($request['instagram'] == '') {
            $request['instagram'] = '#';
        }

        if ($request['twitter'] == '') {
            $request['twitter'] = '#';
        }

        $user_meta->update([
            'about' => $request['about'],
            'gender' => $request['gender'],
            'facebook' => $request['facebook'],
            'linkedin' => $request['linkedin'],
            'instagram' => $request['instagram'],
            'twitter' => $request['twitter'],
            'avatar' => $request['avatar'],
            'slug' => Str::of($request['name'])->slug('-'),
        ]);

        return redirect('yn-author')->with('success', 'Profile updated successfully');
    }

    public function articles()
    {
        $articles = Auth::user()->articles()->with('articleCategory')
            ->select('articles.id', 'articles.category', 'articles.status', 'articles.title', 'articles.slug', 'articles.created_at', 'articles.views')
            ->latest('articles.created_at')->get();
        return view('author.listing', compact('articles'));
    }

    public function update_article(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'title_image' => 'required',
            'tags' => 'required',
            'category' => 'required',
            'content' => 'required',
            'wordcount' => 'required',
        ]);

        $read_time = round((int) $request['wordcount'] / 200);
        if ($read_time < 1) {
            $read_time = 1;
        }

        $slug = Str::of($request['title'])->slug('-');
        $article = Article::whereKey($id)->whereHas('authors', function ($query) {
            $query->where('users.id', Auth::id());
        })->firstOrFail();

        if ($_FILES['title_image']['name'] != '') {
            $tmpFile = $_FILES['title_image']['tmp_name'];
            $newFile = 'images/article/' . $_FILES['title_image']['name'];
            $result = move_uploaded_file($tmpFile, $newFile);
            $title_image = $_FILES['title_image']['name'];
        } else {
            $title_image = $article->title_image;
        }

        DB::transaction(function () use ($article, $request, $slug, $title_image, $read_time) {
            $article->update([
                'title' => $request->input('title'), 'content' => $request->input('content'),
                'category' => $request->input('category'), 'slug' => $slug,
                'subtitle' => $request->input('subtitle'), 'title_image' => $title_image,
                'image_caption' => $request->input('image_caption'), 'introduction' => $request->input('introduction'),
                'read_time' => $read_time, 'created_at' => $request->input('created_at'),
            ]);
            $article->articleTags()->sync($request->input('tags', []));
        });

        return redirect('yn-author/articles')
            ->with('success', 'Article updated successfully');
    }

    public function edit_article($id)
    {
        $tags = Tag::all();
        $categories = Category::all();
        $article = Article::whereKey($id)->whereHas('authors', function ($query) {
            $query->where('users.id', Auth::id());
        })->with('articleTags')->firstOrFail();
        $tag_ids = $article->articleTags->pluck('id')->map(function ($id) { return (int) $id; })->all();
        return view('author.edit-article', compact('tags', 'categories', 'article', 'tag_ids'));
    }

    public function delete_article($id)
    {
        $article = Article::whereKey($id)->whereHas('authors', function ($query) {
            $query->where('users.id', Auth::id());
        })->firstOrFail();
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
            'title' => 'required',
            'title_image' => 'required',
            'tags' => 'required',
            'category' => 'required',
            'content' => 'required',
            'wordcount' => 'required',
        ]);

        $read_time = round((int) $request['wordcount'] / 200);
        if ($read_time < 1) {
            $read_time = 1;
        }

        $tmpFile = $_FILES['title_image']['tmp_name'];
        $newFile = 'images/article/' . $_FILES['title_image']['name'];
        $result = move_uploaded_file($tmpFile, $newFile);

        $slug = Str::of($request->input('title'))->slug('-');
        DB::transaction(function () use ($request, $slug, $read_time) {
            $article = Article::create([
                'title' => $request->input('title'), 'subtitle' => $request->input('subtitle'),
                'content' => $request->input('content'), 'author_id' => '', 'tags' => '', 'category' => $request->input('category'),
                'slug' => $slug, 'title_image' => $_FILES['title_image']['name'],
                'image_caption' => $request->input('image_caption'), 'introduction' => $request->input('introduction'),
                'read_time' => $read_time, 'created_at' => $request->input('created_at', now()), 'status' => 'draft',
            ]);
            $article->articleTags()->sync($request->input('tags', []));
            $article->authors()->sync([Auth::id()]);
        });

        return redirect('yn-author/articles')
            ->with('success', 'Article created successfully.');
    }

    public function show($slug)
    {

    }

    public function hasArticle($id)
    {
        return Article::whereHas('authors', function ($query) use ($id) {
            $query->where('users.id', $id);
        })->get(['title', 'id']);
    }
}

