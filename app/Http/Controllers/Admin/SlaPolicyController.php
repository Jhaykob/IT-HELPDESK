<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SlaPolicy;
use Illuminate\Http\Request;

class SlaPolicyController extends Controller
{
    public function index()
    {
        // Get all policies (High, Medium, Low)
        $policies = SlaPolicy::all();
        return view('admin.sla.index', compact('policies'));
    }

    public function update(Request $request, SlaPolicy $sla_policy)
    {
        $request->validate([
            'response_time_in_hours' => 'required|integer|min:1',
        ]);

        $sla_policy->update([
            'response_time_in_hours' => $request->response_time_in_hours
        ]);

        return back()->with('status', ucfirst($sla_policy->priority) . ' Priority SLA updated!');
    }
}
