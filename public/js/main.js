// =========================================
// PUSTAKA — Main JavaScript
// =========================================

// Toggle password visibility
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}

// Auto dismiss alerts after 4s
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            bsAlert.close();
        }, 4000);
    });

    // Upload zone drag & drop
    const zone = document.querySelector('.upload-zone');
    const fileInput = document.getElementById('buktiFile');
    if (zone && fileInput) {
        zone.addEventListener('click', () => fileInput.click());
        zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
        zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
        zone.addEventListener('drop', e => {
            e.preventDefault();
            zone.classList.remove('drag-over');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                updateFileLabel(fileInput);
            }
        });
        fileInput.addEventListener('change', () => updateFileLabel(fileInput));
    }
});

function updateFileLabel(input) {
    const zone = document.querySelector('.upload-zone');
    if (!zone || !input.files.length) return;
    const file = input.files[0];
    const icon = zone.querySelector('i');
    const text = zone.querySelector('p');
    icon.className = 'bi bi-file-earmark-check';
    icon.style.color = 'var(--success)';
    text.innerHTML = `<strong>${file.name}</strong><br><span class='text-muted'>${(file.size/1024).toFixed(1)} KB</span>`;
}

// Confirm delete
function confirmDelete(url, nama) {
    if (confirm(`Yakin ingin menghapus "${nama}"? Tindakan ini tidak bisa dibatalkan.`)) {
        window.location.href = url;
    }
}
