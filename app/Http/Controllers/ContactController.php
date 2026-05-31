<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Display contact page.
     */
    public function index()
    {
        return view('contact');
    }

    /**
     * Store lead from contact forms.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'email' => 'nullable|email|max:255',
            'message' => 'required|string|max:5000',
            'source' => 'nullable|string|max:255',
            'page_url' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please correct the errors in the form.');
        }

        // Save inquiry as a new Lead
        Lead::create([
            'name' => $request->input('name'),
            'phone' => $request->input('phone'),
            'email' => $request->input('email'),
            'message' => $request->input('message'),
            'source' => $request->input('source', 'Contact Form'),
            'page_url' => $request->input('page_url', url()->previous()),
            'status' => Lead::STATUS_NEW,
        ]);

        return redirect()->back()->with('success', 'Thank you! Your inquiry has been received. We will contact you shortly.');
    }
}
