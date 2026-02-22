# Panduan QR Code Verification - Sistem Keuangan LPH

## 📱 Cara Akses Sistem dari HP/Perangkat Lain (Local Network)

Sistem ini berjalan di **local network** dan bisa diakses dari perangkat lain di jaringan yang sama.

### 1️⃣ **Setup Awal - Ganti IP di File .env**

**IP Server saat ini:** `192.168.0.23`

Jika IP komputer server berubah, update di file `.env`:

```env
APP_URL=http://192.168.0.23
```

**Cara cek IP komputer:**
```powershell
ipconfig
```
Cari "IPv4 Address" → masukkan ke `.env`

---

### 2️⃣ **Cara Akses dari HP/Tablet**

**Syarat:** HP dan komputer server harus terhubung ke **WiFi/jaringan yang sama**

1. Buka browser di HP
2. Ketik: `http://192.168.0.23/login`
3. Login dengan akun sistem

**Untuk scan QR code:**
1. Download PDF rekapitulasi
2. Scan QR code dengan aplikasi QR scanner
3. Otomatis terbuka halaman verifikasi

---

## 🔧 Mode QR Code

Sistem mendukung 2 mode QR code:

### **Mode 1: URL (Online Verification)** - DEFAULT ✅

```env
QR_CODE_MODE=url
```

- QR berisi URL lengkap: `http://192.168.0.23/rekapitulasi/verify/5/abc123...`
- **Kelebihan:** Langsung buka halaman verifikasi di browser
- **Syarat:** Perangkat scanner harus terhubung ke network yang sama
- **Cocok untuk:** Kantor dengan WiFi stabil

### **Mode 2: DATA (Offline Verification)**

```env
QR_CODE_MODE=data
```

- QR berisi data compact: `VERIFY|5|abc123def456|2026-02-22`
- **Kelebihan:** Tidak perlu koneksi, verifikasi manual
- **Cara verifikasi:** 
  1. Scan QR → dapat kode
  2. Buka: `http://192.168.0.23/rekapitulasi/verify-manual`
  3. Input ID dan Hash dari QR
- **Cocok untuk:** Sistem yang tidak selalu online

---

## 🌐 Setup Akses dari Internet (Opsional)

Jika ingin bisa diakses dari luar jaringan local:

### **Opsi A: Port Forwarding di Router**
1. Buka router admin panel (biasanya `192.168.1.1`)
2. Setup port forwarding: Port 80 → `192.168.0.23:80`
3. Cari public IP: https://whatismyipaddress.com/
4. Update `.env`: `APP_URL=http://[PUBLIC_IP]`

### **Opsi B: Ngrok (Testing)**
```bash
ngrok http 80
```
Copy URL ngrok → update ke `.env`

### **Opsi C: Deploy ke Hosting**
- Upload ke shared hosting / VPS
- Domain: `https://lph-keuangan.com`
- Update `.env` dengan domain hosting

---

## 📋 Testing

### Test QR Code Generation
```
http://192.168.0.23/rekapitulasi/test-qr
```

### Test Verifikasi Manual (Mode Offline)
```
http://192.168.0.23/rekapitulasi/verify-manual
```

### Test Verifikasi URL (Mode Online)
```
http://192.168.0.23/rekapitulasi/verify/[ID]/[HASH]
```

---

## 🔐 Keamanan

- QR code berisi hash SHA-256 (64 karakter)
- Verifikasi integritas data otomatis
- Timestamp digital terekam
- Hash tidak bisa dipalsukan tanpa akses database

---

## ❓ Troubleshooting

### QR Code tidak bisa di-scan
1. Pastikan HP dan server di jaringan sama
2. Ping dari HP: `http://192.168.0.23`
3. Cek firewall Windows → allow port 80

### QR Code tidak muncul di PDF
1. Cek internet server (butuh akses Google Charts API)
2. Test: `http://192.168.0.23/rekapitulasi/test-qr`
3. Lihat log: `storage/logs/laravel.log`

### Sistem tidak bisa diakses dari HP
1. Cek IP server: `ipconfig`
2. Pastikan Laragon running
3. Test dari server: `http://192.168.0.23`
4. Disable firewall sementara untuk test

---

## 📞 Kontak

Jika ada masalah, hubungi IT support atau developer sistem.

**Version:** 1.0  
**Last Update:** 22 Februari 2026
