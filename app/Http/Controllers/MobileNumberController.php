<?php

namespace App\Http\Controllers;

use App\Models\MobileNumber;
use Illuminate\Http\Request;

class MobileNumberController extends Controller
{
    public function index()
    {
        $numbers = MobileNumber::latest()->get();
        return view('mobile.index', compact('numbers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'nullable|string|max:100',
            'mobile_number' => 'required|string|min:7|max:20|regex:/^[+0-9\s\-\(\)]+$/',
        ], [
            'mobile_number.required' => 'Please enter a mobile number.',
            'mobile_number.regex'    => 'Please enter a valid mobile number.',
            'mobile_number.min'      => 'Mobile number is too short.',
            'mobile_number.max'      => 'Mobile number is too long.',
        ]);

        MobileNumber::create([
            'name'          => $request->name,
            'mobile_number' => $request->mobile_number,
        ]);

        return redirect()->route('mobile.index')->with('success', 'Mobile number submitted successfully!');
    }

    public function destroy(MobileNumber $mobileNumber)
    {
        $mobileNumber->delete();
        return redirect()->route('mobile.index')->with('success', 'Entry deleted.');
    }
}
