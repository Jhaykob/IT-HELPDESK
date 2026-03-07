<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. ADMIN CHECK
        if ($user->isAdmin()) {
            $totalTickets = Ticket::count();
            $openTickets = Ticket::where('status', 'open')->count();
            $resolvedTickets = Ticket::where('status', 'resolved')->count();
            $closedTickets = Ticket::where('status', 'closed')->count();
            $urgentTickets = Ticket::where('status', 'open')->where('priority', 'high')->count();
            $ticketsByCategory = \App\Models\Category::withCount('tickets')->pluck('tickets_count', 'name');
            $latestTickets = Ticket::with('user', 'category')->latest()->take(5)->get();

            return view('dashboard-admin', compact(
                'totalTickets',
                'openTickets',
                'resolvedTickets',
                'closedTickets',
                'urgentTickets',
                'ticketsByCategory',
                'latestTickets'
            ));
        }

        // 2. SUPPORT AGENT CHECK
        if ($user->isAgent()) {
            // Agents need the full set of data to satisfy the dashboard-admin view
            $totalTickets = Ticket::count();
            $openTickets = Ticket::where('status', 'open')->count();
            $resolvedTickets = Ticket::where('status', 'resolved')->count();
            $closedTickets = Ticket::where('status', 'closed')->count();

            // Fix the specific error by defining $urgentTickets
            $urgentTickets = Ticket::where('status', 'open')
                ->where('priority', 'high')
                ->count();

            $ticketsByCategory = \App\Models\Category::withCount('tickets')
                ->pluck('tickets_count', 'name');

            $latestTickets = Ticket::with('user', 'category')->latest()->take(10)->get();

            return view('dashboard-admin', compact(
                'totalTickets',
                'openTickets',
                'resolvedTickets',
                'closedTickets',
                'urgentTickets',
                'ticketsByCategory',
                'latestTickets'
            ));
        }

        // 3. REGULAR USER
        $totalTickets = Ticket::where('user_id', $user->id)->count();
        $openTickets = Ticket::where('user_id', $user->id)->where('status', 'open')->count();
        $resolvedTickets = Ticket::where('user_id', $user->id)->where('status', 'resolved')->count();

        return view('dashboard', compact('totalTickets', 'openTickets', 'resolvedTickets'));
    }
}
