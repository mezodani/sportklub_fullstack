<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:1|max:50',
            'email' => 'required|email',
            'birth_year' => 'required|integer|min:1950|max:2026',
            'city' => 'required|string',
            'active' => 'required|integer|max:1'
        ]);
        Member::create($validated);
        return response()->json(["success" => true, "message" => "Member added successfully!"],201);
    }

    public function index() {
        return response()->json(Member::all(),200);
    }
}
