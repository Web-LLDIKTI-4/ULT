# Simple Export Usage Guide - Dedicated Export Route

## Quick Setup (2 minutes)

### 1. Add Export Button Component
```blade
<x-export-button 
    tableId="yourTableId" 
    exportUrl="{{ route('your-module.export') }}"
    :mappingData="[
        'keyName1' => [
            'collection' => $your_data_collection,
            'keyField' => 'id',           // Field untuk ID/value
            'nameField' => 'name',        // Field untuk display name
            'paramName' => 'your_param'   // Parameter backend
        ]
    ]" 
/>
```

### 2. Add Export Route
```php
// In routes/web.php
Route::get('your-module/export', [YourController::class, 'export'])->name('your-module.export');
```

### 3. Add Export Method to Controller
```php
// In your controller
public function export(\Illuminate\Http\Request $request)
{
    try {
        $filters = $request->only(['your_param','another_param','query']);
        $filename = 'your_module_' . date('Y-m-d-His') . '.xlsx';
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new YourExport(auth()->user(), $filters),
            $filename
        );
        
    } catch (\Exception $e) {
        \Log::error('Export error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Export gagal: ' . $e->getMessage());
    }
}
```
```

## Complete Example (Pengaduan Module)

### Route:
```php
Route::get('pengaduan/export', [\App\Http\Controllers\PengaduanController::class, 'export'])->name('pengaduan.export');
```

### View Implementation:
```blade
@if (auth()->user()->roleid === 3 || auth()->user()->roleid === 1 || auth()->user()->roleid === 5)
    <x-export-button 
        tableId="pengaduanTable" 
        exportUrl="{{ route('pengaduan.export') }}"
        :mappingData="[
            'platform' => [
                'collection' => $platform_pengaduan,
                'keyField' => 'id',
                'nameField' => 'nama_platform',
                'paramName' => 'platformid'
            ],
            'status' => [
                'collection' => $status_pengaduan,
                'keyField' => 'id', 
                'nameField' => 'nama_status_pengaduan',
                'paramName' => 'statuspengaduanid'
            ]
        ]" 
    />
@endif
```

### Controller Method:
```php
public function export(\Illuminate\Http\Request $request)
{
    try {
        $filters = $request->only(['platformid','statuspengaduanid','statustindaklanjutid','query']);
        $filename = 'pengaduan_' . date('Y-m-d-His') . '.xlsx';
        
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\PengaduanExport(auth()->user(), $filters),
            $filename
        );
        
    } catch (\Exception $e) {
        \Log::error('Export pengaduan error: ' . $e->getMessage());
        return redirect()->back()->with('error', 'Export gagal: ' . $e->getMessage());
    }
}
```

### More Examples (Other Modules):

#### Panduan Module:
```blade
<x-export-button 
    tableId="panduanTable" 
    :mappingData="[
        'category' => [
            'collection' => $categories,
            'keyField' => 'id',
            'nameField' => 'name',
            'paramName' => 'categoryid'
        ],
        'type' => [
            'collection' => $types,
            'keyField' => 'id',
            'nameField' => 'type_name',
            'paramName' => 'typeid'
        ]
    ]" 
/>
```

#### Layanan ULT Module:
```blade
<x-export-button 
    tableId="layananTable" 
    :mappingData="[
        'jenis' => [
            'collection' => $jenis_layanan,
            'keyField' => 'id',
            'nameField' => 'nama_jenis',
            'paramName' => 'jenisid'
        ],
        'klasifikasi' => [
            'collection' => $klasifikasi_layanan,
            'keyField' => 'id',
            'nameField' => 'nama_klasifikasi',
            'paramName' => 'klasifikasiid'
        ]
    ]" 
/>
```

#### Simple Module (No Filter Mapping):
```blade
<x-export-button tableId="simpleTable" />
```

## What Export Types Do:

### Export All Data
- Downloads all data using your existing export class
- No filters applied
- URL: `yourmodule?export=1`

### Export Current Data
- Downloads filtered data based on current search/filters
- Uses DataTable filters and search with dynamic parameter mapping
- URL: `yourmodule?export=1&query=search&your_param=1&another_param=2`

## Component Props:

- `tableId` (required): ID of your DataTable
- `mappingData` (optional): Array of filter mappings with structure:
  ```php
  'keyName' => [
      'collection' => $data_collection,  // Laravel Collection
      'keyField' => 'id',               // Field for ID/value
      'nameField' => 'name',            // Field for display name  
      'paramName' => 'backend_param'    // Backend parameter name
  ]
  ```

## Files needed:
- ✅ `resources/views/components/export-button.blade.php` (flexible component)
- ✅ `public/js/simple-export-manager.js` (dynamic JavaScript)
- ✅ Your existing Export class (e.g., `PengaduanExport.php`)

## Benefits of Flexible Mapping:

✅ **Reusable for any module** - No hardcoded field names  
✅ **Dynamic parameter mapping** - Automatically maps display names to IDs  
✅ **Multiple filter support** - Add as many filter mappings as needed  
✅ **Backward compatible** - Works without mappingData for simple tables  
✅ **Easy configuration** - Just define the mapping structure  
✅ **Simple and clean** - Only essential export features
