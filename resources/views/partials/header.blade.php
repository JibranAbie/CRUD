<header class="topbar">
    <button type="button" class="icon-btn only-mobile" data-sidebar-toggle aria-label="Buka menu"><x-icon name="menu" /></button>
    <nav class="breadcrumb" aria-label="Breadcrumb">@yield('breadcrumb')</nav>
    <div class="topbar-user">
        <div class="who"><strong>{{ auth()->user()->name }}</strong><span>{{ ucfirst(auth()->user()->role ?? 'admin') }}</span></div>
        <span class="avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}</span>
    </div>
</header>
