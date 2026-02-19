<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContestWebController extends Controller
{
    public function index()
    {
        $contests = Contest::orderByDesc('created_at')->paginate(10);
        return view('contests.index', compact('contests'));
    }

    public function show(Contest $contest)
    {
        $user  = Auth::user();
        $query = $contest->submissions()->with(['user', 'attachments']);

        if ($user->isParticipant()) {
            $query->where('user_id', $user->id);
        }

        $submissions = $query->latest()->paginate(20);

        return view('contests.show', compact('contest', 'submissions', 'user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
            'deadline_at' => 'nullable|date',
        ]);

        Contest::create($request->only('title', 'description', 'is_active', 'deadline_at'));

        return redirect()->route('contests.index')->with('success', 'Конкурс создан.');
    }

    public function update(Request $request, Contest $contest)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
            'deadline_at' => 'nullable|date',
        ]);

        $contest->update($request->only('title', 'description', 'deadline_at') + [
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('contests.show', $contest)->with('success', 'Конкурс обновлён.');
    }

    public function destroy(Contest $contest)
    {
        $contest->delete();
        return redirect()->route('contests.index')->with('success', 'Конкурс удалён.');
    }
}
