<nav class="site-nav">
    <div class="container">
        <a href="{{ route('home') }}"    class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('about') }}"   class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a>
        <a href="{{ route('catalog') }}" class="{{ request()->routeIs('catalog') ? 'active' : '' }}">Catalog</a>
        <a href="{{ route('borrow.create') }}" class="{{ request()->routeIs('borrow.create', 'borrow.store') ? 'active' : '' }}">Borrow</a>
        <a href="{{ route('borrow.status') }}" class="{{ request()->routeIs('borrow.status') ? 'active' : '' }}">Track Request</a>
        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact*') ? 'active' : '' }}">Contact Us</a>
        <a href="{{ route('admin.equipment.index') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Admin</a>
    </div>
</nav>
