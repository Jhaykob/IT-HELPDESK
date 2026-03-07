<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\User;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
  public function index(Request $request)
  {
    // 1. FILTER INPUTS & DEFAULTS
    $startDate = $request->filled('start_date')
      ? Carbon::parse($request->start_date)->startOfDay()
      : Carbon::now()->subDays(30)->startOfDay();

    $endDate = $request->filled('end_date')
      ? Carbon::parse($request->end_date)->endOfDay()
      : Carbon::now()->endOfDay();

    $agentId = $request->get('agent_id');
    $categoryId = $request->get('category_id');

    // 2. FETCH BASE DATA (Dynamically Filtered)
    $query = Ticket::query()
      ->where(function ($q) use ($startDate, $endDate) {
        $q->whereBetween('created_at', [$startDate, $endDate])
          ->orWhereBetween('resolved_at', [$startDate, $endDate])
          ->orWhereBetween('updated_at', [$startDate, $endDate]);
      });

    // Apply Optional Filters
    if ($agentId) {
      $query->where('assigned_to', $agentId);
    }
    if ($categoryId) {
      $query->where('category_id', $categoryId);
    }

    $ticketsInPeriod = $query->get();

    // 3. EFFICIENCY METRICS (Vitals)
    $resolvedData = $ticketsInPeriod->filter(function ($ticket) use ($startDate, $endDate) {
      $date = $ticket->resolved_at ?? $ticket->updated_at;
      return in_array($ticket->status, ['resolved', 'closed'])
        && $date >= $startDate
        && $date <= $endDate;
    });

    $mttr = $resolvedData->avg(function ($ticket) {
      $end = $ticket->resolved_at ?? $ticket->updated_at;
      return $ticket->created_at->diffInHours($end);
    }) ?? 0;

    $fcrCount = $resolvedData->where('reopen_count', 0)->count();
    $totalResolved = $resolvedData->count();
    $fcrRate = $totalResolved > 0 ? round(($fcrCount / $totalResolved) * 100, 1) : 0;

    $breachCount = $resolvedData->filter(function ($ticket) {
      $end = $ticket->resolved_at ?? $ticket->updated_at;
      return $ticket->sla_due_at && $end > $ticket->sla_due_at;
    })->count();
    $breachRate = $totalResolved > 0 ? round(($breachCount / $totalResolved) * 100, 1) : 0;

    $avgCsat = $ticketsInPeriod->whereNotNull('csat_rating')->avg('csat_rating') ?? 0;

    // 4. CHART DATA (Volume Trends)
    $trendData = $ticketsInPeriod->where('created_at', '>=', $startDate)
      ->where('created_at', '<=', $endDate)
      ->groupBy(function ($date) {
        return $date->created_at->format('Y-m-d');
      })
      ->map->count()
      ->sortKeys();

    $chartLabels = $trendData->keys()->map(fn($d) => Carbon::parse($d)->format('M d'));
    $chartValues = $trendData->values();

    // 5. OPERATIONAL INSIGHTS (Busiest Hour)
    $hourCounts = $ticketsInPeriod->where('created_at', '>=', $startDate)
      ->where('created_at', '<=', $endDate)
      ->groupBy(function ($ticket) {
        return $ticket->created_at->format('H');
      });

    $busyHour = $hourCounts->isNotEmpty()
      ? $hourCounts->sortByDesc(fn($grp) => $grp->count())->keys()->first()
      : null;

    // 6. AGENT LEADERBOARD (Respects filters)
    $agentsQuery = User::whereIn('role', ['agent', 'admin']);
    if ($agentId) {
      $agentsQuery->where('id', $agentId); // If filtered, just show that agent
    }

    $agents = $agentsQuery->withCount(['assignedTickets as resolved_count' => function ($q) use ($startDate, $endDate, $categoryId) {
      $q->whereIn('status', ['resolved', 'closed'])
        ->where(function ($sq) use ($startDate, $endDate) {
          $sq->whereBetween('resolved_at', [$startDate, $endDate])
            ->orWhereBetween('updated_at', [$startDate, $endDate]);
        });
      if ($categoryId) {
        $q->where('category_id', $categoryId);
      }
    }])
      ->get()
      ->sortByDesc('resolved_count')
      ->take(5);

    // 7. RECENT FEEDBACK LOG
    $recentFeedback = $ticketsInPeriod->whereNotNull('csat_rating')
      ->sortByDesc('csat_submitted_at')
      ->take(10);

    // Fetch Dropdown Data for the Form
    $allAgents = User::whereIn('role', ['agent', 'admin'])->get();
    $allCategories = Category::all();

    return view('admin.reports.index', compact(
      'mttr',
      'fcrRate',
      'breachRate',
      'avgCsat',
      'chartLabels',
      'chartValues',
      'agents',
      'busyHour',
      'recentFeedback',
      'startDate',
      'endDate',
      'agentId',
      'categoryId',
      'allAgents',
      'allCategories',
      'totalResolved'
    ));
  }
}
