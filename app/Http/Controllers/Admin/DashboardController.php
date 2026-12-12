<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Workspace;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $days = collect(range(6,0))->map(fn($i)=>Carbon::today()->subDays($i));
        $labels = $days->map(fn($d)=>$d->format('d/m'))->values();
        $convSeries = $days->map(fn($d)=>Conversation::whereDate('created_at',$d)->count())->values();
        $msgSeries = $days->map(fn($d)=>Message::whereDate('created_at',$d)->count())->values();

        return view('admin.dashboard', [
            'workspaces' => Workspace::count(),
            'conversations' => Conversation::count(),
            'messages' => Message::count(),
            'openConversations' => Conversation::where('status', 'open')->count(),
            'waiting' => Conversation::where('awaiting_agent', true)->where('status','open')->count(),
            'recent' => Conversation::with('workspace')->latest('last_message_at')->limit(8)->get(),
            'chartLabels' => $labels,
            'chartConversations' => $convSeries,
            'chartMessages' => $msgSeries,
        ]);
    }
}
