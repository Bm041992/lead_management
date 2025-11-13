<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Resources\LeadResource;
use App\Models\Lead;
use Illuminate\Support\Facades\Auth;
class LeadApiController extends Controller
{
    //
    public function index(Request $request)
    {
        // Admin can see all leads; agents can see only their assigned leads
        if (Auth::user()->role != 1) {
            $leads = Lead::where('assigned_to', Auth::id())->get();
        } else {
            $leads = Lead::all(); // Admin can see all leads
        }

        // Return leads as a resource collection
        return LeadResource::collection($leads);
    }

    public function update(Request $request, Lead $lead)
    {
        if (!$lead) {
            return response()->json(['message' => 'Lead not found.'], 404);
        }
        
        $this->authorize('update', $lead);
        // Validate input data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'status' => 'required',
        ]);

        // Update the lead with the validated data
        $lead->update($validated);

        return response()->json([
            'message' => 'Lead updated successfully.',
            'lead' => $lead
        ], 200);
    }
    public function register(Request $request){
        echo "<pre>";
        print_r($_FILES);
        echo "</pre>";
        return response()->json([
            'message' => 'Lead added successfully.',
            'lead' => ''
        ], 200);
    }
}
