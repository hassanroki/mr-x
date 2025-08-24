<?php
namespace App\Http\Controllers;

use App\Models\About;
use App\Models\HeroProperty;
use App\Models\Social;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Page
    public function page(Request $request)
    {
        return view("frontend.pages.home");
    }

    // Hero Data
    public function heroData(Request $request)
    {
        $hero = HeroProperty::get()->first();
        return response()->json($hero);
    }

    // About Data
    public function aboutData(Request $request)
    {
        return About::get()->first();
    }

    // Social Data
    public function socialData(Request $request)
    {
        return Social::get()->first();
    }
}
