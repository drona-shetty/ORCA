<?php

namespace App\Http\Controllers;

use App\Models\Graphs;
use App\Models\User;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Graphs::orderBy('sequence_no', 'asc')->get();

        // Fetch matching authors and their profile metadata
        $authorImages = User::where('role', 'author')
            ->whereIn('name', $teams->pluck('name')->filter()->unique())
            ->with('meta')
            ->get()
            ->keyBy(function ($user) {
                return strtolower(trim(
                    preg_replace('/\s+/', ' ', $user->name)
                ));
            });

        // Prepare the image path for every team member
        $teamImages = $teams->mapWithKeys(function ($team) use ($authorImages) {

            $name = strtolower(trim(
                preg_replace('/\s+/', ' ', $team->name)
            ));

            $author = $authorImages->get($name);

            $avatar = $author && $author->meta
                ? $author->meta->avatar
                : null;

            return [
                $team->id => $avatar
                    ? asset('images/author/' . $avatar)
                    : asset('images/graph/' . $team->image)
            ];
        });

        // Normalise designation for reliable matching
        $normalise = function ($designation) {
            return strtolower(
                preg_replace('/\s+/', ' ', trim($designation ?? ''))
            );
        };

        // Section 1: Director & Senior Research Associate
        $leadership = $teams->filter(function ($team) use ($normalise) {
            $designation = $normalise($team->designation);

            return in_array($designation, [
                'director, orca',
                'director orca consultancy and senior research associate orca',
                'senior research associate, orca',
            ]);
        })->values();

        // Section 2: Research Associates
        $associates = $teams->filter(function ($team) use ($normalise) {
            $designation = $normalise($team->designation);

            return in_array($designation, [
                'research associate, orca',
                'junior research associate, orca',
            ]);
        })->values();

        // Section 3: Project Team
        $projectTeam = $teams->filter(function ($team) use ($normalise) {
            $designation = $normalise($team->designation);

            return in_array($designation, [
                'project assistant, orca',
                'project linguist, orca',
                'research intern',
            ]);
        })->values();

        // Unique modal identifiers
        $teamSlugs = $teams->mapWithKeys(function ($team) {
            return [
                $team->id => 'orca-member-' . $team->id,
            ];
        });

        return view('teampage', compact(
            'teams',
            'leadership',
            'associates',
            'projectTeam',
            'teamSlugs',
            'teamImages'
        ));
    }
}
