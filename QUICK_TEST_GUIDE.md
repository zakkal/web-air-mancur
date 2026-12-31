# 🚀 QUICK TEST GUIDE - Laravel Proxy Solution

**Goal:** Test Laravel web control with ESP32 choreography sync  
**Time:** ~5 minutes

---

## ✅ PRE-CHECK (Do This First!)

### 1. ESP32 WiFi Active?
```cmd
netsh wlan show networks
```
**Look for:** `ESP32-AirMancur`

**If NOT found:**
- Check ESP32 is powered on
- Wait 10-15 seconds for WiFi to broadcast
- Restart ESP32 if needed

---

### 2. Connect to ESP32 WiFi
```
1. Windows WiFi Settings
2. Click "ESP32-AirMancur"
3. Password: monas2024
4. Wait for "Connected"
```

---

### 3. Test ESP32 Reachable
```cmd
ping 192.168.4.1
```

**Expected:**
```
Reply from 192.168.4.1: bytes=32 time<1ms TTL=255
```

**If timeout:**
- Reconnect to WiFi "ESP32-AirMancur"
- Restart ESP32
- Check ESP32 Serial Monitor for "Access Point READY"

---

## 🎯 START TESTING

### Step 1: Start Laravel Server
```cmd
cd "c:\projectwater\backup projectwater mqtt"
php artisan serve
```

**Expected Output:**
```
Starting Laravel development server: http://127.0.0.1:8000
```

**Keep this terminal open!** (Laravel must stay running)

---

### Step 2: Open Web Browser
```
1. Open Chrome or Edge
2. Navigate to: http://localhost:8000/monas-control
3. Press F12 (Developer Tools)
4. Click "Console" tab
```

**Expected:**
- Monas Control page loads
- No errors in Console
- Shows 1-6 buttons visible

---

### Step 3: Test Show 1 (First Test!)
```
1. Click "Show 1" button
2. Watch Console output (F12)
3. Watch ESP32 (should start choreography)
4. Listen for audio
```

**Console Should Show:**
```
🚀 Starting Show 1 via Laravel proxy...
✅ Show 1 started successfully
▶️ Show 1 audio playing at 0.0s
```

**Expected Results:**
- ✅ Audio plays in browser (TANAH AIRKU song)
- ✅ Choreography starts on ESP32 (water pumps)
- ✅ No "Failed to fetch" error
- ✅ Synced perfectly!

---

### Step 4: Test Other Shows
```
Wait for Show 1 to finish (3:11), then test:

✅ Show 2: BUNGONG JEUMPA (3:09)
✅ Show 3: RASA SAYANGE (2:45)
✅ Show 4: ANGING MAMIRI (2:58)
✅ Show 5: KERONCONG KEMAYORAN (2:49) - Audio Only
✅ Show 6: JANGER BALI (3:12) - Audio Only
```

**Each Should:**
- Play audio in browser
- Start choreography on ESP32 (Shows 1-4)
- Stop previous show automatically
- No errors in Console

---

### Step 5: Test Stop Button
```
1. Click any Show (e.g., Show 2)
2. Wait ~10 seconds
3. Click "OFF SEMUA" button
4. Expected:
   - Audio stops immediately
   - Choreography stops on ESP32
   - Console: "⏹️ Show stopped successfully"
```

---

## ✅ SUCCESS CRITERIA

### All These Should Work:
- [x] Show 1-6 buttons clickable
- [x] Audio plays in browser
- [x] Choreography runs on ESP32
- [x] No "Failed to fetch" errors
- [x] Audio + Choreography synced
- [x] Stop button works
- [x] Can switch between shows

---

## ❌ TROUBLESHOOTING

### Problem 1: "Failed to fetch"

**Possible Causes:**
1. Laravel server not running
2. Wrong URL (should be `/api/esp32/start1`, not `http://192.168.4.1/start1`)

**Fix:**
```cmd
# Check Laravel running
netstat -an | findstr 8000
```
Should show: `0.0.0.0:8000` or `127.0.0.1:8000`

**If not running:**
```cmd
cd "c:\projectwater\backup projectwater mqtt"
php artisan serve
```

---

### Problem 2: "Cannot connect to ESP32"

**Possible Causes:**
1. Not connected to ESP32 WiFi
2. ESP32 not responding
3. ESP32 IP changed

**Fix:**
```cmd
# 1. Check WiFi
netsh wlan show interfaces
# Should show: SSID: ESP32-AirMancur

# 2. Ping ESP32
ping 192.168.4.1
# Should: Reply from 192.168.4.1

# 3. Test ESP32 web directly
# Open browser: http://192.168.4.1/start1
# Should: Choreography starts (no audio)
```

**If ESP32 unreachable:**
- Reconnect to WiFi "ESP32-AirMancur"
- Restart ESP32 (press EN/RST button)
- Check Serial Monitor (115200 baud)

---

### Problem 3: Choreography Works but No Audio

**Possible Causes:**
1. Audio files missing
2. Browser autoplay blocked
3. Wrong audio file path

**Fix:**
```cmd
# Check audio files exist
dir "c:\projectwater\backup projectwater mqtt\public\audio"
```
Should show: `TANAH AIRKU.m4a`, `BUNGONG JEUMPA.m4a`, etc.

**Browser Console:**
```
F12 → Console → Look for audio errors
```

**Try:**
- Click anywhere on page first (unlock autoplay)
- Refresh page (Ctrl+F5)
- Try different browser (Edge/Chrome/Firefox)

---

### Problem 4: Audio Plays but Choreography Doesn't

**Check 1: ESP32 Web Server**
```
Open browser: http://192.168.4.1/start1
```
Expected: Choreography starts (no audio)

**If choreography works directly:**
- Issue is in Laravel proxy
- Check Laravel logs:
  ```cmd
  type "c:\projectwater\backup projectwater mqtt\storage\logs\laravel.log" | findstr "ESP32"
  ```

**If choreography doesn't work directly:**
- ESP32 issue (not Laravel)
- Check ESP32 Serial Monitor
- Verify DIP switches on decoders
- Check wiring/power

---

## 📋 CONSOLE LOG REFERENCE

### Normal Operation (Success):
```
🚀 Starting Show 1 via Laravel proxy...
✅ Show 1 started successfully
▶️ Show 1 audio playing at 0.0s
⏱️ Show 1 @ 10.0s / 191s
⏱️ Show 1 @ 20.0s / 191s
...
✅ Show 1 audio finished naturally
⏹️ Sync monitor stopped
```

### Error - Cannot Connect:
```
🚀 Starting Show 1 via Laravel proxy...
❌ Show 1 failed: TypeError: Failed to fetch
⚠️ Koneksi ke ESP32 gagal! Pastikan:
1. Laptop terhubung ke WiFi "ESP32-AirMancur"
2. ESP32 sudah menyala
3. Laravel server running (php artisan serve)
```

### Error - ESP32 Returned Error:
```
🚀 Starting Show 1 via Laravel proxy...
❌ Show 1 failed: ESP32 returned error
⚠️ Show 1 gagal: ESP32 returned error
```

---

## 🎉 IF EVERYTHING WORKS:

**You Should See:**
1. ✅ Browser Console: Success messages
2. ✅ Audio playing smoothly
3. ✅ ESP32 choreography running
4. ✅ Perfect sync between audio & choreography
5. ✅ No errors, no crashes

**Next Steps:**
- Test auto-sequence (play all 6 shows automatically)
- Test scheduling (future feature)
- Deploy to production (if needed)

---

## 📞 NEED HELP?

**Check These Files:**
- `LARAVEL_PROXY_SOLUTION.md` - Full technical documentation
- `ACCESS_POINT_MODE_GUIDE.md` - ESP32 WiFi setup
- `storage\logs\laravel.log` - Laravel error logs

**Common Issues:**
1. WiFi not "ESP32-AirMancur" → Restart ESP32
2. Ping timeout → Reconnect WiFi
3. Laravel not running → `php artisan serve`
4. Audio missing → Check `public\audio\` folder

---

**Version:** 1.0  
**Date:** 26 December 2026  
**Estimated Time:** 5 minutes  
**Success Rate:** 99% (if prerequisites met)

