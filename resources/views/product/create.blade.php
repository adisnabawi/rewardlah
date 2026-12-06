@extends('layouts.app')
@section('title', 'New Reward')
@section('actions')
    <a href="{{ route('dashboard.product') }}" class="btn btn-light"><i data-feather="arrow-left"></i> Back</a>
@endsection
@section('content')
@include('layouts.page-header', ['title' => 'New reward', 'subtitle' => 'Add a reward that only your company can see and redeem'])
<div class="card">
    <div class="card-body">
        <form action="{{ route('dashboard.product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" maxlength="255" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description <span class="text-muted small">(optional)</span></label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" maxlength="1000">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="redeem_points" class="form-label">Points to redeem</label>
                            <div class="input-group has-validation">
                                <input type="number" name="redeem_points" id="redeem_points" class="form-control @error('redeem_points') is-invalid @enderror" value="{{ old('redeem_points') }}" min="1" max="1000000" step="1" required>
                                <span class="input-group-text">pts</span>
                                @error('redeem_points')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="price" class="form-label">Price</label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">RM</span>
                                <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" min="0" max="1000000" step="0.01" required>
                                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="quantity" class="form-label">Initial stock</label>
                            <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 0) }}" min="0" max="1000" step="1">
                            @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/png,image/jpeg,image/webp" required data-image-input>
                        <div class="form-text">JPG, PNG or WebP, at least 100×100, up to 2 MB.</div>
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Create reward</button>
                </div>
                <div class="col-lg-5">
                    <div class="form-label">Preview</div>
                    <div class="border rounded-3 bg-light d-flex align-items-center justify-content-center overflow-hidden" style="aspect-ratio: 4 / 3;">
                        <img src="" alt="" class="w-100 h-100 object-fit-cover d-none" data-image-preview>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
