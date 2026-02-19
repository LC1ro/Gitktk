<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\Submission;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $data = [
                'contests_count'    => Contest::count(),
                'submissions_count' => Submission::count(),
                'pending_count'     => Submission::where('status', 'submitted')->count(),
            ];
        } elseif ($user->isJury()) {
            $data = [
                'submissions_count' => Submission::count(),
                'pending_count'     => Submission::where('status', 'submitted')->count(),
                'accepted_count'    => Submission::where('status', 'accepted')->count(),
                'rejected_count'    => Submission::where('status', 'rejected')->count(),
            ];
        } else {
            $data = [
                'my_submissions' => Submission::where('user_id', $user->id)
                    ->with('contest')
                    ->latest()
                    ->get(),
            ];
        }

        return view('dashboard', compact('user', 'data'));
    }
}
