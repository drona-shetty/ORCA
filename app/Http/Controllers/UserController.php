<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\DMArticle;
use App\Models\User;
use App\Models\UserMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = User::where('role', 'author')->orderBy('name', 'asc')->paginate(15);
        return view('admin.user.listing', compact('users'));
    }

    public function search_author(Request $request)
    {
        $search = $request->input('query');

        $users = User::where('role', 'author')
            ->where('name', 'LIKE', "%{$search}%")
            ->orWhere('email', 'LIKE', "%{$search}%")
            ->paginate(15);

        if ($request->ajax()) {
            return view('admin.user.partial', compact('users'))->render();
        }

        return view('admin.user.listing', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.user.add');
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
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
        ]);

        if ($request->role == 'author') {
            $user = User::create(request(['name', 'email', 'password', 'role']));
        } else {
            $user = User::create(request(['name', 'email', 'password']));
        }

        $request = request()->all();

        if ($_FILES['avatar']['name'] != '') {
            $tmpFile = $_FILES['avatar']['tmp_name'];
            $newFile = 'images/author/' . $_FILES['avatar']['name'];
            $result = move_uploaded_file($tmpFile, $newFile);

            $request['avatar'] = $_FILES['avatar']['name'];
        } elseif ($request['gender'] == 'female') {
            $request['avatar'] = 'female.jpg';
        } else {
            $request['avatar'] = 'default.png';
        }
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
        $meta = [
            'user_id' => $user->id,
            'avatar' => $request['avatar'],
            'gender' => $request['gender'],
            'about' => $request['about'],
            'facebook' => $request['facebook'],
            'linkedin' => $request['linkedin'],
            'instagram' => $request['instagram'],
            'twitter' => $request['twitter'],
            'slug' => Str::of($request['name'])->slug('-'),
        ];
        UserMeta::create($meta);

        return redirect('yn-admin/users')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    
    public function show($slug)
    {
        $user_meta = UserMeta::where('slug', $slug)->firstOrFail();
        $user = User::findOrFail($user_meta->user_id);

        // Support both new pivot-based author assignment
        // and legacy serialized author_id values.
        $serializedIntegerPattern = '%i:' . $user->id . ';%';
        $serializedStringPattern = '%s:' . strlen((string) $user->id)
            . ':"' . $user->id . '";%';

        $a = Article::with('articleCategory')
            ->select(
                'id',
                'tags',
                'title_image',
                'views',
                'author_id',
                'title',
                'created_at',
                'category',
                'slug'
            )
            ->where('status', 'approved')
            ->where(function ($query) use (
                $user,
                $serializedIntegerPattern,
                $serializedStringPattern
            ) {
                // New method: article_user pivot relationship.
                $query->whereHas('authors', function ($authorQuery) use ($user) {
                    $authorQuery->where('users.id', $user->id);
                })

                // Old method: serialized integer author IDs.
                ->orWhere('author_id', 'LIKE', $serializedIntegerPattern)

                // Old method: serialized string author IDs.
                ->orWhere('author_id', 'LIKE', $serializedStringPattern);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // DMArticle does not use the Article authors() relationship.
        // Retain its legacy serialized author_id support.
        $episodes = DMArticle::select(
            'id',
            'tags',
            'title_image',
            'views',
            'author_id',
            'title',
            'created_at',
            'category',
            'slug'
        )
            ->where('status', 'approved')
            ->where(function ($query) use (
                $serializedIntegerPattern,
                $serializedStringPattern
            ) {
                $query->where('author_id', 'LIKE', $serializedIntegerPattern)
                    ->orWhere('author_id', 'LIKE', $serializedStringPattern);
            })
            ->get();

        $articles = $a->merge($episodes)
            ->sortByDesc('created_at')
            ->values();

        return view(
            'frontend.author.view',
            compact('user', 'articles', 'user_meta')
        );
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::where('id', $id)->first();
        $user_meta = UserMeta::where('user_id', $id)->first();
        return view('admin.user.edit', compact('user', 'user_meta'));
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
            'name' => 'required',
            'email' => 'required',
        ]);

        $user = User::where('id', $id);
        $user_meta = UserMeta::where('user_id', $id)->first();

        $request = request()->all();

        if ($_FILES['avatar']['name'] != '') {
            $tmpFile = $_FILES['avatar']['tmp_name'];
            $newFile = 'images/author/' . $_FILES['avatar']['name'];
            $result = move_uploaded_file($tmpFile, $newFile);

            $request['avatar'] = $_FILES['avatar']['name'];
        } else {
            $request['avatar'] = $user_meta->avatar;
        }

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

        $meta = [
            'user_id' => $id,
            'avatar' => $request['avatar'],
            'gender' => $request['gender'],
            'about' => $request['about'],
            'facebook' => $request['facebook'],
            'linkedin' => $request['linkedin'],
            'instagram' => $request['instagram'],
            'twitter' => $request['twitter'],
            'slug' => Str::of($request['name'])->slug('-'),
        ];
        $user->update([
            'name' => $request['name'],
            'email' => $request['email'],
        ]);

        UserMeta::where('user_id', $id)->update($meta);

        return redirect('yn-admin/users')->with('success', 'User created successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function all_users()
    {
        $users = User::all();
        return view('admin.all-users', compact('users'));
    }

    public function showAuthors(Request $request)
    {
        $users = User::where('role', 'author')
            ->with('meta')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));

                $query->where('name', 'LIKE', '%' . $search . '%');
            })
            ->when(
                !$request->filled('search') &&
                preg_match('/^[A-Z]$/i', $request->input('letter', '')),
                function ($query) use ($request) {
                    $letter = strtoupper($request->input('letter'));

                    $query->where('name', 'LIKE', $letter . '%');
                }
            )
            ->orderBy('name', 'asc')
            ->paginate(15);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('frontend.author.partial', compact('users'))->render(),
                'hasMore' => $users->hasMorePages(),
            ]);
        }

        return view('frontend.author.list', compact('users'));
    }
}
