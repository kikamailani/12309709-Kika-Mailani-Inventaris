<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Lending;
use App\Models\LendingDetail;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];

        if (Auth::user()->role == 'staff') {

            $lendings = [];
            $returned = [];
            $pending = [];

            foreach (range(1, 6) as $month) {

                $lendings[] = Lending::whereYear('created_at', date('Y'))
                    ->whereMonth('created_at', $month)
                    ->count();

                $returned[] = LendingDetail::whereYear('returned_at', date('Y'))
                    ->whereMonth('returned_at', $month)
                    ->whereNotNull('returned_at')
                    ->count();

                $pending[] = Lending::whereYear('created_at', date('Y'))
                    ->whereMonth('created_at', $month)
                    ->where('status', 'pending')
                    ->count();
            }

            return view('dashboard.staff', compact('months', 'lendings', 'returned', 'pending'));
        }

        $items = [];
        $lendings = [];
        $categories = Category::count();

        foreach (range(1, 6) as $month) {

            $items[] = Item::whereYear('created_at', date('Y'))
                ->whereMonth('created_at', $month)
                ->count();

            $lendings[] = Lending::whereYear('created_at', date('Y'))
                ->whereMonth('created_at', $month)
                ->count();
        }

        return view('dashboard', compact('months', 'items', 'lendings', 'categories'));
    }
}
