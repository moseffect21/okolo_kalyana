<?php

namespace App\Http\Controllers\Taplink;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

//модели
use App\Models\TaplinkCategory;

class TaplinkController extends Controller
{
    /*
        Запрос на получение категорий ссылок
    */
    public function getTaplinkCategoriesWithLinks(Request $request)
    {
        $query = $request->query->all();
        $project = array_key_exists('project', $query)
            ? $query['project']
            : TaplinkCategory::PROJECT_OKOLOKALYANA;

        if (! is_string($project) || ! array_key_exists($project, TaplinkCategory::PROJECTS)) {
            return response()->json([
                'message' => 'The given project is invalid.',
            ], 422);
        }

        $categories = TaplinkCategory::with(['links'])
            ->forProject($project)
            ->get()
            ->sortBy('order');

        return response()->json($categories, 200);
    }
}
