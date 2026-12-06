<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::visibleTo($request->user()->company_id)
            ->orderBy('name')
            ->paginate(9);

        return view('product.index', compact('products'));
    }

    public function create(): View
    {
        return view('product.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'redeem_points' => ['required', 'integer', 'min:1', 'max:1000000'],
            'price' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'quantity' => ['nullable', 'integer', 'min:0', 'max:1000'],
            // Raster images only (no SVG, which can carry scripts), max 2 MB.
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=100,min_height=100,max_width=4000,max_height=4000'],
        ]);

        $user = $request->user();
        // Random file name from the server, never the client-supplied name.
        $path = $request->file('image')->store('products', 'public');

        DB::transaction(function () use ($data, $user, $path) {
            $product = new Product([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'redeem_points' => $data['redeem_points'],
                'price' => $data['price'],
                'image' => $path,
            ]);
            $product->company_id = $user->company_id;
            $product->save();

            if (! empty($data['quantity'])) {
                $purchase = new Purchase;
                $purchase->product_id = $product->id;
                $purchase->user_id = $user->id;
                $purchase->company_id = $user->company_id;
                $purchase->quantity = $data['quantity'];
                $purchase->save();
            }
        });

        return redirect()->route('dashboard.product')->with('success', 'Reward created');
    }

    public function add(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'product_id' => [
                'required', 'integer',
                // Only the shared catalogue or this company's own products.
                Rule::exists('products', 'id')->where(fn ($q) => $q->whereNull('company_id')->orWhere('company_id', $user->company_id)),
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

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
