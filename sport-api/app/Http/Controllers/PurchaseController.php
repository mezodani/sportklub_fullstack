<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Purchase;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            "member_id" => "required|exists:members,id",
            "pass_id" => "required|exists:passes,id",
            "purchase_date" => "required|date",
            "expiry_date" => "required|date|after:tomorrow"
        ]);
        $member = Member::find($request->member_id);
        if (!$member) {
            return response()->json(["success" => false, "message" => "No member found with ID: " . $request->member_id], 404);
        }
        $member->active = 1;
        $member->save();
        Purchase::create($validated);
        return response()->json(["success" => true, "message" => "Purchase went through successfully!"], 201);
    }

    public function index()
    {
        return response()->json(Purchase::with("pass", "member")->get(), 200);
    }

    public function update(Request $request, string $id)
    {
        $purchase = Purchase::find($id);
        if (!$purchase) {
            return response()->json(["success" => false, "message" => "No purchase found with ID: " . $id], 404);
        }
        $request->validate([
            "expiry_date" => "required|date|after:tomorrow"
        ]);
        $purchase->update([
            "expiry_date" => $request->expiry_date
        ]);
        return response()->json(["success" => true, "message" => "Purchase updated successfully, new expiry date: ".$request->expiry_date],200);
    }
    
    public function destroy(string $id) {
        $purchase = Purchase::find($id);
        if (!$purchase) {
            return response()->json(["success" => false, "message" => "No purchase found with ID: " . $id], 404);
        }
        $member = Member::find($purchase->member_id);
        $member->active = 0;
        $member->save();
        $purchase->delete();
        return response()->json(["success" => true, "message" => "Purchase deleted successfully and the member is no longer active."],200);
    }
}
