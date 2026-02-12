# Troubleshooting Guide

## Form Input Tidak Terkirim di Emulator

### Masalah
Form HTML biasa tidak mengirim data input di emulator NativePHP (Android/iOS).

### Solusi

#### 1. Ubah Session Driver ke File
Di file `.env`, ubah:
```env
SESSION_DRIVER=file
```

Kemudian jalankan:
```bash
php artisan config:clear
php artisan cache:clear
```

#### 2. Pastikan Form Memiliki ID
Tambahkan `id` pada setiap input field:
```html
<input type="email" name="email" id="email" />
<input type="password" name="password" id="password" />
```

#### 3. Gunakan Livewire untuk Form Kompleks
Untuk form yang lebih kompleks, gunakan Livewire component dengan `wire:model`:
```html
<input type="text" wire:model="email" />
```

#### 4. Debug Form Submission
Tambahkan JavaScript untuk melihat apakah form tersubmit:
```javascript
document.getElementById('myForm').addEventListener('submit', function(e) {
    console.log('Form submitting...');
});
```

### Catatan Penting
- WebView di NativePHP kadang memiliki masalah dengan form HTML biasa
- Session driver `file` lebih reliable daripada `database` di environment native
- Livewire components bekerja lebih baik di emulator
