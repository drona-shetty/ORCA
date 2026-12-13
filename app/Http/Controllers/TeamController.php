<?php

namespace App\Http\Controllers;

use App\Models\Graphs;
use App\Models\User;
use App\Models\UserMeta;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Graphs::orderBy('sequence_no', 'asc')->get();

        // Fetch users and their author profile slugs
        $users = User::select('id', 'name')->get();

        $userMetas = UserMeta::whereIn('user_id', $users->pluck('id'))
            ->get(['user_id', 'slug'])
            ->keyBy('user_id');

        // Map author slugs against team member names
        $authorSlugs = [];

        foreach ($users as $user) {
            $meta = $userMetas->get($user->id);

            if ($meta && $meta->slug) {
                $authorSlugs[strtolower(trim($user->name))] = $meta->slug;
            }
        }

        $normalise = function ($designation) {
            return strtolower(
                preg_replace('/\s+/', ' ', trim($designation ?? ''))
            );
        };

        $leadership = $teams->filter(function ($team) use ($normalise) {
            return $normalise($team->category) === 'senior leadership';
        })->values();

        $associates = $teams->filter(function ($team) use ($normalise) {
            return $normalise($team->category) === 'research staff';
        })->values();

        $projectTeam = $teams->filter(function ($team) use ($normalise) {
            return $normalise($team->category) === 'consultants';
        })->values();

        $interns = $teams->filter(function ($team) use ($normalise) {
            return $normalise($team->category) === 'interns';
        })->values();

        return view('teampage', compact(
            'teams',
            'leadership',
            'associates',
            'projectTeam',
            'authorSlugs',
            'interns'
        ));
    }
}
