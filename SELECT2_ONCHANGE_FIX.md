# 🔧 Fix Select2 onChange Event Handler - SOLVED

## ❌ **Masalah yang Ditemukan:**
```
Form select dengan class "select2-single" → onchange JavaScript tidak berjalan ketika menggunakan Select2
```

## 🔍 **Root Cause Analysis:**

### **Mengapa Event Change Native Tidak Berjalan?**
1. **Select2 menggantikan element select asli** dengan widget custom
2. **Event `change` native** tidak terpicu oleh Select2 interaction
3. **Select2 menggunakan custom events** seperti `select2:select`, `select2:clear`

### **Sebelum (❌ Tidak Berfungsi):**
```javascript
// Hanya menggunakan native event - tidak berfungsi untuk Select2
jenisLayananSelect.addEventListener('change', function() {
    console.log('Jenis layanan changed'); // Tidak akan terpanggil
});
```

## ✅ **Solusi yang Diterapkan:**

### **1. Dual Event Handler Approach:**
```javascript
// Native event untuk fallback (jika tidak menggunakan Select2)
jenisLayananSelect.addEventListener('change', function() {
    handleJenisLayananChange(this.value);
});

// Select2 event (lebih reliable untuk Select2 elements)
$(jenisLayananSelect).on('select2:select select2:clear change', function(e) {
    const value = $(this).val();
    handleJenisLayananChange(value);
});
```

### **2. Extracted Handler Functions:**
```javascript
function handleJenisLayananChange(value) {
    console.log('Jenis layanan changed to:', value);
    if (pengaduanWrapper) {
        if (value === '1') {
            pengaduanWrapper.classList.remove('d-none');
        } else {
            pengaduanWrapper.classList.add('d-none');
            resetFields(pengaduanWrapper);
        }
    }
}

function handleStatusPengaduanChange(value) {
    console.log('Status pengaduan changed to:', value);
    const penyelesaianSection = document.getElementById('penyelesaian-pengaduan-section');
    const checkboxDiv = document.getElementById('checkbox_sertakan_file_penyelesaian_div');
    
    if (value === '2') { // Status "Selesai"
        if (penyelesaianSection) penyelesaianSection.classList.remove('d-none');
        if (checkboxDiv) checkboxDiv.classList.remove('d-none');
    } else {
        if (penyelesaianSection) penyelesaianSection.classList.add('d-none');
        if (checkboxDiv) checkboxDiv.classList.add('d-none');
        // Reset fields
    }
}
```

### **3. Added select2-single Class to Missing Selects:**
```html
<!-- ❌ SEBELUM -->
<select class="form-select @error('statustindaklanjutid') is-invalid @enderror" 
        id="statustindaklanjutid" name="statustindaklanjutid">

<!-- ✅ SEKARANG -->
<select class="form-select select2-single @error('statustindaklanjutid') is-invalid @enderror" 
        id="statustindaklanjutid" name="statustindaklanjutid">

<!-- ✅ JUGA UNTUK status pengaduan -->
<select class="form-select select2-single @error('statuspengaduanid') is-invalid @enderror" 
        id="statuspengaduanid" name="statuspengaduanid">
```

### **4. Proper Initialization Order:**
```javascript
// 1. FIRST: Initialize Select2
$('.select2-single').select2({
    theme: 'bootstrap-5',
    width: '100%',
    // ... config
});

// 2. THEN: Bind events (after Select2 is initialized)
$(jenisLayananSelect).on('select2:select select2:clear change', function(e) {
    // Event handler
});
```

## 📋 **Select2 Events yang Tersedia:**

### **Essential Events:**
```javascript
// User memilih option
$('#select').on('select2:select', function (e) {
    const data = e.params.data;
    console.log('Selected:', data.id, data.text);
});

// User clear selection
$('#select').on('select2:clear', function (e) {
    console.log('Selection cleared');
});

// Value berubah (general)
$('#select').on('change', function (e) {
    console.log('Value changed to:', $(this).val());
});

// Dropdown dibuka
$('#select').on('select2:open', function (e) {
    console.log('Dropdown opened');
});

// Dropdown ditutup
$('#select').on('select2:close', function (e) {
    console.log('Dropdown closed');
});
```

## ✅ **Status: FIXED**

### **🎯 Hasil Perbaikan:**
- ✅ **Jenis Layanan select** → onChange berfungsi normal
- ✅ **Status Pengaduan select** → onChange berfungsi normal
- ✅ **Status Tindak Lanjut select** → Select2 applied dan responsive
- ✅ **Kategori Tamu select** → Select2 applied dan responsive
- ✅ **Conditional display logic** berfungsi sempurna
- ✅ **Dual event approach** ensures compatibility

### **🚀 Benefits:**
1. **Backward Compatible** → Bekerja dengan dan tanpa Select2
2. **Debug Friendly** → Console logs untuk troubleshooting
3. **Extracted Functions** → Reusable dan maintainable
4. **Proper Event Binding** → Reliable event handling

### **🎮 Testing:**
- ✅ Pilih "Pengaduan" → Section pengaduan muncul
- ✅ Pilih "Konsultasi" → Section pengaduan hilang
- ✅ Status "Selesai" → Section penyelesaian muncul
- ✅ Status lain → Section penyelesaian hilang
- ✅ Clear selection → Form reset dengan benar

**Select2 onChange events sekarang berfungsi dengan sempurna!** 🎉
