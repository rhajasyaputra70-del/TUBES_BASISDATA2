<div class="admin-sidebar">
    <div>
        <div class="brand">ConnectVerse</div>
        <div class="menu">
            <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard*') ? 'active' : '' }}">Beranda</a>
            <a href="/admin/communities" class="{{ request()->is('admin/communities*') ? 'active' : '' }}">Komunitas</a>
            <a href="/admin/requirements" class="{{ request()->is('admin/requirements*') ? 'active' : '' }}">Persyaratan</a>
            <a href="/admin/requests" class="{{ request()->is('admin/requests*') ? 'active' : '' }}">Permohonan Bergabung</a>
            <a href="/admin/feedbacks" class="{{ request()->is('admin/feedbacks*') ? 'active' : '' }}">Ulasan</a>
        </div>
    </div>
    <div class="menu">
        <a href="#" onclick="openLogoutModal(event)" style="margin-bottom: 0;">Keluar</a>
    </div>
</div>

@include('partials.logout-modal')