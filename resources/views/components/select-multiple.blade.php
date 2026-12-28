@props([
    'name' => '',
    'id' => '',
    'label' => '',
    'note' => '',
    'placeholder' => 'Pilih data...',
    'options' => [],
    'selected' => [],
    'disabled' => false,
    'required' => false,
    'searchable' => true,
    'clearable' => true,
    'class' => '',
    'labelClass' => 'form-label',
    'wrapperClass' => 'col',
    'themeColor' => '#0d6efd' // Default Bootstrap primary color
])

@php
    $componentId = $id ?: 'multi-select-' . uniqid();
    $selectedValues = is_array($selected) ? $selected : (is_string($selected) ? explode(',', $selected) : []);
    $hasError = $errors->has($name) || $errors->has($name . '.*');
    $errorMessage = $errors->first($name) ?: $errors->first($name . '.*');
@endphp

<div class="{{ $wrapperClass }}">
    @if($label)
        <label class="{{ $labelClass }}">
            {{ $label }}
            @if($required)
                <span class="text-danger">*</span>
            @endif
        </label>
    @endif
    @if($note)
        <small class="text-muted d-block mb-1">
            <i class="ti ti-info-circle me-1"></i>{{ $note }}
        </small>
    @endif
    
    <div class="multi-select-dropdown {{ $class }}" id="{{ $componentId }}" 
         data-name="{{ $name }}"
         data-placeholder="{{ $placeholder }}"
         data-disabled="{{ $disabled ? 'true' : 'false' }}"
         data-required="{{ $required ? 'true' : 'false' }}"
         data-searchable="{{ $searchable ? 'true' : 'false' }}"
         data-clearable="{{ $clearable ? 'true' : 'false' }}"
         data-theme-color="{{ $themeColor }}">
        
        <div class="multi-select-toggle {{ $hasError ? 'is-invalid' : '' }}"
            tabindex="{{ $disabled ? '-1' : '0' }}">
            <div class="multi-select-selected-items" id="{{ $componentId }}_selected">
                <span class="multi-select-placeholder">{{ $placeholder }}</span>
            </div>
            <span class="multi-select-arrow"></span>
        </div>
        
        <div class="multi-select-dropdown-menu">
            @if($searchable)
            <div class="multi-select-search">
                <input type="text" placeholder="Cari..." id="{{ $componentId }}_search">
            </div>
            @endif
            
            <div class="multi-select-options p-3" id="{{ $componentId }}_options">
                @foreach($options as $option)
                    @php
                        $value = is_array($option) ? $option['id'] : $option->id;
                        $text = is_array($option) ? $option['text'] : $option->text;
                        $isSelected = in_array($value, $selectedValues);
                        // Opsi boleh punya "group"; judulnya tampil saat grup berganti
                        $group = data_get($option, 'group');
                        // "warna" opsional membedakan opsi dan badge-nya, mis. "oranye"
                        $warna = data_get($option, 'warna') ? 'multi-select-' . data_get($option, 'warna') : '';
                        $isNewGroup = $group && $group !== ($lastGroup ?? null);
                        $lastGroup = $group;
                    @endphp
                    @if($isNewGroup)
                        <div class="multi-select-group" data-group="{{ $group }}">{{ $group }}</div>
                    @endif
                    <button type="button" class="multi-select-option {{ $warna }} {{ $isSelected ? 'selected' : '' }}"
                        data-warna="{{ $warna }}"
                        data-value="{{ $value }}"
                        data-group="{{ $group }}"
                        data-text="{{ $text }}">
                        <span class="multi-select-option-text">{{ $text }}</span>
                        <span class="multi-select-option-check">✓</span>
                    </button>
                @endforeach
                
                <div class="multi-select-no-results" style="display: none;">
                    Tidak ada hasil ditemukan
                </div>
            </div>
        </div>
    </div>

    {{-- Hidden inputs for selected values --}}
    <div id="{{ $componentId }}_hidden"></div>

    @if($hasError)
        <div class="invalid-feedback d-block" data-server-error>{{ $errorMessage }}</div>
    @endif
</div>

<style>
.multi-select-dropdown {
    position: relative;
    width: 100%;
    --theme-color: {{ $themeColor }};
    --theme-color-rgb: {{ implode(', ', sscanf($themeColor, '#%02x%02x%02x')) }};
}

.multi-select-oranye {
    --theme-color: #c2410c;
    --theme-color-rgb: 249, 115, 22;
}

.multi-select-toggle {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 42px;
    padding: 8px 15px;
    border: 1px solid #e0e6eb;
    border-radius: 8px;
    background-color: #fff;
    cursor: pointer;
    transition: all 0.2s ease;
}

.multi-select-toggle:hover {
    border-color: #c0c4c7;
}

.multi-select-toggle:focus {
    outline: none;
    border-color: var(--theme-color);
    box-shadow: 0 0 0 0.2rem rgba(var(--theme-color-rgb), 0.25);
}

.multi-select-toggle.is-invalid {
    border-color: #dc3545;
}

.multi-select-toggle.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.multi-select-selected-items {
    flex: 1;
    display: flex;
    flex-wrap: wrap;
    gap: 5px;
    min-height: 24px;
    align-items: center;
}

.multi-select-placeholder {
    color: #6c757d;
    font-size: 16px;
}

.multi-select-item {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    background-color: rgba(var(--theme-color-rgb), 0.1);
    border: 1px solid rgba(var(--theme-color-rgb), 0.3);
    border-radius: 4px;
    font-size: 14px;
    color: var(--theme-color);
    gap: 5px;
}

.multi-select-item-remove {
    background: none;
    border: none;
    color: rgba(var(--theme-color-rgb), 0.7);
    cursor: pointer;
    font-size: 16px;
    line-height: 1;
    padding: 0;
    margin-left: 4px;
    transition: color 0.2s ease;
}

.multi-select-item-remove:hover {
    color: #dc3545;
}

.multi-select-dropdown-menu {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: #fff;
    border: 1px solid #e0e6eb;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    z-index: 1056;
    max-height: 300px;
    margin-top: 2px;
    display: none;
}

.multi-select-dropdown.open .multi-select-dropdown-menu {
    display: block;
}

.multi-select-search {
    padding: 12px 16px;
    border-bottom: 1px solid #f1f3f4;
}

.multi-select-search input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #e0e6eb;
    border-radius: 6px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.multi-select-search input:focus {
    border-color: var(--theme-color);
    box-shadow: 0 0 0 0.2rem rgba(var(--theme-color-rgb), 0.25);
}

.multi-select-options {
    max-height: 200px;
    overflow-y: auto;
    padding: 8px 0;
}

.multi-select-group {
    padding: 8px 16px 4px;
    font-size: 12px;
    font-weight: 700;
    color: #6c757d;
    border-bottom: 1px solid #e0e6eb;
}

.multi-select-option {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 8px 16px;
    border: none;
    background: none;
    text-align: left;
    cursor: pointer;
    transition: background-color 0.2s ease;
}

.multi-select-option:hover {
    background-color: #f8f9fa;
}

.multi-select-option.selected {
    background-color: rgba(var(--theme-color-rgb), 0.1);
    color: var(--theme-color);
}

.multi-select-option-text {
    flex: 1;
    font-size: 14px;
}

.multi-select-option-check {
    font-size: 14px;
    opacity: 0;
    transition: opacity 0.2s ease;
    color: var(--theme-color);
}

.multi-select-option.selected .multi-select-option-check {
    opacity: 1;
}

.multi-select-no-results {
    text-align: center;
    padding: 16px;
    color: #6c757d;
    font-size: 14px;
}

/* Disabled state */
.multi-select-dropdown[data-disabled="true"] .multi-select-toggle {
    background-color: #f8f9fa;
    cursor: not-allowed;
    opacity: 0.6;
}

.multi-select-dropdown[data-disabled="true"] .multi-select-toggle:hover {
    border-color: #e0e6eb;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all multi-select components
    document.querySelectorAll('.multi-select-dropdown').forEach(function(dropdown) {
        initMultiSelect(dropdown);
    });
});

function initMultiSelect(dropdown) {
    const componentId = dropdown.id;
    const toggle = dropdown.querySelector('.multi-select-toggle');
    const selectedItemsContainer = dropdown.querySelector(`#${componentId}_selected`);
    const searchInput = dropdown.querySelector(`#${componentId}_search`);
    const optionsContainer = dropdown.querySelector(`#${componentId}_options`);
    const hiddenInputsContainer = document.querySelector(`#${componentId}_hidden`);
    
    const config = {
        name: dropdown.dataset.name,
        placeholder: dropdown.dataset.placeholder,
        disabled: dropdown.dataset.disabled === 'true',
        required: dropdown.dataset.required === 'true',
        searchable: dropdown.dataset.searchable === 'true',
        clearable: dropdown.dataset.clearable === 'true',
        themeColor: dropdown.dataset.themeColor || '#0d6efd'
    };
    
    let selectedValues = [];
    let isOpen = false;
    
    // Apply theme color CSS variables
    function applyThemeColor() {
        const themeColor = config.themeColor;
        if (themeColor && themeColor !== '#0d6efd') {
            // Convert hex to RGB
            const hex = themeColor.replace('#', '');
            const r = parseInt(hex.substr(0, 2), 16);
            const g = parseInt(hex.substr(2, 2), 16);
            const b = parseInt(hex.substr(4, 2), 16);
            
            dropdown.style.setProperty('--theme-color', themeColor);
            dropdown.style.setProperty('--theme-color-rgb', `${r}, ${g}, ${b}`);
        }
    }
    
    // Apply theme color on initialization
    applyThemeColor();
    
    // Initialize from old values if available
    const oldValues = @json(old());
    const fieldName = config.name.replace('[]', '');
    if (oldValues && oldValues[fieldName] && oldValues[fieldName].length > 0) {
        oldValues[fieldName].forEach(value => {
            const option = optionsContainer.querySelector(`[data-value="${value}"]`);
            if (option) {
                selectOption(value, option.dataset.text);
            }
        });
    } else {
        // Initialize from pre-selected options
        optionsContainer.querySelectorAll('.multi-select-option.selected').forEach(option => {
            selectOption(option.dataset.value, option.dataset.text);
        });
    }
    
    function selectOption(value, text) {
        if (!selectedValues.includes(value)) {
            selectedValues.push(value);
            updateDisplay();
            updateHiddenInputs();
            updateOptionsState();
        }
    }
    
    function deselectOption(value) {
        selectedValues = selectedValues.filter(v => v !== value);
        updateDisplay();
        updateHiddenInputs();
        updateOptionsState();
    }
    
    function updateDisplay() {
        selectedItemsContainer.innerHTML = '';
        
        if (selectedValues.length === 0) {
            const placeholder = document.createElement('span');
            placeholder.className = 'multi-select-placeholder';
            placeholder.textContent = config.placeholder;
            selectedItemsContainer.appendChild(placeholder);
        } else {
            selectedValues.forEach(value => {
                const option = optionsContainer.querySelector(`[data-value="${value}"]`);
                if (option) {
                    const item = document.createElement('span');
                    item.className = `multi-select-item ${option.dataset.warna}`;
                    item.innerHTML = `
                        <span></span>
                        ${config.clearable ? `<button type="button" class="multi-select-item-remove" data-value="${value}">×</button>` : ''}
                    `;
                    item.querySelector('span').textContent = option.dataset.text;
                    selectedItemsContainer.appendChild(item);
                }
            });
        }
        
        // Add event listeners for remove buttons
        if (config.clearable) {
            selectedItemsContainer.querySelectorAll('.multi-select-item-remove').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    deselectOption(btn.dataset.value);
                });
            });
        }
    }
    
    function updateHiddenInputs() {
        hiddenInputsContainer.innerHTML = '';
        selectedValues.forEach(value => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = config.name + (config.name.endsWith('[]') ? '' : '[]');
            input.value = value;
            hiddenInputsContainer.appendChild(input);
        });
    }
    
    function updateOptionsState() {
        optionsContainer.querySelectorAll('.multi-select-option').forEach(option => {
            const value = option.dataset.value;
            if (selectedValues.includes(value)) {
                option.classList.add('selected');
            } else {
                option.classList.remove('selected');
            }
        });
    }
    
    function toggleDropdown() {
        if (config.disabled) return;
        
        isOpen = !isOpen;
        dropdown.classList.toggle('open', isOpen);
        
        if (isOpen) {
            // Close other dropdowns
            document.querySelectorAll('.multi-select-dropdown.open').forEach(other => {
                if (other !== dropdown) {
                    other.classList.remove('open');
                }
            });
            
            if (searchInput && config.searchable) {
                searchInput.focus();
                searchInput.value = '';
                filterOptions('');
            }
        }
    }
    
    function closeDropdown() {
        isOpen = false;
        dropdown.classList.remove('open');
    }
    
    function filterOptions(searchTerm) {
        const options = optionsContainer.querySelectorAll('.multi-select-option');
        let hasVisibleOptions = false;
        
        options.forEach(option => {
            const text = option.dataset.text.toLowerCase();
            const matches = text.includes(searchTerm.toLowerCase());
            option.style.display = matches ? 'flex' : 'none';
            if (matches) hasVisibleOptions = true;
        });
        
        // Sembunyikan judul grup yang tidak punya opsi cocok
        optionsContainer.querySelectorAll('.multi-select-group').forEach(header => {
            const adaCocok = [...options].some(o => o.dataset.group === header.dataset.group && o.style.display !== 'none');
            header.style.display = adaCocok ? '' : 'none';
        });
        
        // Show/hide no results message
        let noResultsMsg = optionsContainer.querySelector('.multi-select-no-results');
        if (!hasVisibleOptions && searchTerm) {
            if (noResultsMsg) {
                noResultsMsg.style.display = 'block';
            }
        } else if (noResultsMsg) {
            noResultsMsg.style.display = 'none';
        }
    }
    
    function clearValidationError() {
        toggle.classList.remove('is-invalid');
        const errorDiv = dropdown.parentElement.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.style.display = 'none';
        }
    }
    
    // Event listeners
    if (!config.disabled) {
        toggle.addEventListener('click', toggleDropdown);
        toggle.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleDropdown();
            }
        });
        
        if (searchInput && config.searchable) {
            searchInput.addEventListener('input', (e) => {
                filterOptions(e.target.value);
            });
            
            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeDropdown();
                    toggle.focus();
                }
                e.stopPropagation();
            });
        }
        
        optionsContainer.addEventListener('click', (e) => {
            const option = e.target.closest('.multi-select-option');
            if (option) {
                const value = option.dataset.value;
                const text = option.dataset.text;
                
                if (selectedValues.includes(value)) {
                    deselectOption(value);
                } else {
                    selectOption(value, text);
                }
            }
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', (e) => {
            if (!dropdown.contains(e.target)) {
                closeDropdown();
            }
        });
    }
    
    // Watch for changes in selected values to clear validation errors
    const observer = new MutationObserver(() => {
        if (selectedValues.length > 0) {
            clearValidationError();
        }
    });
    observer.observe(hiddenInputsContainer, {
        childList: true
    });
    
    // Initialize display
    updateDisplay();
    updateHiddenInputs();
    updateOptionsState();
}
</script>