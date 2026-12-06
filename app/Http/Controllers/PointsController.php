<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PointsController extends Controller
{
    public function send(Request $request): RedirectResponse
    {
        $sender = $request->user();

        $data = $request->validate([
            'points' => ['required', 'integer', 'min:1', 'max:100000'],
            'employee_id' => [
                'required',
                'integer',
                // The receiver must be a colleague in the same company, and not yourself.
                Rule::exists('users', 'id')->where('company_id', $sender->company_id),
                Rule::notIn([$sender->id]),
            ],
            'remarks' => ['nullable', 'string', 'max:150'],
        ], [
            'employee_id.exists' => 'Please select a valid colleague.',
            'employee_id.not_in' => 'You cannot send points to yourself.',
        ]);

        try {
            $sent = DB::transaction(function () use ($sender, $data) {
                // Lock both rows so concurrent requests cannot overspend the wallet.
                $user = User::whereKey($sender->id)->lockForUpdate()->firstOrFail();
                $employee = User::whereKey($data['employee_id'])
                    ->where('company_id', $user->company_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($user->wallet_points < $data['points']) {
                    return false;
                }

                $user->wallet_points -= $data['points'];
                $user->save();

                $employee->points += $data['points'];
                $employee->save();

                $transaction = new Transaction;
                $transaction->points = $data['points'];
                $transaction->sender_id = $user->id;
                $transaction->receiver_id = $employee->id;
                $transaction->remarks = $data['remarks'] ?? null;
                $transaction->company_id = $user->company_id;
                $transaction->save();

                return true;
            });
        } catch (\Throwable $th) {
            Log::error('Send points error: '.$th->getMessage());

            return back()->with('error', 'Something went wrong');
        }

        if (! $sent) {
            return back()->with('error', 'You do not have enough wallet points.');
        }

        return back()->with('success', 'Points sent successfully');
    }
}
