<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Show the guest book summary.
     */
    public function index(): View
    {
        return view('dashboard', [
            'todayGuests' => Guest::whereDate('check_in_at', today())->count(),
            'activeGuestsCount' => Guest::checkedIn()->count(),
            'totalVisits' => Guest::count(),
            'activeGuests' => Guest::checkedIn()
                ->latest('check_in_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
