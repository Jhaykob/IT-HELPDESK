<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobCard;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class JobCardController extends Controller
{
  // 1. List all Jobs
  public function index()
  {
    $jobs = JobCard::with(['technician', 'ticket'])->latest()->get();
    return view('admin.job-cards.index', compact('jobs'));
  }

  /**
   * Helper to fetch staff available to perform technical work
   */
  private function getAvailableTechnicians()
  {
    return User::whereIn('role', ['admin', 'agent'])
      ->where('is_active', true)
      ->get();
  }

  // 2. Form for STANDALONE Job (No Ticket)
  public function create()
  {
    $technicians = $this->getAvailableTechnicians();
    return view('admin.job-cards.create', compact('technicians'));
  }

  // 3. Form for LINKED Job (From Ticket) - FIXED SQL ERROR HERE
  public function createFromTicket(Ticket $ticket)
  {
    // Changed from 'is_admin' column to 'role' check to fix the 1054 error
    $technicians = $this->getAvailableTechnicians();

    return view('admin.job-cards.create', compact('technicians', 'ticket'));
  }

  // 4. Save the Job
  public function store(Request $request)
  {
    // These rules STOP the request if a field is empty or invalid
    $data = $request->validate([
      'title'         => 'required|string|max:255',
      'technician_id' => 'required|exists:users,id',
      'priority'      => 'required|in:low,medium,high,emergency',
      'scope_of_work' => 'required|string',
      'location'      => 'required|string',
      'device_name'   => 'nullable|string',
      'ticket_id'     => 'nullable|exists:tickets,id',
      'checklist'     => 'nullable|string',
    ]);

    // Convert the raw string from the input into a real array
    if ($request->filled('checklist')) {
      $data['checklist'] = array_map('trim', explode(',', $request->checklist));
    } else {
      $data['checklist'] = [];
    }

    JobCard::create($data);

    return redirect()->route('admin.job-cards.index')->with('status', 'Job Card Created!');
  }

  // 5. Show/Edit Job (For Technicians)
  public function show(JobCard $jobCard)
  {
    // Load relationships to show ticket details and technician info on the card
    $jobCard->load(['technician', 'ticket']);
    return view('admin.job-cards.show', compact('jobCard'));
  }

  // 6. Update the Job (Technician saving notes/status)
  public function update(Request $request, JobCard $jobCard)
  {
    $data = $request->validate([
      'status' => 'required|string|in:Pending,In Progress,Completed,On Hold',
      'technician_notes' => 'nullable|string',
      'materials_used' => 'nullable|string',
      'completed_tasks' => 'nullable|array', // Captured from the interactive checklist
    ]);

    // Logic for tracking time benchmarks
    if ($data['status'] === 'Completed' && !$jobCard->completed_at) {
      $data['completed_at'] = now();
    }

    if ($data['status'] === 'In Progress' && !$jobCard->started_at) {
      $data['started_at'] = now();
    }

    // INTERACTIVE WORKFLOW: Update the checklist based on checked items
    // If you want to persist which items were checked, we store them back in the checklist field
    if ($request->has('completed_tasks')) {
      $data['checklist'] = $request->completed_tasks;
    }

    $jobCard->update($data);

    return back()->with('status', 'Technical log and progress updated!');
  }

  // 7. Save the Signature (Customer Confirmation)
  public function saveSignature(Request $request, JobCard $jobCard)
  {
    $request->validate([
      'signature' => 'required', // Base64 image data from the JS signature pad
    ]);

    try {
      // 1. Process the base64 string
      $image_parts = explode(";base64,", $request->signature);
      $image_base64 = base64_decode($image_parts[1]);

      // 2. Generate a secure filename
      $fileName = 'sig_' . $jobCard->id . '_' . time() . '.png';
      $path = 'uploads/signatures/' . $fileName;

      // 3. Ensure directory exists
      if (!file_exists(public_path('uploads/signatures'))) {
        mkdir(public_path('uploads/signatures'), 0755, true);
      }

      // 4. Save file to public storage
      file_put_contents(public_path($path), $image_base64);

      // 5. Finalize the Job Card
      $jobCard->update([
        'signature_url' => $path,
        'signed_at' => now(),
        'status' => 'Completed'
      ]);

      return back()->with('status', 'Job Signed and Closed!');
    } catch (\Exception $e) {
      return back()->with('error', 'Signature failed to save: ' . $e->getMessage());
    }
  }
}
