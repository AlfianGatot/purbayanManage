<div class="navbar">
    <div class="navbar-brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo Purbayan" class="logo-img">
    </div>
    <div class="navbar-title">Kampung Wisata Purbayan</div>
    <div class="navbar-actions">
        <a href="#" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
           class="btn-logout"
        >
            Keluar 
            <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                <path d="M10.09 15.59L11.5 17l5-5-5-5-1.41 1.41L12.67 11H3v2h9.67l-2.58 2.59zM19 3H5c-1.11 0-2 .9-2 2v4h2V5h14v14H5v-4H3v4c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/>
            </svg>
        </a>
    </div>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>

