<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Support\Gamification;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MentorController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $mentors = User::with('department')
            ->where('level', User::LEVEL_EMPLOYEE)
            ->where('company_id', $user->company_id)
            ->whereKeyNot($user->id)
            ->orderBy('points', 'desc')
            ->limit(8)
            ->get();

        $tiers = Gamification::tiersFor($mentors);

        return view('mentor', compact('mentors', 'tiers'));
    }

    public function book(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'mentor_id' => [
                'required', 'integer',
                Rule::exists('users', 'id')->where('company_id', $user->company_id),
                Rule::notIn([$user->id]),
            ],
            'start_date' => ['required', 'date', 'after:now'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'points' => ['required', 'integer', 'min:1', 'max:100000'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ], [
            'mentor_id.exists' => 'You can\'t book a mentor from another company',
            'mentor_id.not_in' => 'You can\'t book yourself as a mentor',
        ]);

        if ($user->points < $data['points']) {
            return back()->withInput()->with('error', 'You do not have enough points');
        }

        $start = Carbon::parse($data['start_date']);
        $end = Carbon::parse($data['end_date']);

        // Two ranges overlap when each one starts before the other ends.
        $clash = Booking::where('mentor_id', $data['mentor_id'])
            ->where('company_id', $user->company_id)
            ->where('status', '!=', 'cancelled')
            ->where('start_date', '<', $end)
            ->where('end_date', '>', $start)
            ->exists();

        if ($clash) {
            return back()->withInput()->with('error', 'Mentor is not available for the selected date');
        }

        try {
            $book = new Booking;
            $book->company_id = $user->company_id;
            $book->mentor_id = $data['mentor_id'];
            $book->user_id = $user->id;
            $book->start_date = $start;
            $book->end_date = $end;
            $book->points = $data['points'];
            $book->remarks = $data['remarks'] ?? null;
            $book->save();
        } catch (\Throwable $th) {
            Log::error('Booking error: '.$th->getMessage());

            return back()->with('error', 'Something went wrong');
        }

        return back()->with('success', 'Booking successful');
    }

    public function list(Request $request): View
    {
        $bookings = Booking::with('mentor')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('booking', compact('bookings'));
    }
}
