<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;

class ProjectController extends Controller
{
    public function index(): JsonResponse
    {
        $projects = Project::query()
            ->latest('completed_at')
            ->latest('id')
            ->get();

        return response()->json([
            'data' => $projects,
        ]);
    }
}
