@props([
    'route' => '',
    'showLimit' => true,
    'limitOptions' => [5, 10, 25, 50, 100],
    'defaultLimit' => 5,
    'filters' => [],
    'showSearch' => true,
    'class' => 'd-flex flex-column flex-md-row mb-3 gap-3'
])

<div class="{{ $class }}">
    {{-- Filters Form --}}
    <form action="{{ $route }}" method="GET" class="d-flex flex-column flex-md-row gap-3">
        {{-- Preserve search parameter --}}
        @if(request('search'))
            <input type="hidden" name="search" value="{{ request('search') }}">
        @endif
        
        {{-- Limit selector --}}
        @if($showLimit)
        <div class="col-auto">
            <div class="d-flex align-items-center gap-2">
                <label for="limit" class="form-label mb-0">Tampilkan</label>
                <select id="limit" name="limit" class="form-select w-auto pe-5" onchange="this.form.submit()">
                    @foreach($limitOptions as $limit)
                        <option value="{{ $limit }}" {{ request('limit', $defaultLimit) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                    @endforeach
                </select>
                <span class="text-nowrap">data per halaman</span>
            </div>
        </div>
        @endif

        {{-- Dynamic filters --}}
        @foreach($filters as $filter)
            <div class="col-auto">
                @if($filter['type'] === 'select')
                    <select 
                        id="{{ $filter['name'] }}" 
                        name="{{ $filter['name'] }}" 
                        class="form-select {{ $filter['class'] ?? 'w-100 w-md-auto pe-5' }}" 
                        onchange="this.form.submit()"
                        style="min-width: 180px;"
                        @if(isset($filter['attributes']))
                            @foreach($filter['attributes'] as $attr => $value)
                                {{ $attr }}="{{ $value }}"
                            @endforeach
                        @endif
                    >
                        <option value="">{{ $filter['placeholder'] ?? 'Semua Data' }}</option>
                        @if(isset($filter['options']))
                            @foreach($filter['options'] as $option)
                                @if(is_array($option))
                                    @php
                                        // Handle different array formats
                                        $value = $option['value'] ?? $option['id'] ?? '';
                                        $label = $option['label'] ?? $option['name'] ?? ($filter['display_field'] ? ($option[$filter['display_field']] ?? '') : '');
                                    @endphp
                                    <option value="{{ $value }}" {{ request($filter['name']) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @else
                                    <option value="{{ $option->id }}" {{ request($filter['name']) == $option->id ? 'selected' : '' }}>
                                        {{ $option->{$filter['display_field']} }}
                                    </option>
                                @endif
                            @endforeach
                        @endif
                    </select>
                @endif

                @if($filter['type'] === 'date')
                    <input 
                        type="date" 
                        id="{{ $filter['name'] }}" 
                        name="{{ $filter['name'] }}" 
                        class="form-control {{ $filter['class'] ?? '' }}"
                        value="{{ request($filter['name']) }}"
                        onchange="this.form.submit()"
                        placeholder="{{ $filter['placeholder'] ?? '' }}"
                        style="min-width: 160px;"
                        @if(isset($filter['attributes']))
                            @foreach($filter['attributes'] as $attr => $value)
                                {{ $attr }}="{{ $value }}"
                            @endforeach
                        @endif
                    >
                @endif

                @if($filter['type'] === 'daterange')
                    <div class="d-flex gap-2" style="min-width: 320px;">
                        <input 
                            type="date" 
                            id="{{ $filter['name'] }}_start" 
                            name="{{ $filter['name'] }}_start" 
                            class="form-control {{ $filter['class'] ?? '' }}"
                            value="{{ request($filter['name'] . '_start') }}"
                            onchange="this.form.submit()"
                            placeholder="{{ $filter['placeholder_start'] ?? 'Dari tanggal' }}"
                        >
                        <input 
                            type="date" 
                            id="{{ $filter['name'] }}_end" 
                            name="{{ $filter['name'] }}_end" 
                            class="form-control {{ $filter['class'] ?? '' }}"
                            value="{{ request($filter['name'] . '_end') }}"
                            onchange="this.form.submit()"
                            placeholder="{{ $filter['placeholder_end'] ?? 'Sampai tanggal' }}"
                        >
                    </div>
                @endif

                @if($filter['type'] === 'text')
                    <input 
                        type="text" 
                        id="{{ $filter['name'] }}" 
                        name="{{ $filter['name'] }}" 
                        class="form-control {{ $filter['class'] ?? '' }}"
                        value="{{ request($filter['name']) }}"
                        placeholder="{{ $filter['placeholder'] ?? '' }}"
                        style="min-width: 180px;"
                        @if(isset($filter['attributes']))
                            @foreach($filter['attributes'] as $attr => $value)
                                {{ $attr }}="{{ $value }}"
                            @endforeach
                        @endif
                    >
                @endif

                @if($filter['type'] === 'number')
                    <input 
                        type="number" 
                        id="{{ $filter['name'] }}" 
                        name="{{ $filter['name'] }}" 
                        class="form-control {{ $filter['class'] ?? '' }}"
                        value="{{ request($filter['name']) }}"
                        placeholder="{{ $filter['placeholder'] ?? '' }}"
                        style="min-width: 120px;"
                        @if(isset($filter['attributes']))
                            @foreach($filter['attributes'] as $attr => $value)
                                {{ $attr }}="{{ $value }}"
                            @endforeach
                        @endif
                    >
                @endif
            </div>
        @endforeach
    </form>

    {{-- Search field using existing component --}}
    @if($showSearch)
        <x-search-form-data :route="$route" />
    @endif
</div>
