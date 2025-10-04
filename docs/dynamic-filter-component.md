# Dynamic Filter Component Documentation

## Basic Usage

```blade
<x-dynamic-filter 
    :route="route('your.index')"
    :filters="$filters_array"
/>
```

## Component Props

| Prop | Type | Default | Description |
|------|------|---------|-------------|
| `route` | string | required | The route for form submission |
| `showLimit` | boolean | true | Show/hide limit selector |
| `limitOptions` | array | [5,10,25,50,100] | Available limit options |
| `defaultLimit` | integer | 5 | Default limit value |
| `filters` | array | [] | Array of filter configurations |
| `showSearch` | boolean | true | Show/hide search field |
| `searchPlaceholder` | string | 'Cari data...' | Search input placeholder |
| `class` | string | 'd-flex flex-column flex-md-row mb-3 gap-3' | Form CSS classes |

## Filter Types

### 1. Select Filter
```blade
[
    'type' => 'select',
    'name' => 'category_id',
    'placeholder' => 'Semua Kategori',
    'options' => $categories, // Collection or array
    'display_field' => 'name', // Field to display from collection
    'class' => 'w-100 pe-5',
    'attributes' => ['data-custom' => 'value'] // Optional HTML attributes
]
```

### 2. Date Filter
```blade
[
    'type' => 'date',
    'name' => 'created_date',
    'placeholder' => 'Pilih tanggal',
    'class' => 'w-100'
]
```

### 3. Date Range Filter
```blade
[
    'type' => 'daterange',
    'name' => 'period',
    'placeholder_start' => 'Dari tanggal',
    'placeholder_end' => 'Sampai tanggal',
    'class' => 'w-100'
]
```

### 4. Text Filter
```blade
[
    'type' => 'text',
    'name' => 'reference_number',
    'placeholder' => 'Nomor referensi',
    'class' => 'w-100'
]
```

### 5. Number Filter
```blade
[
    'type' => 'number',
    'name' => 'amount',
    'placeholder' => 'Jumlah',
    'class' => 'w-100',
    'attributes' => ['min' => '0', 'max' => '1000']
]
```

## Complete Example

```blade
<x-dynamic-filter 
    :route="route('layanan.index')"
    :showLimit="true"
    :limitOptions="[10, 25, 50, 100]"
    :defaultLimit="10"
    :filters="[
        [
            'type' => 'select',
            'name' => 'jenis_layanan_id',
            'placeholder' => 'Semua Jenis Layanan',
            'options' => $jenis_layanan,
            'display_field' => 'nama_layanan'
        ],
        [
            'type' => 'select',
            'name' => 'status',
            'placeholder' => 'Semua Status',
            'options' => [
                ['value' => 'active', 'label' => 'Aktif'],
                ['value' => 'inactive', 'label' => 'Tidak Aktif']
            ]
        ],
        [
            'type' => 'daterange',
            'name' => 'created',
            'placeholder_start' => 'Dari tanggal',
            'placeholder_end' => 'Sampai tanggal'
        ]
    ]"
    searchPlaceholder="Cari nama, kode, atau keterangan..."
/>
```

## Controller Integration

```php
public function index(Request $request)
{
    $query = YourModel::query();
    
    // Handle filters
    if ($request->filled('jenis_layanan_id')) {
        $query->where('jenis_layanan_id', $request->jenis_layanan_id);
    }
    
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    
    // Handle date range
    if ($request->filled('created_start')) {
        $query->whereDate('created_at', '>=', $request->created_start);
    }
    
    if ($request->filled('created_end')) {
        $query->whereDate('created_at', '<=', $request->created_end);
    }
    
    // Handle search
    if ($request->filled('search')) {
        $query->where(function($q) use ($request) {
            $q->where('name', 'like', "%{$request->search}%")
              ->orWhere('code', 'like', "%{$request->search}%")
              ->orWhere('description', 'like', "%{$request->search}%");
        });
    }
    
    // Handle limit
    $limit = $request->get('limit', 10);
    $data = $query->paginate($limit);
    
    return view('your.index', compact('data'));
}
```

## Features

- ✅ Preserves all query parameters during pagination
- ✅ Auto-submit on filter changes
- ✅ Reset filter button (appears when filters are active)
- ✅ Responsive design
- ✅ Multiple filter types support
- ✅ Customizable styling and attributes
- ✅ Works with Laravel pagination
- ✅ Collection and array support for options
- ✅ Bootstrap styling integration
