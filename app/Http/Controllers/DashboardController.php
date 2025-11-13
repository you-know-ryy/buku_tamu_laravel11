<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Carbon\Carbon;



class DashboardController extends Controller
{

public function index()
{

    $reservations = Reservation::all();
    $waiting = Reservation::where('status', 'menunggu')->count();
    $approved = Reservation::where('status', 'disetujui')
        ->whereDate('created_at', Carbon::today())->count();
    $visiting= Reservation::where('status', 'berkunjung')->count();
    $rejected = Reservation::where('status', 'ditolak')->count();

    return view('admin.dashboard', compact(
        'waiting',
        'approved',
        'visiting',
        'rejected',
        'reservations'
    ));
}


}