<div class="user-sidebar">
    <div>
        <div class="brand">ConnectVerse</div>
        <div class="menu">
            <a href="/user/dashboard" class="{{ request()->is('user/dashboard') ? 'active' : '' }}">Beranda</a>
            <a href="/user/communities" class="{{ request()->is('user/communities*') || request()->is('user/join*') ? 'active' : '' }}">Eksplorasi</a>
            <a href="/user/my-requests" class="{{ request()->is('user/my-requests*') || request()->is('user/leave*') ? 'active' : '' }}">Pendaftaran Saya</a>
            <a href="/user/history" class="{{ request()->is('user/history*') ? 'active' : '' }}">Riwayat</a>
        </div>
    </div>
    <div class="menu">
        <a href="#" onclick="openLogoutModal(event)">Keluar</a>
    </div>
</div>

@include('partials.logout-modal')
