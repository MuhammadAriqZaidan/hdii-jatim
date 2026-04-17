<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckMember
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Ensure user is a regular member (not guest, sponsor, or admin)
        // Regular members are those who are not guest/sponsor/admin and have paid
        if ($user->is_guest || $user->is_sponsor || $user->is_admin || !$user->is_paid) {
            
            // Redirect based on role if they are unauthorized for member area
            if ($user->is_guest) return redirect()->route('guest.dashboard');
            if ($user->is_sponsor) return redirect()->route('sponsor.dashboard');
            if ($user->is_admin) return redirect()->route('admin.dashboard');
            
            if (!$user->is_paid) return redirect()->route('payment');
            
            return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman Member.');
        }

        return $next($request);
    }
}
