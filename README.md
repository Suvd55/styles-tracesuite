# 📁 traceSuite Folder Structure

htdocs/traceSuite/
├── index.php                  # Starter dashboard
├── upload.php                 # Зураг upload logic
├── config/
│   └── db.php                 # MongoDB холболт
├── phpqrcode/                # QR код үүсгэх library
├── qrcodes/                  # QR код хадгалах
├── uploads/                  # Зураг хадгалах
├── assets/
│   └── style.css             # Layout сайжруулалт
├── .htaccess                 # HTTPS redirect logic

htdocs/testdash/
├── index.php
├── phpqrcode/
│   └── qrlib.php
├── qrcodes/

# traceSuite — QR + Image + MongoDB Dashboard

## Folder Structure
- index.php: Starter dashboard
- upload.php: Image upload logic
/Applications/XAMPP/xamppfiles/htdocs/traceSuite/README.md
# 🧬 traceSuite — QR код, зураг upload, MongoDB dashboard

## 📁 Folder Structure


## 🚀 Features
- QR код үүсгэх (`phpqrcode`)
- Зураг upload хийх (`upload.php`)
- MongoDB-д хадгалах (`db.php`)
- Dashboard preview (`index.php`)
- HTTPS redirect (`.htaccess`)
- Layout сайжруулалт (`style.css`)

## 🛠 Setup Instructions
1. `phpqrcode/qrlib.php` татаж авна
2. `qrcodes/`, `uploads/` фолдер үүсгэж permission тохируулна
3. Apache сервер эсвэл `php -S localhost:8000`-р ажиллуулна

## 💡 Next Steps
- Хос хэлээр харуулах layout
- JWT token embed
- Notion tracker integration

htdocs/hostdash/
├── index.php
├── config/db.php
├── phpqrcode/qrlib.php
├── qrcodes/
├── assets/style.css

/Applications/XAMPP/xamppfiles/htdocs/traceSuite/assets/style.css

htdocs/TRACESUITE/style.css

## 🧩 Features Added
- QR код үүсгэх + JSON embed
- MongoDB хадгалах
- Зураг upload form + preview
- Dashboard layout сайжруулалт
- MongoDB viewer (latest record)

## 🔐 JWT Embedded QR
- Firebase JWT ашиглан QR ард token embed хийдэг
- Token нь бүтээгдэхүүний мэдээллийг агуулдаг

## 🌐 API Endpoint
- `/api/export.php` → MongoDB-ийн сүүлийн 10 бичлэгийг JSON хэлбэрээр экспортолж харуулна

## 🌍 Bilingual Layout
- Монгол/Англи хэлний toggle
- `?lang=mn` эсвэл `?lang=en` параметрээр хэл сольж болно

## 🧾 Export to Notion

| Product | Batch | Location | Timestamp | QR Code |
|--------|-------|----------|-----------|---------|
| Organic Beef | 2025-09-27-BEEF-001 | Khentii | 2025-09-27 16:51 | ![](qrcodes/qr_abc123.png) |

/Applications/XAMPP/xamppfiles/htdocs/traceSuite/api/export.php

<?php
require '../config/db.php';

header('Content-Type: application/json');

$records = $collection->find([], ['limit' => 10, 'sort' => ['timestamp' => -1]]);
$output = [];

foreach ($records as $doc) {
    $doc['_id'] = (string) $doc['_id'];
    $output[] = $doc;
}

echo json_encode($output, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
?>

/Applications/XAMPP/xamppfiles/htdocs/traceSuite/
├── Dockerfile
├── docker-compose.yml
├── index.php
├── config/
├── phpqrcode/
├── qrcodes/
├── uploads/
├── assets/

## 🐳 Docker Setup

- Apache + PHP + MongoDB + Firebase JWT
- `pseudo.php` → JWT үүсгэх, decode хийх, MongoDB-оос бичлэг татах
- `export.php` → MongoDB JSON API
- `upload.php` → Зураг хадгалах
- Хаяг: `http://localhost:8080`

traceSuite/
├── Dockerfile
├── docker-compose.yml
├── index.php
├── pseudo.php
├── export.php
├── config/
│   └── db.php
├── vendor/           ← Firebase JWT autoload
├── phpqrcode/
├── qrcodes/
├── uploads/
├── assets/

/Users/suyud-edden/Documents/GitHub/traceSuite/docker-compose.yml


traceSuite/
├── Dockerfile
├── docker-compose.yml
├── index.php
├── pseudo.php
├── export.php
├── upload.php
├── config/
│   └── db.php
├── vendor/           ← Firebase JWT autoload
├── phpqrcode/
├── qrcodes/
├── uploads/

## 🐳 Dockerfile Overview

- Apache + PHP 8.2
- MongoDB driver (`pecl install mongodb`)
- Composer + Firebase JWT (`composer require firebase/php-jwt`)
- Rewrite module идэвхжүүлсэн
- Хаяг: `http://localhost:8080`

Docker орчинд QR preview, JWT decode, MongoDB viewer test хийх
volumes:
  - .:/var/www/html

http://localhost:8080/jwtdecode.php?token=eyJhbGciOiJIUzI1NiIsInR5cCI6...


## 🧪 Docker Test Endpoints

- `qrpreview.php` → QR кодын preview
- `jwtdecode.php?token=...` → JWT decode test
- `mongoview.php` → MongoDB бичлэгүүдийг table хэлбэрээр харуулна
- Хаяг: `http://localhost:8080`

## 🧾 QR Scan Logger

- `scanlog.php?code=...` → QR код скан хийсэн бүртгэлийг MongoDB-д хадгална
- Талбарууд: `qr_code`, `scanned_at`, `scanned_by`

http://localhost:8080/learningphp/test4_1/test4_1.php

### Firebase Integration

- **uploadQR.php** → Firebase Storage
- **writeQRMeta.php** → Firestore
- **getQRTrace.php** → QR trace lookup

#### Setup
- Add Firebase API key to `config/firebase.php`
- Set Storage rules to allow read/write
- Set Firestore rules for `qrcodes` collection

### QR Image Access

- Localhost: `localhost/tracesuite/qrcodes/meatly777.png`
- Firebase: `https://firebasestorage.googleapis.com/v0/b/YOUR_BUCKET/o/qr/meatly77.png?alt=media`

#### Troubleshooting
- Check `php.ini` → `extension=gd`
- Check file path → `qrcodes/` folder exists
- Check Firebase Storage → file uploaded

### Firebase Storage Upload — Meatly 777

#### File
- `qrcodes/meatly777.png`

#### Upload Endpoint
- `uploadQR.php`

#### Firebase URL
- `https://firebasestorage.googleapis.com/v0/b/YOUR_BUCKET/o/qr/meatly777.png?alt=media`

#### Troubleshooting
- Check `php.ini` → `extension=gd`, `curl`
- Check file exists → `ls qrcodes/`
- Check Firebase token → `Bearer YOUR_ACCESS_TOKEN`

tracesuite/
├── qrcodes/
│   └── meatly777.png
├── qrLib.php
├── uploadQR.php
├── writeQRMeta.php
├── getQRTrace.php
├── README.md
└── config/
    └── firebase.php

Тайлбар:

• `qrcodes/` → QR зураг хадгалах
• `qrLib.php` → QR үүсгэх engine
• `uploadQR.php` → Firebase Storage руу upload
• `writeQRMeta.php` → Firestore-д metadata хадгалах
• `getQRTrace.php` → QR trace API
• `config/firebase.php` → Firebase API key, project ID

# Meatly 777 — QR Traceability System

## 📁 Files
- `qrLib.php` — QR код үүсгэх
- `uploadQR.php` — Firebase Storage руу upload
- `writeQRMeta.php` — Firestore-д metadata хадгалах
- `getQRTrace.php` — QR trace хийх

## 🔧 Setup
- Firebase API key → `config/firebase.php`
- Storage & Firestore rules → `read/write: if true`
- PHP extensions → `gd`, `curl`, `json`, `mbstring`

## 📦 Export Format
```json
{
  "qr_id": "meatly777",
  "origin": "Хөх Сүеу ХХК",
  "timestamp": "2025-09-30T20:23:00Z",
  "image_url": "https://firebasestorage.googleapis.com/v0/b/YOUR_BUCKET/o/qr/meatly777.png?alt=media"
}


---

## 🧭 3. Notion onboarding guide — багт зориулсан алхамууд

| Алхам | Тайлбар |
|-------|---------|
| ✅ QR үүсгэх | `qrLib.php` → `meatly777.png` үүсгэнэ |
| ✅ Firebase upload | `uploadQR.php` → Storage руу upload |
| ✅ Metadata write | `writeQRMeta.php` → Firestore-д хадгална |
| ✅ Trace хийх | `getQRTrace.php?qr_id=meatly777` → JSON metadata |
| ✅ Багт хуваалцах | README.md + ZIP scaffold → багт дамжуулна |

📌 **Notion structure**:
- Section 1: Firebase setup  
- Section 2: QR engine install  
- Section 3: Upload logic  
- Section 4: Metadata write  
- Section 5: API usage  
- Section 6: Export checklist

---

## ✅ 4. Firebase rules validator

```json
{
  "rules": {
    ".read": true,
    ".write": true
  }
}
traceSuite/
├── generate.php              # QR код үүсгэх
├── upload.php                # Firebase Storage руу upload
├── writeQRMeta.php           # Firestore metadata бичих
├── getQRTrace.php            # QR trace API
├── validateQRMeta.php        # Metadata validator
├── createProduct.php         # products/001 metadata scaffold
├── checkQRlib.php            # QR engine validator
├── checkQR.php               # __checkFiles() функц
├── README.md                 # Системийн тайлбар
├── phpqrcode/
│   └── qrlib.php             # QR engine
├── qrcodes/
│   └── meatly777.png         # QR зураг

# Meatly 777 — QR Traceability Starter Pack

## 📦 Фолдер бүтэц
- `generate.php` → QR код үүсгэх
- `upload.php` → Firebase Storage руу upload
- `writeQRMeta.php` → Firestore metadata бичих
- `createProduct.php` → products/001 metadata scaffold
- `getQRTrace.php` → QR trace API
- `validateQRMeta.php` → Metadata validator
- `checkQRlib.php` → QR engine validator
- `checkQR.php` → Файл бүрдэл шалгах
- `README.md` → Системийн тайлбар

## 🔐 Firebase Setup
- Project: `meatly777`
- Bucket: `meatly777.appspot.com`
- Collection: `qr_metadata`, `products`
- Rules: `read: if true`, `write: if request.auth.token.admin == true`

## 🚀 Алхам дараалал
1. `generate.php` → QR үүсгэх  
2. `upload.php` → Firebase-д upload  
3. `writeQRMeta.php` → metadata бичих  
4. `createProduct.php` → products/001 scaffold  
5. `getQRTrace.php?id=meatly777` → trace шалгах  
6. `validateQRMeta.php` → metadata баталгаажуулах

styles/
├── base.css          # Reset, typography, container
├── buttons.css       # Primary, secondary, hover states
├── forms.css         # Input, label, validation
├── trace.css         # QR trace block, grid layout
├── theme.css         # Brand colors, CSS variables
├── layout.css        # Flex/grid structure, responsiveness
├── modal.css         # Popup, alert, confirm dialogs
├── dashboard.css     # Admin panel, traceSuite UI

styles/
├── base.css          → Reset, typography, container
├── theme.css         → Brand variables (color, radius, font)
├── buttons.css       → Primary/secondary buttons, hover states
├── forms.css         → Input, label, validation
├── trace.css         → QR/grid trace blocks
├── layout.css        → Responsive structure (mobile/tablet/desktop)
├── modal.css         → Popup dialogs (confirm, preview)
├── dashboard.css     → Admin panel layout, traceSuite UI

# styles/ ZIP Scaffold

This folder contains modular CSS files for scalable UI systems.

## Structure

- `base.css` — Reset, typography
- `theme.css` — Brand variables
- `buttons.css` — Button styles
- `forms.css` — Form inputs and validation
- `trace.css` — QR/grid trace blocks
- `layout.css` — Responsive layout
- `modal.css` — Popup dialogs
- `dashboard.css` — Admin panel UI

## Usage

In your HTML:

```html
<link rel="stylesheet" href="styles/theme.css">
<link rel="stylesheet" href="styles/base.css">
<link rel="stylesheet" href="styles/buttons.css">
<link rel="stylesheet" href="styles/forms.css">
<link rel="stylesheet" href="styles/trace.css">
<link rel="stylesheet" href="styles/layout.css">

styles/
├── base.css
├── theme.css
├── buttons.css
├── forms.css
├── trace.css
├── layout.css
├── modal.css
├── dashboard.css
README.md

# styles/ ZIP Scaffold

This folder contains modular CSS files for scalable UI systems used in traceSuite, Cloud Cafe, and Meatly 777.

## Structure

- `base.css` — Reset, typography
- `theme.css` — Brand variables
- `buttons.css` — Button styles
- `forms.css` — Form inputs and validation
- `trace.css` — QR/grid trace blocks
- `layout.css` — Responsive layout
- `modal.css` — Popup dialogs
- `dashboard.css` — Admin panel UI

## Usage

In your HTML:

```html
<link rel="stylesheet" href="styles/theme.css">
<link rel="stylesheet" href="styles/base.css">
<link rel="stylesheet" href="styles/buttons.css">
<link rel="stylesheet" href="styles/forms.css">
<link rel="stylesheet" href="styles/trace.css">
<link rel="stylesheet" href="styles/layout.css">

traceSuite/
├── public/
│   ├── index.html
│   ├── preview.php
│   ├── images/
│   │   └── arcode.png
│   ├── style.css
│   └── script.js
├── firebase.json
├── .firebaserc

