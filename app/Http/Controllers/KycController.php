<?php

namespace App\Http\Controllers;

use App\Models\Kyc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KycController extends Controller
{
    public function create()
    {
        return view('kyc.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'aadhaar_number' => 'required',
            'pan_number' => 'required',
        ]);

        Kyc::updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'aadhaar_number' => $request->aadhaar_number,
                'pan_number' => $request->pan_number,
                'status' => 'pending',
            ]
        );

        return redirect()->back()->with('success', 'KYC Submitted Successfully');
    }
}

