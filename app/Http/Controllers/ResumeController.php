<?php
namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Language;
use App\Models\Resume;
use App\Models\Skill;
use Illuminate\Http\Request;

class ResumeController extends Controller
{
    // Page
    public function page(Request $request)
    {
        return view("frontend.pages.resume");
    }

    // Resume Link
    public function resumeLink(Request $request)
    {
        return Resume::get()->first();
    }

    // Experience Data
    public function experienceData(Request $request)
    {
        return Experience::get();
    }

    // Education Data
    public function educationData(Request $request)
    {
        return Education::get();
    }

    // Skills Data
    public function skillsData(Request $request)
    {
        return Skill::get();
    }

    // Language Data
    public function languageData(Request $request)
    {
        return Language::get();
    }
}
