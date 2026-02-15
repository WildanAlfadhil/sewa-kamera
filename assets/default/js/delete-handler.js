/**
 * Delete Handler - Menangani delete via AJAX dengan toast notification
 * Gunakan class 'delete-btn' pada tombol delete dengan data-url="path/to/delete.php?id=X"
 */

function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
        <div style="display:flex;align-items:center;gap:12px;">
            <i class="fa ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    // Trigger animation
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Auto remove setelah 3 detik
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Toast styles + Modal styles
const style = document.createElement('style');
style.innerHTML = `
    .toast {
        position: fixed;
        bottom: -100px;
        right: 20px;
        background: #10b981;
        color: white;
        padding: 16px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    
    .toast.show {
        bottom: 20px;
    }
    
    .toast-error {
        background: #ef4444;
    }
    
    .toast-warning {
        background: #f59e0b;
    }
    
    .toast-info {
        background: #3b82f6;
    }
    
    /* Confirm Modal */
    .confirm-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 10000;
        align-items: center;
        justify-content: center;
    }
    
    .confirm-modal.show {
        display: flex;
    }
    
    .confirm-modal-content {
        background: white;
        border-radius: 12px;
        padding: 28px;
        max-width: 400px;
        box-shadow: 0 20px 25px rgba(0,0,0,0.15);
        text-align: center;
    }
    
    .confirm-modal-icon {
        font-size: 48px;
        color: #dc2626;
        margin-bottom: 16px;
    }
    
    .confirm-modal-title {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
    }
    
    .confirm-modal-text {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 24px;
    }
    
    .confirm-modal-buttons {
        display: flex;
        gap: 12px;
        justify-content: center;
    }
    
    .confirm-modal-btn {
        padding: 10px 24px;
        border: none;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .confirm-modal-btn-cancel {
        background: #e2e8f0;
        color: #475569;
    }
    
    .confirm-modal-btn-cancel:hover {
        background: #cbd5e1;
    }
    
    .confirm-modal-btn-confirm {
        background: #dc2626;
        color: white;
    }
    
    .confirm-modal-btn-confirm:hover {
        background: #b91c1c;
    }
`;
document.head.appendChild(style);

// Create and show confirm modal
function showConfirmModal(itemName, onConfirm, onCancel) {
    const modal = document.createElement('div');
    modal.className = 'confirm-modal show';
    modal.innerHTML = `
        <div class="confirm-modal-content">
            <div class="confirm-modal-icon">⚠️</div>
            <div class="confirm-modal-title">Hapus ${itemName}?</div>
            <div class="confirm-modal-text">Apakah Anda yakin ingin menghapus ${itemName}? Tindakan ini tidak dapat dikembalikan.</div>
            <div class="confirm-modal-buttons">
                <button class="confirm-modal-btn confirm-modal-btn-cancel" id="btn-cancel">Batal</button>
                <button class="confirm-modal-btn confirm-modal-btn-confirm" id="btn-confirm">Ya, Hapus</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    document.getElementById('btn-cancel').addEventListener('click', function() {
        modal.remove();
        if (onCancel) onCancel();
    });
    
    document.getElementById('btn-confirm').addEventListener('click', function() {
        modal.remove();
        if (onConfirm) onConfirm();
    });
    
    // Close on outside click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.remove();
            if (onCancel) onCancel();
        }
    });
}

// Event listener untuk tombol delete
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.delete-btn');
    
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const itemId = this.dataset.id;
            const itemName = this.dataset.name || 'item';
            const deleteUrl = this.href || this.dataset.url;
            const btn = this;
            
            // Show modal confirm
            showConfirmModal(itemName, function() {
                // On confirm
                btn.disabled = true;
                const originalHTML = btn.innerHTML;
                btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Menghapus...';
            
            // AJAX request
            fetch(deleteUrl, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message || 'Berhasil dihapus', 'success');
                    
                    // Hapus row dari tabel
                    const row = btn.closest('tr');
                    if (row) {
                        setTimeout(() => {
                            row.style.opacity = '0';
                            row.style.transform = 'translateX(100%)';
                            setTimeout(() => row.remove(), 300);
                        }, 500);
                    }
                } else {
                    showToast(data.message || 'Gagal menghapus data', 'error');
                    // Reset button
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan saat menghapus', 'error');
                // Reset button
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            });
            }, function() {
                // On cancel - do nothing
            });
        });
    });
});
