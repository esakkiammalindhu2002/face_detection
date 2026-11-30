# Face Attendance – Android app

## 1. Server (do this once, on Hostinger)
1. phpMyAdmin → SQL tab → run `server/database.sql`
   (if the tables already exist, drop `face_attendance` and `userss` first).
2. Upload `server/api.php` to your site, e.g. `public_html/face/api.php`.
3. Open `https://YOUR-DOMAIN/face/api.php?action=x` in a browser.
   You should see: {"ok":false,"msg":"Unknown action"}

## 2. Point the app at your server
Edit `www/config.js` and put your real https address:
    window.API_URL = "https://yourdomain.com/face/api.php";

## 3. Build the APK (no Android Studio needed)
1. Create a free GitHub repo and upload everything in this folder
   (keep the `.github` folder).
2. Open the repo → **Actions** tab → "Build APK" → wait ~5 minutes.
3. Open the finished run → **Artifacts** → download `FaceAttendance-APK`,
   unzip it to get `app-debug.apk`, copy it to your phone and install
   (allow "Install unknown apps" when asked).

## Or build locally
Install Android Studio, open the `android` folder, then
Build → Build APK(s). Output: android/app/build/outputs/apk/debug/

## After changing www/ files
Run `npm install` then `npx cap sync android` (GitHub Actions does this for you).
