<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\partners;


class PartnersController extends Controller
{
    //  запрос на получение партнеров
    public function getPartners(Request $request)
    {
        $project = $this->resolveProject($request);
        if ($project === null) {
            return $this->invalidProject();
        }

        return response()->json(partners::forProject($project)->get(), 200);
    }

    //  запрос на получение партнера
    public function getPartnerBySlug(Request $request, $slug)
    {
        $project = $this->resolveProject($request);
        if ($project === null) {
            return $this->invalidProject();
        }

        $partner = partners::forProject($project)->where('slug', $slug)->with('videos', 'articles', 'fillers')->first();
        if (empty($partner)) {
            $partner = partners::forProject($project)->where('id', $slug)->with('videos', 'articles', 'fillers')->first();
        }
        if (!empty($partner)) {
            return response()->json($partner, 200);
        }
        return response()->json(['message' => 'Партнер не найден'], 404);
    }

    private function resolveProject(Request $request): ?string
    {
        $query = $request->query->all();
        $project = array_key_exists('project', $query)
            ? $query['project']
            : partners::PROJECT_OKOLOKALYANA;

        if (! is_string($project) || ! array_key_exists($project, partners::PROJECTS)) {
            return null;
        }

        return $project;
    }

    private function invalidProject()
    {
        return response()->json([
            'message' => 'The given project is invalid.',
        ], 422);
    }
}
