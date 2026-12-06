<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::orderBy('name')->paginate(9);

        return view('product', compact('products'));
    }

    public function add(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $user = $request->user();

        try {
            DB::transaction(function () use ($data, $user) {
                $purchase = Purchase::where('product_id', $data['product_id'])
                    ->where('company_id', $user->company_id)
                    ->lockForUpdate()
                    ->first();

                if (! $purchase) {
                    $purchase = new Purchase;
                    $purchase->product_id = $data['product_id'];
                    $purchase->user_id = $user->id;
                    $purchase->company_id = $user->company_id;
                    $purchase->quantity = 0;
                }

                $purchase->quantity += $data['quantity'];
                $purchase->save();
            });
        } catch (\Throwable $th) {
            Log::error('Add product error: '.$th->getMessage());

            return back()->with('error', 'Something went wrong');
        }

        return redirect()->route('dashboard.product')->with('success', 'Product added successfully');
    }
}
