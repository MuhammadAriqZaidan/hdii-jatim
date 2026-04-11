<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PaymentController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || $user->is_default_password) {
            return redirect('/');
        }
        if ($user->is_paid) {
            return redirect('/dashboard');
        }

        return Inertia::render('Payment/Index');
    }

    public function verify(Request $request)
    {
        $user = Auth::user();
        if (!$user || $user->is_default_password) {
            return redirect('/');
        }

        if (!$user->is_paid) {
            $user->forceFill([
                'is_paid' => true,
                'registration_step' => 'paid',
            ])->save();
        }

        return redirect('/payment/verified');
    }

    public function verified()
    {
        $user = Auth::user();
        if (!$user || !$user->is_paid) {
            return redirect('/');
        }
        
        return Inertia::render('Payment/Verified');
    }
}
