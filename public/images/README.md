# Logo untuk Printer Thermal

## Cara Menggunakan Logo pada Struk Antrian

### Prioritas Pencarian Logo:

1. **Logo dari Settings** (Prioritas Tertinggi):
   - Upload logo melalui halaman Settings admin
   - Logo disimpan di `public/storage/` 
   - Akan digunakan jika ada setting dan logo tersedia

2. **Logo Custom** (Prioritas Menengah):
   - Jika ada setting tapi tidak ada logo upload
   - Sistem akan mencari di `public/images/`:
     - `logo.png` (prioritas utama)
     - `logo.jpg` (alternatif)
     - `logo.gif` (alternatif)

3. **Logo Default** (Prioritas Terendah):
   - Jika tidak ada setting sama sekali (setting null)
   - Sistem akan mencari di `public/images/default/`:
     - `logo.png` (prioritas utama)
     - `logo.jpg` (alternatif)
     - `logo.gif` (alternatif)

### Struktur Direktori:

```
public/
├── storage/           # Logo upload via settings
│   └── logos/
├── images/            # Logo custom (ketika ada setting)
│   ├── logo.png
│   ├── logo.jpg
│   └── logo.gif
└── images/default/    # Logo default (ketika setting null)
    ├── logo.png
    ├── logo.jpg
    └── logo.gif
```

## Rekomendasi Format Logo

- **Format**: PNG (dengan background transparan), JPG, atau GIF
- **Ukuran**: Maksimal lebar 200px (akan otomatis diresize)
- **Rasio**: Persegi atau landscape (hindari portrait yang terlalu tinggi)
- **Resolusi**: 72-150 DPI sudah cukup untuk printer thermal
- **Warna**: Hitam putih atau grayscale untuk hasil terbaik

## Contoh Logo yang Baik

- Logo instansi dalam format PNG transparan
- Ukuran sekitar 150x100px atau 200x150px
- Kontras yang jelas (hitam pada background putih)

## Troubleshooting

Jika logo tidak muncul:
1. Pastikan file ada di `public/storage/` (untuk upload via settings) atau `public/images/logo.png`
2. Pastikan format file didukung (PNG, JPG, GIF)
3. Pastikan ukuran file tidak terlalu besar (&lt; 1MB)
4. Cek log error untuk detail masalah

Jika logo terlalu besar atau kecil:
- Sistem akan otomatis resize logo ke lebar maksimal 200px
- Untuk hasil optimal, siapkan logo dengan lebar 150-200px
