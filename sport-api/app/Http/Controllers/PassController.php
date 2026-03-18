<?php

namespace App\Http\Controllers;

use App\Models\Pass;
use Illuminate\Http\Request;

class PassController extends Controller
{
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|min:1|max:50',
            'duration_days' => 'required|integer|min:1|max:365',
            'price' => 'required|integer',
            'entries' => 'required|integer'
        ]);
        Pass::create($validated);
        return response()->json(["success"=>true, "message"=>"Pass created successfully"],201);
    }

    public function index() {
        return response()->json(Pass::all(),200);
    }
}
