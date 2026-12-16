<?php

namespace App\Http\Controllers;

use App\Models\Homepage;
use App\Models\User;
use App\Models\UserMeta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $user_meta = UserMeta::where('user_id', $user->id)->first();

        // Keep dashboard figures aggregated in the controller instead of loading
        // every article into the Blade view.
        $articleStatusCounts = \App\Models\Article::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalArticles = (int) $articleStatusCounts->sum();
        $approvedArticles = (int) ($articleStatusCounts['approved'] ?? 0);
        $pendingArticles = (int) ($articleStatusCounts['processing'] ?? 0);
        $totalViews = (int) \App\Models\Article::where('status', 'approved')->sum('views');
        $totalAuthors = User::where('role', 'author')->count();
        $totalUsers = User::count();
        $totalCategories = \App\Models\Category::count();
        $totalTags = \App\Models\Tag::count();
        $totalSubscribers = \App\Models\Subscriber::count();

        $recentArticles = \App\Models\Article::with('articleCategory')
            ->latest('created_at')
            ->take(6)
            ->get();

        $monthlyArticleCounts = collect();
        for ($offset = 5; $offset >= 0; $offset--) {
            $month = now()->copy()->subMonths($offset);
            $monthlyArticleCounts->put($month->format('Y-m'), [
                'label' => $month->format('M'),
                'total' => 0,
            ]);
        }

        $monthlyResults = \App\Models\Article::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month_key, COUNT(*) as total")
            ->where('created_at', '>=', now()->copy()->subMonths(5)->startOfMonth())
            ->groupBy('month_key')
            ->orderBy('month_key')
            ->get();

        foreach ($monthlyResults as $result) {
            if ($monthlyArticleCounts->has($result->month_key)) {
                $monthData = $monthlyArticleCounts->get($result->month_key);
                $monthData['total'] = (int) $result->total;
                $monthlyArticleCounts->put($result->month_key, $monthData);
            }
        }

        $topArticles = \App\Models\Article::where('status', 'approved')
            ->orderByDesc('views')
            ->take(5)
            ->get(['id', 'title', 'slug', 'views', 'category']);

        return view('admin.dashboard', compact(
            'user',
            'user_meta',
            'totalArticles',
            'approvedArticles',
            'pendingArticles',
            'totalViews',
            'totalAuthors',
            'totalUsers',
            'totalCategories',
            'totalTags',
            'totalSubscribers',
            'recentArticles',
            'monthlyArticleCounts',
            'topArticles'
        ));
    }

    public function update_profile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:3072',
            'gender' => 'nullable|in:male,female,other',
            'about' => 'nullable|string|max:2000',
            'facebook' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'instagram' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
        ]);

        $userMeta = UserMeta::firstOrNew(['user_id' => $user->id]);
        $avatar = $userMeta->avatar ?: 'default.png';
        $newAvatarPath = null;

        try {
            if ($request->hasFile('avatar')) {
                $directory = public_path('images/author');

                if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
                    throw new \RuntimeException('Unable to create the author image directory.');
                }

                $extension = strtolower($request->file('avatar')->getClientOriginalExtension() ?: 'jpg');
                $avatar = (string) \Illuminate\Support\Str::uuid() . '.' . $extension;
                $request->file('avatar')->move($directory, $avatar);
                $newAvatarPath = $directory . DIRECTORY_SEPARATOR . $avatar;
            }

            \Illuminate\Support\Facades\DB::transaction(function () use ($user, $userMeta, $validated, $avatar) {
                $user->update([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ]);

                $userMeta->fill([
                    'user_id' => $user->id,
                    'avatar' => $avatar,
                    'gender' => $validated['gender'] ?? $userMeta->gender,
                    'about' => $validated['about'] ?? $userMeta->about,
                    'facebook' => $validated['facebook'] ?? $userMeta->facebook,
                    'linkedin' => $validated['linkedin'] ?? $userMeta->linkedin,
                    'instagram' => $validated['instagram'] ?? $userMeta->instagram,
                    'twitter' => $validated['twitter'] ?? $userMeta->twitter,
                ]);
                $userMeta->save();
            });
        } catch (\Throwable $exception) {
            if ($newAvatarPath && is_file($newAvatarPath)) {
                @unlink($newAvatarPath);
            }

            throw $exception;
        }

        return redirect('yn-admin')->with('success', 'Profile updated successfully.');
    }

    public function s_first(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'sfirst_heading',
        ], [
            'meta_value' => $request->sfirst_heading,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'sfirst_title',
        ], [
            'meta_value' => $request->sfirst_title,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'sfirst_subtitle',
        ], [
            'meta_value' => $request->sfirst_subtitle,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'sfirst_desc',
        ], [
            'meta_value' => $request->sfirst_desc,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'sfirst_articles',
        ], [
            'meta_value' => serialize($request->sfirst_articles),
        ]);

        return redirect('yn-admin');
    }

    public function s_second(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'swatch_heading',
        ], [
            'meta_value' => $request->swatch_heading,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'swatch_featured',
        ], [
            'meta_value' => $request->swatch_featured,
        ]);

        Homepage::updateOrCreate([
            'meta_key' => 'swatch_others',
        ], [
            'meta_value' => serialize($request->swatch_others),
        ]);

        return redirect('yn-admin');
    }

    public function s_featured(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'sfeatured_heading',
        ], [
            'meta_value' => $request->sfeatured_heading,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'sfeatured_aticle',
        ], [
            'meta_value' => $request->sfeatured_aticle,
        ]);

        return redirect('yn-admin');
    }

    public function s_agenda(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'sagenda_heading',
        ], [
            'meta_value' => $request->sagenda_heading,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'sagenda_articles',
        ], [
            'meta_value' => serialize($request->sagenda_articles),
        ]);

        return redirect('yn-admin');
    }

    public function s_scoop(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'sscoop_heading',
        ], [
            'meta_value' => $request->sscoop_heading,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'sscoop_articles',
        ], [
            'meta_value' => serialize($request->sscoop_articles),
        ]);

        return redirect('yn-admin');
    }

    public function s_fullscreen(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'sfullscreen_heading',
        ], [
            'meta_value' => $request->sfullscreen_heading,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'sfullscreen_articles',
        ], [
            'meta_value' => serialize($request->sfullscreen_articles),
        ]);

        return redirect('yn-admin');
    }

    public function s_g_three(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'sgthree_heading',
        ], [
            'meta_value' => $request->sgthree_heading,
        ]);
        Homepage::updateOrCreate([
            'meta_key' => 'sgthree_articles',
        ], [
            'meta_value' => serialize($request->sgthree_articles),
        ]);

        return redirect('yn-admin');
    }

    public function s_g_five(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'sgfive_articles',
        ], [
            'meta_value' => serialize($request->sgfive_articles),
        ]);

        return redirect('yn-admin');
    }

    public function s_last(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'slast_heading',
        ], [
            'meta_value' => $request->slast_heading,
        ]);

        return redirect('yn-admin');
    }

    public function case_studies(Request $request)
    {
        Homepage::updateOrCreate([
            'meta_key' => 'cs_featured',
        ], [
            'meta_value' => $request->cs_featured,
        ]);

        Homepage::updateOrCreate([
            'meta_key' => 'cs_grid',
        ], [
            'meta_value' => serialize($request->cs_grid),
        ]);

        return redirect('yn-admin');
    }

    public function get_meta($meta_key)
    {
        $meta = Homepage::where('meta_key', $meta_key)->first();
        if ($meta == null) {
            return null;
        } else {
            return $meta->meta_value;
        }
    }
}
