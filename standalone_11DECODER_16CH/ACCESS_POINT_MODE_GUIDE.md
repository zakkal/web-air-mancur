# 📡 ESP32 ACCESS POINT MODE - PANDUAN LENGKAP

## ✅ KEUNTUNGAN MODE INI

1. **IP TETAP** - Selalu `192.168.4.1` (tidak berubah-ubah)
2. **TANPA HP** - Hanya butuh laptop + ESP32
3. **DIRECT CONNECTION** - Koneksi langsung, lebih cepat
4. **PORTABLE** - Bisa dibawa kemana-mana

---

## 🔧 APA YANG BERUBAH

### Sebelum (WiFi Client Mode):
```
HP Hotspot (zakkal) 
    ↓
ESP32 connect ke HP (IP: 192.168.43.51 - bisa berubah)
    ↓
Laptop connect ke HP
    ↓
Laptop akses ESP32 via IP yang berubah-ubah
```

### Sesudah (Access Point Mode):
```
ESP32 = WiFi Hotspot (ESP32-AirMancur)
    ↓
Laptop connect LANGSUNG ke ESP32
    ↓
IP TETAP: 192.168.4.1
```

---

## 📋 CARA PAKAI

### 1️⃣ Upload Code ke ESP32
- File: `standalone_11DECODER_16CH.ino`
- Board: ESP32 Dev Module
- Upload speed: 115200
- Flash size: 4MB

### 2️⃣ ESP32 Booting
Setelah upload, buka Serial Monitor (115200 baud), akan muncul:
```
========================================
📶 Starting WiFi Access Point...
========================================
✅ WiFi Access Point READY!
----------------------------------------
📡 SSID: ESP32-AirMancur
🔒 Password: monas2024
📍 IP Address: 192.168.4.1
----------------------------------------
💡 CARA CONNECT:
   1. Buka WiFi di laptop
   2. Connect ke: ESP32-AirMancur
   3. Password: monas2024
   4. Buka browser: http://192.168.4.1
========================================
```

### 3️⃣ Connect Laptop ke ESP32

**Windows:**
1. Klik icon WiFi di taskbar (pojok kanan bawah)
2. Cari jaringan: **ESP32-AirMancur**
3. Klik "Connect"
4. Masukkan password: **monas2024**
5. Tunggu sampai connected

**Status:**
- ✅ Connected → Siap pakai
- ⚠️ No internet → Normal! (memang ga ada internet)

### 4️⃣ Buka Web Control

**Buka browser (Chrome/Edge/Firefox):**
```
http://192.168.4.1
```

ATAU bisa langsung coba endpoints:
```
http://192.168.4.1/start1    → Play Show 1 (TANAH AIRKU)
http://192.168.4.1/start2    → Play Show 2 (BUNGONG JEUMPA)
http://192.168.4.1/start3    → Play Show 3 (RASA SAYANGE)
http://192.168.4.1/start4    → Play Show 4 (ANGING MAMIRI)
http://192.168.4.1/start5    → Play Show 5 (KERONCONG KEMAYORAN)
http://192.168.4.1/start6    → Play Show 6 (JANGER BALI)
http://192.168.4.1/stop      → Stop semua
http://192.168.4.1/status    → Status JSON
```

---

## 🌐 AKSES DARI MONAS CONTROL WEB

File: `backup projectwater mqtt\resources\views\livewire\monas-control-v2.blade.php`

**Update konstanta ESP32_IP:**
```javascript
// Ganti dari:
const ESP32_IP = '192.168.43.51';

// Jadi:
const ESP32_IP = '192.168.4.1';
```

Setelah itu:
1. Save file blade.php
2. Refresh browser di MONAS Control web
3. Tombol Show 1-6 akan hit ke `http://192.168.4.1/startX`

---

## ⚙️ KONFIGURASI (Kalau Mau Ganti)

Edit file `.ino`, cari bagian:
```cpp
// ===== WiFi CONFIGURATION - ACCESS POINT MODE =====
const char* AP_SSID = "ESP32-AirMancur";       // Ganti nama WiFi
const char* AP_PASSWORD = "monas2024";         // Ganti password (min 8 karakter)
```

**IP 192.168.4.1 adalah DEFAULT ESP32 Access Point** - tidak bisa diganti kecuali pakai kode tambahan:
```cpp
// Kalau mau ganti IP (opsional):
IPAddress local_IP(192, 168, 10, 1);        // IP baru
IPAddress gateway(192, 168, 10, 1);
IPAddress subnet(255, 255, 255, 0);
WiFi.softAPConfig(local_IP, gateway, subnet);
WiFi.softAP(AP_SSID, AP_PASSWORD);
```

---

## 🔥 TROUBLESHOOTING

### Laptop ga bisa connect ke WiFi ESP32-AirMancur
**Solusi:**
1. Pastikan ESP32 sudah nyala (cek Serial Monitor)
2. Restart ESP32 (tekan tombol EN/RST)
3. Forget network "ESP32-AirMancur" di laptop, terus connect ulang
4. Coba disconnect dari WiFi lain dulu

### Browser ga bisa buka http://192.168.4.1
**Solusi:**
1. Pastikan laptop SUDAH CONNECTED ke WiFi "ESP32-AirMancur"
2. Coba ping dulu: buka CMD, ketik `ping 192.168.4.1`
   - Kalau reply → Koneksi OK, coba browser lain
   - Kalau timeout → Belum connected atau ESP32 belum ready
3. Matikan firewall/antivirus sementara
4. Coba akses: `http://192.168.4.1:80` (tambah port 80)

### Web buka tapi tombol Show ga jalan
**Solusi:**
1. Cek Serial Monitor ESP32 - harus ada log "📡 Web: /startX"
2. Kalau ga ada log → ESP32 ga terima request
3. Restart ESP32
4. Upload ulang code

### ESP32 restart terus-terusan
**Solusi:**
1. Cek power supply - pakai USB yang bagus (min 500mA)
2. Cek Serial Monitor - error apa?
3. Kalau "Brownout detector" → Power kurang, ganti USB cable/power

### Laptop butuh internet sementara connected ke ESP32
**Solusi 1 (Disconnect ESP32):**
- Disconnect dari WiFi "ESP32-AirMancur"
- Connect ke WiFi rumah/HP hotspot
- Kalau mau control lagi, connect ulang ke ESP32

**Solusi 2 (Pakai 2 koneksi):**
- Laptop connect ke ESP32 via WiFi
- Colok kabel LAN ke laptop untuk internet
- Atau pakai USB tethering HP (bukan WiFi hotspot)

---

## 📊 SPESIFIKASI TEKNIS

| Item | Value |
|------|-------|
| WiFi Mode | Access Point (AP) |
| SSID | ESP32-AirMancur |
| Password | monas2024 |
| IP Address | 192.168.4.1 (FIXED) |
| Subnet | 255.255.255.0 |
| Gateway | 192.168.4.1 |
| Channel | Auto (default: CH 1) |
| Max Clients | 4 devices (default ESP32 limit) |
| Security | WPA2-PSK |
| Web Server Port | 80 (HTTP) |

---

## 🎯 KEBUTUHAN HARDWARE

- **ESP32 Dev Module** (1x)
- **USB Cable** untuk power (atau 5V power supply)
- **Laptop** dengan WiFi
- **Decoder DMX** (11x, 16 channels each)
- **DFPlayer Mini** (optional untuk audio)
- **MicroSD Card** (untuk audio files, optional)

---

## 🚀 QUICK START CHECKLIST

- [ ] Upload code `standalone_11DECODER_16CH.ino` ke ESP32
- [ ] Buka Serial Monitor → Pastikan muncul "WiFi Access Point READY!"
- [ ] Laptop: Connect ke WiFi "ESP32-AirMancur" (password: monas2024)
- [ ] Buka browser: `http://192.168.4.1`
- [ ] Test tombol Show 1 → Harus ada air mancur jalan + musik
- [ ] Update MONAS Control web: ganti ESP32_IP jadi `192.168.4.1`
- [ ] Test dari MONAS Control web → Semua show harus jalan

---

## 📝 CATATAN PENTING

⚠️ **Laptop tidak bisa internet** selama connected ke ESP32-AirMancur (karena ESP32 bukan router internet)

✅ **IP 192.168.4.1 TETAP** - Tidak akan berubah selamanya (selama pakai mode Access Point)

✅ **Tanpa HP** - HP tidak diperlukan sama sekali

⚠️ **Max 4 devices** - Kalau mau akses dari banyak laptop/HP, maksimal 4 device bersamaan

✅ **Range WiFi** - Sekitar 10-30 meter (tergantung halangan)

---

## 🔄 CARA BALIK KE CLIENT MODE (Kalau Mau)

Edit file `.ino`, ganti bagian WiFi setup jadi:
```cpp
// Client Mode (connect to router)
#define WIFI_SSID "nama_wifi_router"
#define WIFI_PASSWORD "password_router"

void setup() {
  // ...
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("IP: " + WiFi.localIP().toString());
  // ...
}
```

---

## 📞 SUPPORT

Kalau ada masalah:
1. Cek Serial Monitor ESP32 dulu (115200 baud)
2. Cek log error di browser (F12 → Console)
3. Screenshot error + kirim

---

**Version:** 1.0  
**Last Updated:** 26 December 2026  
**Mode:** Access Point (AP)  
**IP:** 192.168.4.1 (FIXED)
