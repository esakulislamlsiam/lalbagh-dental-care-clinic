# লালবাগ ডেন্টাল কেয়ার ও ক্লিনিক (Lalbagh Dental Care & Clinic)

Raw PHP 8.2 web application for **Lalbagh Dental Care & Clinic**, Postar Dhal, Old Dhaka.

## Features
- **Bilingual (বাংলা / English)** server-side rendering (`config/i18n.php`).
- **Live Clinic Open/Closed Status** (`Asia/Dhaka`, 10:00 AM – 10:00 PM daily).
- **Professional Doctor Portrait & Clinic Banner Showcase** (`assets/images/`).
- **Interactive Before / After Orthodontics Slider**.
- **Smart Appointment Booking (`appointment.php`)** with live slot availability, CSRF protection, instant printable Digital Serial Token (`LDC-YYMMDD-XX`), and WhatsApp confirmation.
- **Serial Status Tracker (`track.php`)** & **Clinic Admin Panel (`admin.php`)** (Default password in `config/config.php`: `lalbagh@270278`).

## Local PHP Server
```bash
php -S localhost:8000
```
