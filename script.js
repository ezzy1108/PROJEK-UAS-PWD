// Fungsi untuk mengedit data
function editData(id, nama_pengunjung, alamat, no_hp, tujuan, keperluan) {
    // Isi form dengan data yang akan diedit
    document.getElementById('nama_pengunjung').value = nama_pengunjung;
    document.getElementById('alamat').value = alamat;
    document.getElementById('no_hp').value = no_hp;
    document.getElementById('tujuan').value = tujuan;
    document.getElementById('keperluan').value = keperluan;
    document.getElementById('editId').value = id;
    
    // Ubah action form menjadi edit
    document.querySelector('input[name="action"]').value = 'edit';
    
    // Ubah teks tombol
    document.getElementById('submitBtn').textContent = 'Update Data Pengunjung';
    document.getElementById('cancelBtn').style.display = 'inline-block';
    
    // Scroll ke form
    document.querySelector('.form-section').scrollIntoView({ 
        behavior: 'smooth',
        block: 'start'
    });
    
    // Focus ke input nama
    document.getElementById('nama_pengunjung').focus();
}

// Fungsi untuk membatalkan edit
function cancelEdit() {
    // Reset form
    document.getElementById('tamuForm').reset();
    document.getElementById('editId').value = '';
    
    // Kembalikan action ke tambah
    document.querySelector('input[name="action"]').value = 'tambah';
    
    // Kembalikan teks tombol
    document.getElementById('submitBtn').textContent = 'Tambah Data';
    document.getElementById('cancelBtn').style.display = 'none';
}

// Validasi form di sisi client
document.getElementById('tamuForm').addEventListener('submit', function(e) {
    const nama = document.getElementById('nama').value.trim();
    const email = document.getElementById('email').value.trim();
    const pesan = document.getElementById('pesan').value.trim();
    
    let errors = [];
    
    // Validasi nama
    if (nama === '') {
        errors.push('Nama tidak boleh kosong');
    } else if (nama.length < 2) {
        errors.push('Nama minimal 2 karakter');
    }
    
    // Validasi email
    if (email === '') {
        errors.push('Email tidak boleh kosong');
    } else if (!isValidEmail(email)) {
        errors.push('Format email tidak valid');
    }
    
    // Validasi pesan
    if (pesan === '') {
        errors.push('Keperluan/pesan tidak boleh kosong');
    } else if (pesan.length < 5) {
        errors.push('Keperluan/pesan minimal 5 karakter');
    }
    
    // Jika ada error, tampilkan dan batalkan submit
    if (errors.length > 0) {
        e.preventDefault();
        showNotification(errors.join('<br>'), 'error');
        return false;
    }
    
    // Tampilkan loading state
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.textContent;
    submitBtn.textContent = 'Memproses...';
    submitBtn.disabled = true;
    
    // Reset setelah 3 detik jika masih loading (fallback)
    setTimeout(() => {
        submitBtn.textContent = originalText;
        submitBtn.disabled = false;
    }, 3000);
});

// Fungsi validasi email
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Fungsi untuk menampilkan notifikasi
function showNotification(message, type = 'success') {
    // Hapus notifikasi yang ada
    const existingNotification = document.getElementById('notification');
    if (existingNotification) {
        existingNotification.remove();
    }
    
    // Buat notifikasi baru
    const notification = document.createElement('div');
    notification.id = 'notification';
    notification.className = `notification ${type}`;
    notification.innerHTML = message;
    
    // Tambahkan ke halaman
    const container = document.querySelector('.container');
    const header = container.querySelector('header');
    container.insertBefore(notification, header.nextSibling);
    
    // Auto hide setelah 5 detik
    setTimeout(() => {
        if (notification && notification.parentNode) {
            notification.style.opacity = '0';
            setTimeout(() => {
                if (notification && notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }
    }, 5000);
}

// Auto hide notifikasi yang sudah ada
document.addEventListener('DOMContentLoaded', function() {
    const notification = document.getElementById('notification');
    if (notification) {
        setTimeout(() => {
            notification.style.opacity = '0';
            setTimeout(() => {
                if (notification && notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }, 5000);
    }
    
    // Focus ke input nama saat halaman dimuat
    const namaInput = document.getElementById('nama');
    if (namaInput && !namaInput.value) {
        namaInput.focus();
    }
});

// Konfirmasi sebelum menghapus data
function confirmDelete(nama) {
    return confirm(`Yakin ingin menghapus data tamu "${nama}"?\n\nData yang dihapus tidak dapat dikembalikan.`);
}

// Tambahkan event listener untuk tombol hapus
document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('form');
            const row = this.closest('tr');
            const nama = row.cells[1].textContent; // Ambil nama dari kolom kedua
            
            if (!confirmDelete(nama)) {
                e.preventDefault();
                return false;
            }
        });
    });
});

// Fungsi untuk highlight hasil pencarian
function highlightSearchResults() {
    const searchParam = new URLSearchParams(window.location.search).get('search');
    if (searchParam && searchParam.trim() !== '') {
        const searchTerm = searchParam.trim().toLowerCase();
        const tableRows = document.querySelectorAll('tbody tr');
        
        tableRows.forEach(row => {
            const nameCell = row.cells[1];
            const emailCell = row.cells[2];
            
            if (nameCell && emailCell) {
                highlightText(nameCell, searchTerm);
                highlightText(emailCell, searchTerm);
            }
        });
    }
}

// Fungsi helper untuk highlight teks
function highlightText(element, searchTerm) {
    const text = element.textContent;
    const regex = new RegExp(`(${searchTerm})`, 'gi');
    
    if (regex.test(text)) {
        element.innerHTML = text.replace(regex, '<mark style="background-color: #ffeb3b; padding: 2px 4px; border-radius: 3px;">$1</mark>');
    }
}

// Jalankan highlight saat halaman dimuat
document.addEventListener('DOMContentLoaded', highlightSearchResults);

// Smooth scroll untuk navigasi internal
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Animasi fade in untuk elemen saat scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe semua section
document.addEventListener('DOMContentLoaded', function() {
    const sections = document.querySelectorAll('section');
    sections.forEach(section => {
        section.style.opacity = '0';
        section.style.transform = 'translateY(20px)';
        section.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(section);
    });
    
    // Langsung tampilkan section pertama
    if (sections.length > 0) {
        sections[0].style.opacity = '1';
        sections[0].style.transform = 'translateY(0)';
    }
});