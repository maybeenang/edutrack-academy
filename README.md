# urban-octo-adventure

A **school management / e-learning platform** built with **Laravel 11 + Livewire 3**, related to the sanedu project: attendance sessions, student progress tracking, student indicators, exports, QR codes, and role based permissions.

## Features

- Attendance and meeting management with exports (`PertemuanExport`, `ProgresSiswaExport`, `ProgresSiswaExportGuru`)
- Student indicator events (`StudenIndikatorFullFilled` event)
- PDF and Excel reporting (dompdf, phpspreadsheet, maatwebsite)
- QR code support (`simplesoftwareio/simple-qrcode`)
- Roles and permissions (`spatie/laravel-permission`, `Role` enum)
- Registration events (`RegisteredUser`), email verification
- Log viewer and toaster notifications

## Tech Stack

| Component | Technology |
|---|---|
| Framework | Laravel 11, PHP ^8.2 |
| UI | Livewire 3 + Blade icon packs |
| Permissions | spatie/laravel-permission |
| Reports | maatwebsite/excel, phpspreadsheet, dompdf |
| Cache | Redis (predis) |

## Installation

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run dev
php artisan serve
```

## Testing

```bash
php artisan test
```

## License

MIT (per `composer.json`).
