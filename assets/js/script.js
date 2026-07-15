// assets/js/script.js

/**
 * PERPUSTAKAAN - Buku Tamu dengan Enkripsi Caesar Cipher
 * JavaScript untuk interaktivitas dan validasi
 */

// ============================================
// 1. CAESAR CIPHER DEMO (Client-side)
// ============================================

class CaesarCipherDemo {
    constructor(key = 3) {
        this.key = key;
        this.alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    }

    // Enkripsi untuk demo
    encrypt(text) {
        text = text.toUpperCase();
        let result = '';
        
        for (let i = 0; i < text.length; i++) {
            let char = text[i];
            
            if (char >= 'A' && char <= 'Z') {
                let pos = this.alphabet.indexOf(char);
                let newPos = (pos + this.key) % 26;
                result += this.alphabet[newPos];
            } else if (char >= '0' && char <= '9') {
                let newDigit = (parseInt(char) + this.key) % 10;
                result += newDigit;
            } else {
                result += char;
            }
        }
        
        return result;
    }

    // Dekripsi untuk demo
    decrypt(text) {
        text = text.toUpperCase();
        let result = '';
        
        for (let i = 0; i < text.length; i++) {
            let char = text[i];
            
            if (char >= 'A' && char <= 'Z') {
                let pos = this.alphabet.indexOf(char);
                let newPos = (pos - this.key + 26) % 26;
                result += this.alphabet[newPos];
            } else if (char >= '0' && char <= '9') {
                let newDigit = (parseInt(char) - this.key + 10) % 10;
                result += newDigit;
            } else {
                result += char;
            }
        }
        
        return result;
    }
}

// ============================================
// 2. FORM VALIDASI
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    
    // Validasi form buku tamu
    const bukuTamuForm = document.querySelector('form[action*="tambah_buku_tamu"]');
    if (bukuTamuForm) {
        bukuTamuForm.addEventListener('submit', function(e) {
            const nim = document.querySelector('input[name="nim"]');
            const nama = document.querySelector('input[name="nama"]');
            let isValid = true;
            let errorMessage = '';

            // Validasi NIM (harus angka)
            if (nim && !/^\d+$/.test(nim.value.trim())) {
                isValid = false;
                errorMessage += 'NIM harus berupa angka!\n';
                nim.style.borderColor = 'red';
            } else if (nim) {
                nim.style.borderColor = '#ddd';
            }

            // Validasi Nama (minimal 3 karakter)
            if (nama && nama.value.trim().length < 3) {
                isValid = false;
                errorMessage += 'Nama minimal 3 karakter!\n';
                nama.style.borderColor = 'red';
            } else if (nama) {
                nama.style.borderColor = '#ddd';
            }

            if (!isValid) {
                e.preventDefault();
                alert('⚠️ ' + errorMessage);
                return false;
            }

            // Tampilkan pesan enkripsi
            if (confirm('🔐 Data akan dienkripsi dengan Caesar Cipher sebelum disimpan.\nLanjutkan?')) {
                return true;
            } else {
                e.preventDefault();
                return false;
            }
        });

        // Real-time preview enkripsi
        const nimInput = document.querySelector('input[name="nim"]');
        const namaInput = document.querySelector('input[name="nama"]');
        
        if (nimInput) {
            nimInput.addEventListener('input', function() {
                previewEncryption('nim', this.value);
            });
        }
        
        if (namaInput) {
            namaInput.addEventListener('input', function() {
                previewEncryption('nama', this.value);
            });
        }
    }

    // Validasi form login
    const loginForm = document.querySelector('form[action*="login"]');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            const username = document.querySelector('input[name="username"]');
            const password = document.querySelector('input[name="password"]');
            
            if (!username.value.trim() || !password.value.trim()) {
                e.preventDefault();
                alert('⚠️ Username dan password harus diisi!');
                return false;
            }
        });
    }
});

// ============================================
// 3. PREVIEW ENKRIPSI (Real-time)
// ============================================

function previewEncryption(type, value) {
    const cipher = new CaesarCipherDemo(3);
    let previewElement = document.getElementById(type + '-preview');
    
    if (!previewElement) {
        // Buat elemen preview jika belum ada
        const inputElement = document.querySelector(`input[name="${type}"]`);
        if (inputElement) {
            const parent = inputElement.parentElement;
            previewElement = document.createElement('div');
            previewElement.id = type + '-preview';
            previewElement.className = 'encryption-preview';
            previewElement.style.cssText = `
                font-size: 12px;
                color: #667eea;
                margin-top: 5px;
                padding: 5px 10px;
                background: #f0f2ff;
                border-radius: 4px;
                display: none;
            `;
            parent.appendChild(previewElement);
        }
    }
    
    if (previewElement && value.trim()) {
        const encrypted = cipher.encrypt(value);
        previewElement.innerHTML = `🔐 Terenkripsi: <strong>${encrypted}</strong>`;
        previewElement.style.display = 'block';
    } else if (previewElement) {
        previewElement.style.display = 'none';
    }
}

// ============================================
// 4. TABEL INTERAKTIF (Search & Filter)
// ============================================

// Fungsi pencarian data pengunjung
function searchTable() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toUpperCase();
    const table = document.querySelector('.table-container table');
    
    if (!table) return;
    
    const rows = table.getElementsByTagName('tr');
    
    for (let i = 1; i < rows.length; i++) {
        const cells = rows[i].getElementsByTagName('td');
        let found = false;
        
        for (let j = 0; j < cells.length; j++) {
            const cell = cells[j];
            if (cell) {
                const textValue = cell.textContent || cell.innerText;
                if (textValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        
        rows[i].style.display = found ? '' : 'none';
    }
}

// ============================================
// 5. EKSPORT CSV
// ============================================

function exportCSV() {
    const table = document.querySelector('.table-container table');
    if (!table) return;
    
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    for (let i = 0; i < rows.length; i++) {
        const row = [];
        const cols = rows[i].querySelectorAll('td, th');
        
        for (let j = 0; j < cols.length; j++) {
            let data = cols[j].textContent.trim();
            // Escape commas dan quotes
            data = data.replace(/"/g, '""');
            if (data.includes(',') || data.includes('"') || data.includes('\n')) {
                data = '"' + data + '"';
            }
            row.push(data);
        }
        
        csv.push(row.join(','));
    }
    
    // Download CSV
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', 'laporan_pengunjung.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// ============================================
// 6. PRINT LAPORAN
// ============================================

// Fungsi untuk print laporan dengan styling khusus
function printReport() {
    window.print();
}

// ============================================
// 7. NOTIFIKASI REAL-TIME
// ============================================

// Simulasi notifikasi untuk pengunjung baru
function showNotification(message, type = 'info') {
    const colors = {
        success: '#d4edda',
        error: '#f8d7da',
        info: '#cce5ff',
        warning: '#fff3cd'
    };
    
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 25px;
        background: ${colors[type] || colors.info};
        border: 1px solid ${colors[type] || colors.info};
        border-radius: 5px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 9999;
        max-width: 400px;
        animation: slideIn 0.5s ease-out;
    `;
    notification.innerHTML = message;
    
    document.body.appendChild(notification);
    
    // Auto hide after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.5s ease-in';
        setTimeout(() => {
            notification.remove();
        }, 500);
    }, 5000);
}

// ============================================
// 8. DASHBOARD STATISTIK ANIMASI
// ============================================

function animateStats() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    statNumbers.forEach(stat => {
        const target = parseInt(stat.textContent);
        if (target > 0) {
            let current = 0;
            const increment = Math.ceil(target / 30);
            const interval = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(interval);
                }
                stat.textContent = current;
            }, 50);
        }
    });
}

// Jalankan animasi jika ada statistik
if (document.querySelector('.stat-number')) {
    setTimeout(animateStats, 500);
}

// ============================================
// 9. ENKRIPSI/DESKRIPSI DEMO INTERAKTIF
// ============================================

// Tambahkan demo interaktif jika ada elemen demo
function initCipherDemo() {
    const demoContainer = document.querySelector('.encryption-demo');
    if (!demoContainer) return;
    
    // Buat tool demo
    const toolHTML = `
        <div class="cipher-tool" style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
            <h5>🔐 Coba Enkripsi Sendiri</h5>
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <input type="text" id="demoInput" placeholder="Masukkan teks..." style="flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <button onclick="demoEncrypt()" class="btn btn-primary" style="padding: 8px 15px;">Enkripsi</button>
                <button onclick="demoDecrypt()" class="btn btn-secondary" style="padding: 8px 15px;">Dekripsi</button>
                <button onclick="clearDemo()" class="btn" style="padding: 8px 15px; background: #6c757d; color: white;">Clear</button>
            </div>
            <div id="demoResult" style="margin-top: 10px; padding: 10px; background: white; border-radius: 4px; min-height: 40px;">
                <span style="color: #999;">Hasil akan muncul di sini...</span>
            </div>
        </div>
    `;
    
    demoContainer.insertAdjacentHTML('beforeend', toolHTML);
}

// Fungsi demo enkripsi
function demoEncrypt() {
    const input = document.getElementById('demoInput');
    const result = document.getElementById('demoResult');
    
    if (!input.value.trim()) {
        alert('Masukkan teks terlebih dahulu!');
        return;
    }
    
    const cipher = new CaesarCipherDemo(3);
    const encrypted = cipher.encrypt(input.value);
    result.innerHTML = `
        <strong>Plaintext:</strong> ${input.value}<br>
        <strong>🔐 Ciphertext:</strong> <span style="color: #667eea;">${encrypted}</span><br>
        <small style="color: #666;">Key: 3 (Caesar Cipher)</small>
    `;
}

// Fungsi demo dekripsi
function demoDecrypt() {
    const input = document.getElementById('demoInput');
    const result = document.getElementById('demoResult');
    
    if (!input.value.trim()) {
        alert('Masukkan teks terlebih dahulu!');
        return;
    }
    
    const cipher = new CaesarCipherDemo(3);
    const decrypted = cipher.decrypt(input.value);
    result.innerHTML = `
        <strong>Ciphertext:</strong> ${input.value}<br>
        <strong>🔓 Plaintext:</strong> <span style="color: #28a745;">${decrypted}</span><br>
        <small style="color: #666;">Key: 3 (Caesar Cipher)</small>
    `;
}

// Clear demo
function clearDemo() {
    document.getElementById('demoInput').value = '';
    document.getElementById('demoResult').innerHTML = '<span style="color: #999;">Hasil akan muncul di sini...</span>';
}

// ============================================
// 10. KEYBOARD SHORTCUTS
// ============================================

document.addEventListener('keydown', function(e) {
    // Ctrl + S untuk simpan data
    if (e.ctrlKey && e.key === 's') {
        const form = document.querySelector('form');
        if (form) {
            e.preventDefault();
            form.submit();
        }
    }
    
    // Ctrl + F untuk search
    if (e.ctrlKey && e.key === 'f') {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            e.preventDefault();
            searchInput.focus();
        }
    }
});

// ============================================
// 11. AUTO REFRESH DASHBOARD (Opsional)
// ============================================

// Refresh data setiap 60 detik (jika di halaman dashboard)
if (window.location.pathname.includes('index.php') && !window.location.search.includes('action')) {
    setInterval(() => {
        // Cek apakah ada perubahan data
        fetch(window.location.href)
            .then(response => response.text())
            .then(html => {
                // Update statistik tanpa reload
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newStats = doc.querySelectorAll('.stat-number');
                const currentStats = document.querySelectorAll('.stat-number');
                
                newStats.forEach((newStat, index) => {
                    if (currentStats[index]) {
                        currentStats[index].textContent = newStat.textContent;
                    }
                });
            })
            .catch(() => {
                // Silent fail
            });
    }, 60000); // 60 detik
}

// ============================================
// 12. CSS ANIMATIONS (Dynamic)
// ============================================

// Tambahkan CSS animations jika belum ada
function addAnimationStyles() {
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        .encryption-preview {
            animation: slideIn 0.3s ease-out;
        }
        
        .stat-number {
            transition: all 0.3s ease;
        }
    `;
    document.head.appendChild(style);
}

// Inisialisasi
document.addEventListener('DOMContentLoaded', function() {
    addAnimationStyles();
    initCipherDemo();
    
    // Tambahkan search input jika ada tabel
    const tableContainer = document.querySelector('.table-container');
    if (tableContainer && !document.getElementById('searchInput')) {
        const searchHTML = `
            <div style="margin-bottom: 15px;">
                <input type="text" 
                       id="searchInput" 
                       placeholder="🔍 Cari data..." 
                       onkeyup="searchTable()"
                       style="width: 100%; max-width: 300px; padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
        `;
        tableContainer.insertAdjacentHTML('afterbegin', searchHTML);
    }
});

// Export functions untuk global scope
window.searchTable = searchTable;
window.exportCSV = exportCSV;
window.printReport = printReport;
window.demoEncrypt = demoEncrypt;
window.demoDecrypt = demoDecrypt;
window.clearDemo = clearDemo;
window.showNotification = showNotification;

console.log('📚 Perpustakaan - Buku Tamu dengan Enkripsi Caesar Cipher');
console.log('🔐 Key: 3');
console.log('✅ Sistem siap digunakan');
// assets/js/script.js
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => { alert.style.display = 'none'; }, 5000);
    });
});

function exportCSV() {
    // sudah ada di laporan.php
}