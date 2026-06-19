<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogisticsController extends Controller
{
    public function about()
    {
        return view('about');
    }

    public function services()
    {
        return view('services');
    }

    public function safety()
    {
        return view('safety');
    }

    public function partners()
    {
        return view('partners');
    }

    public function contact()
    {
        return view('contact');
    }

    public function submitInquiry(Request $request)
    {
        $validated = $request->validate([
            'inquiry_type' => 'required|in:fleet_quote,customs_consultation',
            'client_name' => 'required|string|max:255',
            'contact_node' => 'required|string',
            'message_copy' => 'required|string',
        ]);

        // Form processing logic...
        return back()->with('status', 'Inquiry processed successfully!');
    }
}