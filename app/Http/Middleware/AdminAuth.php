<?php

namespace App\Http\Middleware;

use App\Models\Conversation;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $userId = $request->session()->get('admin_user_id');
        if (!$userId) {
            return redirect()->route('admin.login');
        }
        $user = User::where('id', $userId)->where('is_active', true)->first();
        if (!$user) {
            $request->session()->forget(['admin_user_id','admin_user_name','admin_user_email','admin_user_role']);
            return redirect()->route('admin.login');
        }
        // share user
        $request->attributes->set('adminUser', $user);
        view()->share('adminUser', $user);
        view()->share('waitingCount', Conversation::where('awaiting_agent', true)->where('status', 'open')->count());
        return $next($request);
    }
}
