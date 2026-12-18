<div class="page-heading">
    <div>
        @isset($eyebrow)<div class="eyebrow">{{ $eyebrow }}</div>@endisset
        <h1>@yield('page-title')</h1>
        @hasSection('page-description')
            <p>@yield('page-description')</p>
        @endif
    </div>
    <div class="page-heading-actions">@yield('page-actions')</div>
</div>
