# Modal Signature Component - Usage Guide

Component blade untuk modal tanda tangan yang reusable dan mudah digunakan.

## 📁 File Locations

-   **Component**: `resources/views/components/modal-signature.blade.php`
-   **JavaScript Handler**: `public/js/signature-pad-handler.js`
-   **CDN Library**: SignaturePad v4.1.7

---

## 🚀 Quick Start

### 1. Load Required Libraries (di blade file)

```blade
{{-- Load SignaturePad Library --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>

{{-- Load Signature Pad Handler (Reusable) --}}
<script src="{{ asset('js/signature-pad-handler.js') }}"></script>
```

### 2. Gunakan Component

```blade
<x-modal-signature
    id="signatureModal123"
    :itemId="$item->id"
    title="Tanda Tangan Dokumen"
    :action="route('documents.sign', $item->id)"
/>
```

---

## 📝 Props Component

| Prop           | Type       | Default                   | Required | Description                         |
| -------------- | ---------- | ------------------------- | -------- | ----------------------------------- |
| `id`           | string     | -                         | ✅       | ID unik untuk modal                 |
| `itemId`       | string/int | -                         | ✅       | ID item untuk unique identification |
| `action`       | string     | '#'                       | ✅       | Route untuk form action             |
| `title`        | string     | 'Tanda Tangan'            | ❌       | Judul modal                         |
| `label`        | string     | 'Tanda Tangan'            | ❌       | Label input                         |
| `description`  | string     | 'Silakan tanda tangan...' | ❌       | Deskripsi di bawah label            |
| `method`       | string     | 'PUT'                     | ❌       | Method HTTP (PUT/POST)              |
| `inputName`    | string     | 'tanda_tangan_pegawai'    | ❌       | Nama input field                    |
| `canvasHeight` | string     | '250px'                   | ❌       | Tinggi canvas                       |
| `submitText`   | string     | 'Simpan'                  | ❌       | Text tombol submit                  |
| `cancelText`   | string     | 'Batal'                   | ❌       | Text tombol cancel                  |
| `clearText`    | string     | 'Tanda Tangan Ulang'      | ❌       | Text tombol clear                   |
| `required`     | boolean    | true                      | ❌       | Apakah signature wajib?             |
| `backdrop`     | string     | 'static'                  | ❌       | Modal backdrop behavior             |

---

## 💡 Contoh Penggunaan

### Basic Usage

```blade
<x-modal-signature
    id="signModal{{ $item->id }}"
    :itemId="$item->id"
    :action="route('documents.sign', $item->id)"
/>
```

### Full Customization

```blade
<x-modal-signature
    id="persetujuanModal{{ $data->id }}"
    :itemId="$data->id"
    title="Tanda Tangan Persetujuan"
    label="Tanda Tangan Pimpinan"
    description="Tanda tangan sebagai persetujuan resmi dokumen ini"
    :action="route('approvals.sign', $data->id)"
    method="POST"
    inputName="signature_approval"
    canvasHeight="300px"
    submitText="Setujui"
    cancelText="Tolak"
    clearText="Hapus Tanda Tangan"
    :required="true"
    backdrop="static"
/>
```

### Dengan Hidden Fields Tambahan

```blade
<x-modal-signature
    id="signModal{{ $item->id }}"
    :itemId="$item->id"
    :action="route('documents.sign', $item->id)"
>
    {{-- Slot untuk hidden fields tambahan --}}
    <input type="hidden" name="document_type" value="kontrak">
    <input type="hidden" name="department_id" value="{{ auth()->user()->department_id }}">
</x-modal-signature>
```

---

## 🎯 Trigger Modal dari Button

```blade
<button
    type="button"
    class="btn btn-primary"
    data-bs-toggle="modal"
    data-bs-target="#signModal{{ $item->id }}"
>
    <i class="ti ti-signature"></i> Tanda Tangan
</button>
```

---

## 🔧 JavaScript Handler Features

Handler otomatis menangani:

-   ✅ Inisialisasi signature pad saat modal dibuka
-   ✅ Resize canvas responsif
-   ✅ Clear signature
-   ✅ Auto-clear saat modal ditutup
-   ✅ Validasi signature sebelum submit
-   ✅ Support multiple signature pads di satu halaman
-   ✅ Touch support untuk mobile devices

---

## 🎨 Contoh Implementasi Lengkap

### Blade View (index.blade.php)

```blade
<x-app>
    <x-slot:title>Data Persetujuan</x-slot:title>

    <div class="card p-3">
        <table class="table">
            @foreach($documents as $doc)
                <tr>
                    <td>{{ $doc->title }}</td>
                    <td>
                        <button
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#signModal{{ $doc->id }}"
                        >
                            Tanda Tangan
                        </button>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>

    {{-- Modals diluar tabel --}}
    @foreach($documents as $doc)
        <x-modal-signature
            id="signModal{{ $doc->id }}"
            :itemId="$doc->id"
            title="Tanda Tangan Dokumen"
            :action="route('documents.sign', $doc->id)"
        />
    @endforeach

    {{-- Load Libraries --}}
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
    <script src="{{ asset('js/signature-pad-handler.js') }}"></script>
</x-app>
```

### Controller

```php
public function updateSignature(Request $request, string $id): RedirectResponse
{
    $request->validate([
        'tanda_tangan_pegawai' => 'required',
    ]);

    $document = Document::findOrFail($id);
    $document->update([
        'signature' => $request->tanda_tangan_pegawai,
        'signed_at' => now(),
        'signed_by' => auth()->id(),
    ]);

    return back()->with('success', 'Dokumen berhasil ditandatangani.');
}
```

---

## 📱 Responsive & Mobile Support

Component ini sudah **fully responsive** dan mendukung:

-   Desktop (mouse drawing)
-   Tablet (touch drawing)
-   Mobile (touch drawing)
-   Auto-resize saat orientasi berubah

---

## ⚠️ Important Notes

1. **Modal harus di luar `<table>`** untuk menghindari masalah dengan DataTables responsive
2. **ID modal harus unique** per item
3. **SignaturePad library harus di-load** sebelum signature-pad-handler.js
4. **Canvas ID** menggunakan pattern: `tanda-tangan-pad-{itemId}`
5. **Input ID** menggunakan pattern: `{inputName}_{itemId}`

---

## 🐛 Troubleshooting

### Modal tidak muncul di mobile/tablet

**Solusi**: Pastikan modal di luar struktur tabel

```blade
{{-- ❌ SALAH - Modal di dalam td --}}
<td>
    <x-modal-signature ... />
</td>

{{-- ✅ BENAR - Modal di luar tabel --}}
</table>
@foreach($items as $item)
    <x-modal-signature ... />
@endforeach
```

### Canvas tidak bisa digambar

**Solusi**: Pastikan library SignaturePad sudah ter-load

```blade
{{-- Harus ada sebelum signature-pad-handler.js --}}
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script src="{{ asset('js/signature-pad-handler.js') }}"></script>
```

### Signature tidak tersimpan

**Solusi**: Cek console browser untuk error, pastikan:

-   Input name sesuai dengan yang di-expect controller
-   Form action route sudah benar
-   Validasi controller sesuai

---

## 📦 Files Structure

```
project/
├── resources/views/components/
│   └── modal-signature.blade.php          # Component modal
├── public/js/
│   └── signature-pad-handler.js           # JavaScript handler
└── resources/views/
    └── your-page/
        └── index.blade.php                # Implementation
```

---

## 🎓 Best Practices

1. **Gunakan itemId yang unique** untuk setiap modal
2. **Tempatkan modal di luar tabel** untuk responsive support
3. **Load library di footer** untuk performa lebih baik
4. **Validasi di controller** untuk keamanan
5. **Gunakan backdrop="static"** untuk mencegah accidental close

---

Created with ❤️ for reusable signature functionality
