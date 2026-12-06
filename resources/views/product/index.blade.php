@extends('layouts.app')
@section('title', 'Reward Store')
@section('actions')
    <a href="{{ route('dashboard.product.create') }}" class="btn btn-primary"><i data-feather="plus"></i> New reward</a>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'Reward store', 'subtitle' => 'Stock rewards your employees can redeem with their points'])

<div class="row g-4">
    @forelse ($products as $product)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 mb-0 product-card">
                <img src="{{ $product->imageUrl() }}" class="card-img-top" alt="{{ $product->name }}">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <h5 class="card-title mb-0">
                            {{ $product->name }}
                            @if ($product->company_id)<span class="badge bg-success-subtle text-success align-middle fw-normal ms-1">Custom</span>@endif
                        </h5>
                        <span class="badge bg-primary-subtle text-primary text-nowrap">{{ number_format($product->redeem_points) }} pts</span>
                    </div>
                    <p class="card-text text-muted small">{{ Str::limit($product->description, 90) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span class="fs-5 fw-semibold">RM {{ number_format($product->price, 2) }}</span>
                        <form action="{{ route('dashboard.product.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn btn-primary" type="submit"><i data-feather="plus"></i> Add to stock</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="card-body">@include('layouts.empty', ['icon' => 'shopping-cart', 'message' => 'No products available'])</div></div></div>
    @endforelse
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
