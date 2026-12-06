<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Redeem;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use RuntimeException;

class RedeemController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $redeems = Redeem::with('product')
            ->where('company_id', $user->company_id)
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $productPurchases = Purchase::with('product')
            ->where('company_id', $user->company_id)
            ->where('quantity', '>', 0)
            ->whereHas('product')
            ->get();

        return view('redeem', compact('productPurchases', 'redeems'));
    }

    public function redeem(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'purchase_id' => ['required', 'integer'],
        ]);

        $authUser = $request->user();

        try {
            DB::transaction(function () use ($data, $authUser) {
                $purchase = Purchase::with('product')
                    ->whereKey($data['purchase_id'])
                    ->where('company_id', $authUser->company_id)
                    ->lockForUpdate()
                    ->first();

                if (! $purchase || ! $purchase->product) {
                    throw new RuntimeException('Invalid purchase');
                }

                if ($purchase->quantity <= 0) {
                    throw new RuntimeException('Product is out of stock');
                }

                $user = User::whereKey($authUser->id)->lockForUpdate()->firstOrFail();
                $cost = $purchase->product->redeem_points;

                if ($user->points < $cost) {
                    throw new RuntimeException('Insufficient points');
                }

                $purchase->decrement('quantity');

                $user->points -= $cost;
                $user->save();

                $redeem = new Redeem;
                $redeem->product_id = $purchase->product_id;
                $redeem->user_id = $user->id;
                $redeem->company_id = $user->company_id;
                $redeem->points = $cost;
                $redeem->save();
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        } catch (\Throwable $th) {
            Log::error('Redeem error: '.$th->getMessage());

            return back()->with('error', 'Something went wrong');
        }

        return back()->with('success', 'Product redeemed');
    }
}
