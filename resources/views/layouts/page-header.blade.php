{{-- Usage: @include('layouts.page-header', ['title' => '...', 'subtitle' => '...']) with optional @slot-like $actions html via section 'actions' --}}
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
        <h3 class="mb-1">{{ $title }}</h3>
        @isset($subtitle)
            <p class="text-muted mb-0">{{ $subtitle }}</p>
        @endisset
    </div>
    @hasSection('actions')
        <div class="d-flex gap-2">@yield('actions')</div>
    @endif
</div>
@include('layouts.message')
