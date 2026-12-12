<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function count()
    {
        $waiting = Conversation::where('awaiting_agent', true)->where('status', 'open')->count();
        return response()->json(['waiting' => $waiting]);
    }
}
