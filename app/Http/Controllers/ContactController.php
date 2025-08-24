<?php
namespace App\Http\Controllers;

use App\Models\Contact;
use Exception;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Page
    public function page(Request $request)
    {
        return view("frontend.pages.contact");
    }

    public function contactRequest(Request $request)
    {

        $validated = $request->validate(
            [
                'fullName' => 'required|string|min:3|max:255',
                'email'    => 'required|email',
                'phone'    => 'required|string|max:20',
            ],
            [
                'fullName.required' => 'Please enter your full name.',
                'email.required'    => 'Please enter your email address.',
                'email.email'       => 'Please enter a valid email address.',
                'phone.required'    => 'Please enter your phone number.',
            ]
        );
        try {
            // এখানে আপনি ডাটাবেসে save করতে পারেন বা মেইল পাঠাতে পারেন
            Contact::create($validated);

            return response()->json([
                'success' => 1,
                'message' => 'Message sent successfully',
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => 0,
                'message' => 'Server error: ' . $e->getMessage(),
            ], 500);
        }
    }

}
