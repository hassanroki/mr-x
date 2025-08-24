<?php
namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Projects Page
    public function page(Request $request)
    {
        return view("frontend.pages.projects");
    }

    // Project Data
    public function projectData(Request $request)
    {
        return response()->json(Project::all());
    }
}
