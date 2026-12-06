@extends('layouts.app')
@section('title', 'Reward & Redeem')
@section('actions')
    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#redeemModal"><i data-feather="clock"></i> Redeem history</button>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'Reward & redeem', 'subtitle' => 'You have '.number_format(auth()->user()->points).' points to spend'])

@php $myPoints = auth()->user()->points; @endphp
<div class="row g-4">
    @forelse ($productPurchases as $purchase)
        @php
            $cost = max(1, $purchase->product->redeem_points);
            $progress = min(100, round($myPoints / $cost * 100));
            $canRedeem = $myPoints >= $purchase->product->redeem_points;
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card h-100 mb-0 product-card">
                <img src="{{ asset(ltrim($purchase->product->image, '/')) }}" class="card-img-top" alt="{{ $purchase->product->name }}">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $purchase->product->name }}</h5>
                    <p class="small text-muted mb-2">{{ $purchase->quantity }} left in stock</p>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">{{ $canRedeem ? 'Ready to redeem!' : number_format($purchase->product->redeem_points - $myPoints).' pts to go' }}</span>
                        <span>{{ $progress }}%</span>
                    </div>
                    <div class="progress mb-3" style="height: 8px" role="progressbar" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progress towards {{ $purchase->product->name }}">
                        <div class="progress-bar {{ $canRedeem ? 'bg-success' : '' }}" style="width: {{ $progress }}%"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-auto">
                        <span class="fs-5 fw-semibold text-primary">{{ number_format($purchase->product->redeem_points) }} pts</span>
                        <form action="{{ route('dashboard.redeem.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                            @if ($canRedeem)
                                <button class="btn btn-primary" type="submit" data-confirm="Redeem {{ $purchase->product->name }} for {{ number_format($purchase->product->redeem_points) }} points?">Redeem now</button>
                            @else
                                <button class="btn btn-light" type="button" disabled>Not enough points</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="card"><div class="card-body">@include('layouts.empty', ['icon' => 'gift', 'message' => 'No rewards in stock yet. Ask your admin to add some!'])</div></div></div>
    @endforelse
</div>

<div class="modal fade" id="redeemModal" tabindex="-1" aria-labelledby="redeemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="redeemModalLabel">Redeem history</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @forelse ($redeems as $redeem)
                    <div class="d-flex align-items-center gap-3 py-2 {{ $loop->last ? '' : 'border-bottom' }}">
                        @if ($redeem->product)
                            <img src="{{ asset(ltrim($redeem->product->image, '/')) }}" alt="" class="rounded-circle object-fit-cover" width="36" height="36">
                        @endif
                        <div class="flex-grow-1">
                            <div>{{ $redeem->product?->name ?? 'Removed product' }}</div>
                            <small class="text-muted">{{ $redeem->created_at->format('d M Y, h:i A') }}</small>
                        </div>
                        <span class="text-nowrap">-{{ number_format($redeem->points) }} pts</span>
                    </div>
                @empty
                    @include('layouts.empty', ['icon' => 'clock', 'message' => 'No redemptions yet'])
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
