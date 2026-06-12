<style>
    .logout-modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(2, 6, 23, 0.7);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }
    
    .logout-modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }
    
    .logout-modal-card {
        width: 100%;
        max-width: 360px;
        background: rgba(15, 23, 42, 0.85);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 24px 50px rgba(0, 0, 0, 0.5);
        transform: scale(0.95) translateY(10px);
        transition: all 0.3s ease;
        text-align: center;
    }
    
    .logout-modal-overlay.active .logout-modal-card {
        transform: scale(1) translateY(0);
    }
    
    .logout-modal-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
    }
    
    .logout-modal-title {
        font-size: 18px;
        font-weight: 800;
        color: #f8fafc;
        margin-bottom: 8px;
    }
    
    .logout-modal-text {
        font-size: 13px;
        color: #cbd5e1;
        margin-bottom: 24px;
        line-height: 1.5;
    }
    
    .logout-modal-actions {
        display: flex;
        gap: 12px;
    }
</style>

<div class="logout-modal-overlay" id="logoutModalOverlay">
    <div class="logout-modal-card">
        <div class="logout-modal-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
        </div>
        <div class="logout-modal-title">Konfirmasi Keluar</div>
        <div class="logout-modal-text">Apakah Anda yakin ingin keluar dari sesi ini? Anda harus login kembali untuk masuk.</div>
        <div class="logout-modal-actions">
            <button class="btn-secondary" style="flex: 1; padding: 10px;" onclick="closeLogoutModal()">Batal</button>
            <a href="/logout" class="btn-danger" style="flex: 1; padding: 10px; text-decoration: none; display: flex; align-items: center; justify-content: center;">Ya, Keluar</a>
        </div>
    </div>
</div>

<script>
    function openLogoutModal(e) {
        if (e) e.preventDefault();
        document.getElementById('logoutModalOverlay').classList.add('active');
    }
    
    function closeLogoutModal() {
        document.getElementById('logoutModalOverlay').classList.remove('active');
    }
    
    // Close when clicking outside the modal card
    document.getElementById('logoutModalOverlay').addEventListener('click', function(e) {
        if (e.target === this) {
            closeLogoutModal();
        }
    });
</script>
