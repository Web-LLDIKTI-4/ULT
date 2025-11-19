{{-- 
    DataTable Component - Refactored Version
    A clean and modular datatable component for Laravel applications
--}}
@props([
    // Basic Configuration
    'id' => 'datatable',
    'data' => null,
    'columns' => [],
    
    // DataTable Features
    'searching' => true,
    'ordering' => true,
    'paging' => false,
    'info' => true,
    'responsive' => true,
    'pageLength' => 5,
    'lengthChange' => true,
    'autoWidth' => false,
    
    // Advanced Options
    'dom' => 'lfrtip',
    'ajax' => null,
    'serverSide' => false,
    'language' => [],
    
    // Custom Features
    'columnFilters' => [],
    'themeColor' => '#007bff',
    'customSearch' => false,
    'customLength' => false,
    'searchPlaceholder' => 'Ketik untuk mencari...',
    'lengthOptions' => [5, 10, 25, 50, 100],
    'paginationWindow' => 0,
])

{{-- Initialize Variables --}}
@php
    $offset = 0; // For client-side datatable, offset is always 0
    $domString = 'rt'; // Hide default controls if custom controls are enabled
@endphp

{{-- Main Wrapper --}}
<div class="datatable-wrapper">
    
    {{-- ============================================
         CUSTOM SEARCH & LENGTH CONTROLS SECTION
         ============================================ --}}
    @if($customSearch || $customLength)
    <div class="datatable-custom-controls mb-3">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-center">
            
            {{-- Length Selector --}}
            @if($customLength)
            <div class="col-auto">
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted fw-medium">Tampilkan</span>
                    <select class="form-select form-select-sm custom-length-select" 
                            id="customLength{{ $id }}" 
                            style="width: 100px;">
                        @foreach($lengthOptions as $option)
                            <option value="{{ $option }}" {{ $option == $pageLength ? 'selected' : '' }}>
                                {{ $option }}
                            </option>
                        @endforeach
                    </select>
                    <span class="text-muted fw-medium">data</span>
                </div>
            </div>
            @endif
            
            {{-- Search Input --}}
            @if($customSearch)
            <div class="col-auto">
                <div class="position-relative" style="min-width: 280px;">
                    <input type="text" 
                           class="form-control custom-search-input" 
                           placeholder="{{ $searchPlaceholder }}" 
                           id="customSearch{{ $id }}">
                    <button type="button"
                            class="btn btn-sm position-absolute top-50 end-0 translate-middle-y me-1 p-1 custom-search-clear d-none"
                            title="Hapus pencarian"
                            id="searchClearBtn{{ $id }}">
                        <i class="ti ti-x"></i>
                    </button>
                    <div class="position-absolute top-50 end-0 translate-middle-y me-2 text-muted custom-search-icon">
                        <i class="ti ti-search"></i>
                    </div>
                </div>
            </div>
            @endif
            
        </div>
    </div>
    @endif

    {{-- ============================================
         COLUMN FILTERS SECTION
         ============================================ --}}
    @if(!empty($columnFilters))
    <div class="datatable-filters mb-3 p-3 bg-light border-bottom">
        <div class="d-flex flex-column flex-md-row gap-3 align-items-center">
            
            @foreach($columnFilters as $filter)
                <div class="col-md-{{ $filter['width'] ?? '3' }}">
                    <label class="form-label small text-muted">{{ $filter['label'] }}</label>
                    
                    {{-- Select Filter --}}
                    @if($filter['type'] === 'select')
                        <select class="form-select form-select-sm column-filter select2-single" 
                                data-column="{{ $filter['column'] }}" 
                                data-type="select">
                            <option value="">{{ $filter['placeholder'] ?? 'Semua' }}</option>
                            @if(isset($filter['options']))
                                @foreach($filter['options'] as $key => $option)
                                    @if(is_array($option))
                                        <option value="{{ $option['value'] ?? $key }}">
                                            {{ $option['label'] ?? $option['name'] ?? $option['display'] ?? $option['value'] ?? $key }}
                                        </option>
                                    @else
                                        <option value="{{ $key }}">{{ $option }}</option>
                                    @endif
                                @endforeach
                            @endif
                        </select>
                    
                    {{-- Date Filter --}}
                    @elseif($filter['type'] === 'date')
                        <input type="date" 
                               class="form-control form-control-sm column-filter" 
                               data-column="{{ $filter['column'] }}" 
                               data-type="date"
                               placeholder="{{ $filter['placeholder'] ?? 'Pilih tanggal' }}">
                    
                    {{-- Date Range Filter --}}
                    @elseif($filter['type'] === 'daterange')
                        <div class="d-flex gap-1">
                            <input type="date" 
                                   class="form-control form-control-sm column-filter" 
                                   data-column="{{ $filter['column'] }}" 
                                   data-type="daterange"
                                   data-range="start"
                                   placeholder="Dari">
                            <input type="date" 
                                   class="form-control form-control-sm column-filter" 
                                   data-column="{{ $filter['column'] }}" 
                                   data-type="daterange"
                                   data-range="end"
                                   placeholder="Sampai">
                        </div>
                    
                    {{-- Text Filter --}}
                    @else
                        <input type="text" 
                               class="form-control form-control-sm column-filter" 
                               data-column="{{ $filter['column'] }}" 
                               data-type="text"
                               placeholder="{{ $filter['placeholder'] ?? 'Ketik untuk filter...' }}">
                    @endif
                    
                </div>
            @endforeach
            
            {{-- Clear Filters Button --}}
            <div class="col col-md-auto align-self-end">
                <button type="button" class="btn btn-outline-secondary btn-sm clear-filters" style="padding: 12px 6px;">
                    <i class="ti ti-x"></i> Reset
                </button>
            </div>
            
        </div>
    </div>
    @endif

    {{-- ============================================
         DATA TABLE SECTION
         ============================================ --}}
    <table id="{{ $id }}" class="table w-100 datatable-custom border rounded-3" style="width:100%">
        <thead class="table-light">
            @if (trim($head ?? ''))
                {{ $head }}
            @else
                <tr>
                    @foreach($columns as $column)
                        <th class="{{ $column['class'] ?? 'text-center' }}" 
                            @if(isset($column['width'])) style="width: {{ $column['width'] }};" @endif>
                            {{ $column['title'] }}
                        </th>
                    @endforeach
                </tr>
            @endif
        </thead>
        <tbody>
            @unless($ajax || $serverSide)
                @if (trim($body ?? ''))
                    {{ $body }}
                @elseif($data && count($data) > 0)
                    @foreach($data as $index => $item)
                        <tr>
                            @foreach($columns as $column)
                                <td class="{{ $column['class'] ?? 'text-center' }}">
                                    @if(isset($column['view']))
                                        @include($column['view'], [
                                            'item' => $item, 
                                            'index' => $index, 
                                            'offset' => $offset
                                        ])
                                    @elseif(isset($column['data']))
                                        {{ data_get($item, $column['data']) }}
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                @endif
            @endunless
        </tbody>
    </table>

    {{-- ============================================
         PAGINATION & INFO SECTION
         ============================================ --}}
    @if($paging)
    <div class="datatable-footer mt-3">
        <div class="row align-items-center justify-content-between">
            <div class="col-auto">
                <div class="datatable-info text-muted" id="datatableInfo{{ $id }}">
                    {{-- Will be updated via JavaScript --}}
                </div>
            </div>
            <div class="col-auto">
                <nav aria-label="Table pagination">
                    <div class="custom-pagination-wrapper d-flex align-items-center gap-1" 
                         id="customPagination{{ $id }}">
                        {{-- Will be updated via JavaScript --}}
                    </div>
                </nav>
            </div>
        </div>
    </div>
    @endif
    
</div>

{{-- ============================================
     STYLES SECTION
     ============================================ --}}
@push('styles')
<style>
/* ============================================
   CSS VARIABLES
   ============================================ */
:root {
    --datatable-theme-color: {{ $themeColor }};
    @php
        $hex = str_replace('#', '', $themeColor);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
    @endphp
    --datatable-theme-color-rgb: {{ $r }}, {{ $g }}, {{ $b }};
    --datatable-theme-color-light: {{ $themeColor }}20;
    --datatable-theme-color-hover: {{ $themeColor }}15;
    --datatable-border-color: #dee2e6;
    --datatable-hover-bg: #f8f9fa;
    --datatable-disabled-bg: #f8f9fa;
    --datatable-disabled-border: #e9ecef;
    --datatable-disabled-color: #adb5bd;
    --datatable-text-color: #495057;
    --datatable-muted-color: #6c757d;
}

/* ============================================
   WRAPPER & TABLE BASE STYLES
   ============================================ */
.datatable-wrapper {
    background: white;
    border: 1px solid var(--datatable-border-color);
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    position: relative;
}

.datatable-custom {
    margin-bottom: 0 !important;
    border-collapse: separate;
    border-spacing: 0;
    width: 100% !important;
    table-layout: auto;
}

/* Ensure equal column distribution */
.datatable-custom th,
.datatable-custom td {
    box-sizing: border-box;
}

/* Table Header */
.datatable-custom thead th {
    background-color: var(--datatable-hover-bg);
    color: var(--datatable-text-color);
    font-weight: 600;
    text-align: center;
    vertical-align: middle;
    padding: 14px 12px;
    border-bottom: 2px solid var(--datatable-border-color);
    border-top: none;
    border-right: 1px solid #e9ecef;
    position: sticky;
    top: 0;
    z-index: 10;
    white-space: nowrap;
    min-width: 80px;
}

.datatable-custom thead th:last-child {
    border-right: none;
}

/* Table Body */
.datatable-custom tbody td {
    text-align: center;
    vertical-align: middle;
    padding: 12px 12px;
    border-bottom: 1px solid #e9ecef;
    border-right: 1px solid #f5f5f5;
    transition: background-color 0.15s ease-in-out;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 250px;
}

.datatable-custom tbody td:last-child {
    border-right: none;
}

/* Override text alignment for specific columns */
.datatable-custom tbody td.text-start,
.datatable-custom thead th.text-start {
    text-align: left !important;
}

.datatable-custom tbody td.text-end,
.datatable-custom thead th.text-end {
    text-align: right !important;
}

.datatable-custom tbody td.text-center,
.datatable-custom thead th.text-center {
    text-align: center !important;
}

.datatable-custom tbody tr:hover {
    background-color: var(--datatable-hover-bg);
}

.datatable-custom tbody tr:nth-child(even) {
    background-color: #fdfdfd;
}

.datatable-custom tbody tr:nth-child(even):hover {
    background-color: var(--datatable-hover-bg);
}

/* ============================================
   DATATABLE DEFAULT CONTROLS
   ============================================ */
.dataTables_wrapper {
    padding: 0;
}

/* Hide default DataTables controls */
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate,
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    display: none;
}

/* ============================================
   CUSTOM SEARCH & LENGTH CONTROLS
   ============================================ */
.datatable-custom-controls {
    background: var(--datatable-hover-bg);
    border-bottom: 1px solid var(--datatable-border-color);
    padding: 15px;
}

/* Length Selector */
.datatable-custom-controls .custom-length-select {
    min-width: 70px;
    width: auto;
    border-radius: 6px;
    border: 1px solid #ced4da;
    font-size: 14px;
    transition: all 0.15s ease-in-out;
}

.datatable-custom-controls .custom-length-select:focus {
    border-color: var(--datatable-theme-color);
    box-shadow: 0 0 0 0.2rem var(--datatable-theme-color-hover);
}

/* Search Input */
.datatable-custom-controls .custom-search-input {
    border-radius: 6px;
    border: 1px solid #ced4da;
    font-size: 14px;
    padding: 8px 35px 8px 12px;
    transition: all 0.15s ease-in-out;
}

.datatable-custom-controls .custom-search-input:focus {
    border-color: var(--datatable-theme-color);
    box-shadow: 0 0 0 0.2rem var(--datatable-theme-color-hover);
}

/* Search Clear Button */
.datatable-custom-controls .custom-search-clear {
    background: transparent;
    border: none;
    color: var(--datatable-muted-color);
    font-size: 14px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    transition: all 0.15s ease-in-out;
}

.datatable-custom-controls .custom-search-clear:hover {
    background-color: #e9ecef;
    color: var(--datatable-text-color);
}

/* Search Icon */
.datatable-custom-controls .custom-search-icon {
    pointer-events: none;
    font-size: 14px;
}

/* ============================================
   PAGINATION & INFO FOOTER
   ============================================ */
.datatable-footer {
    background: var(--datatable-hover-bg);
    border-top: 1px solid var(--datatable-border-color);
    padding: 20px;
}

/* Info Display */
.datatable-info {
    color: var(--datatable-muted-color);
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 4px;
}

.datatable-info::before {
    content: 'ℹ';
    color: var(--datatable-theme-color);
    font-size: 16px;
    font-weight: bold;
    opacity: 0.7;
}

/* Pagination Buttons Base */
.custom-pagination-wrapper {
    gap: 4px !important;
}

.custom-pagination-wrapper .pagination-btn,
.custom-pagination-wrapper button.pagination-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 12px;
    margin: 0 2px;
    font-size: 14px;
    font-weight: 500;
    color: var(--datatable-text-color);
    text-decoration: none;
    border: 1px solid var(--datatable-border-color) !important;
    border-radius: 8px;
    background: #ffffff !important;
    transition: all 0.2s ease-in-out;
    cursor: pointer;
    min-width: 40px;
    min-height: 36px;
    text-align: center;
    line-height: 1;
    box-shadow: 0 1px 3px rgba(0,0,0,0.08);
}

/* Pagination Button States */
.custom-pagination-wrapper .pagination-btn.active {
    color: #ffffff !important;
    background: var(--datatable-theme-color) !important;
    border-color: var(--datatable-theme-color) !important;
    box-shadow: 0 3px 12px var(--datatable-theme-color-light) !important;
    font-weight: 600;
    transform: translateY(-1px);
}

.custom-pagination-wrapper .pagination-btn:hover:not(.disabled):not(.active) {
    color: #ffffff !important;
    background: var(--datatable-theme-color) !important;
    border-color: var(--datatable-theme-color) !important;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    transform: translateY(-1px);
}

.custom-pagination-wrapper .pagination-btn:active:not(.disabled) {
    transform: translateY(0);
    box-shadow: 0 2px 6px rgba(0,0,0,0.12);
}

.custom-pagination-wrapper .pagination-btn.disabled {
    color: var(--datatable-disabled-color) !important;
    background: var(--datatable-disabled-bg) !important;
    border-color: var(--datatable-disabled-border) !important;
    cursor: not-allowed;
    opacity: 0.6;
    box-shadow: none;
}

.custom-pagination-wrapper .pagination-btn.disabled:hover {
    color: var(--datatable-disabled-color) !important;
    background: var(--datatable-disabled-bg) !important;
    border-color: var(--datatable-disabled-border) !important;
    box-shadow: none;
    transform: none;
}

/* Prev/Next Buttons */
.custom-pagination-wrapper .pagination-btn.prev,
.custom-pagination-wrapper .pagination-btn.next {
    font-weight: 500;
    padding: 8px 16px;
    font-size: 13px;
}

.custom-pagination-wrapper .pagination-btn.prev::before {
    content: '‹';
    margin-right: 4px;
    font-size: 16px;
    font-weight: bold;
}

.custom-pagination-wrapper .pagination-btn.next::after {
    content: '›';
    margin-left: 4px;
    font-size: 16px;
    font-weight: bold;
}

/* Button Focus State */
.custom-pagination-wrapper button {
    border: none;
    outline: none;
}

.custom-pagination-wrapper button:focus {
    outline: none;
    box-shadow: 0 0 0 3px var(--datatable-theme-color-light);
}
/* ============================================
   COLUMN FILTERS
   ============================================ */
.datatable-filters {
    border-radius: 8px 8px 0 0;
    background: linear-gradient(135deg, var(--datatable-hover-bg) 0%, #e9ecef 100%);
    border-bottom: 1px solid var(--datatable-border-color);
}

/* Filter Labels */
.datatable-filters .form-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 6px;
    color: var(--datatable-text-color);
}

/* Filter Inputs */
.datatable-filters .form-select,
.datatable-filters .form-control {
    border: 1px solid #ced4da;
    border-radius: 4px;
    font-size: 13px;
    padding: 6px 10px;
    height: 34px;
    transition: all 0.15s ease-in-out;
}

.datatable-filters .form-select:focus,
.datatable-filters .form-control:focus {
    border-color: var(--datatable-theme-color);
    box-shadow: 0 0 0 0.2rem var(--datatable-theme-color-hover);
}

/* Filter Button */
.datatable-filters .btn {
    padding: 6px 12px;
    font-size: 12px;
    border-radius: 4px;
    height: 34px;
    display: flex;
    align-items: center;
    gap: 4px;
}

/* Date Range Wrapper */
.datatable-filters .d-flex {
    gap: 6px;
}

.datatable-filters .d-flex .form-control {
    flex: 1;
}

/* ============================================
   PROCESSING & LOADING STATES
   ============================================ */
.dataTables_processing {
    position: absolute !important;
    top: 50% !important;
    left: 50% !important;
    transform: translate(-50%, -50%) !important;
    background: rgba(255, 255, 255, 0.95) !important;
    border: 1px solid #ddd !important;
    border-radius: 8px !important;
    padding: 20px 30px !important;
    z-index: 9999 !important;
    font-size: 14px !important;
    color: var(--datatable-text-color) !important;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15) !important;
    display: block !important;
    width: auto !important;
    height: auto !important;
    margin: 0 !important;
    text-align: center !important;
    font-weight: 500 !important;
}

.dataTables_processing:before {
    content: '';
    display: inline-block;
    width: 18px;
    height: 18px;
    border: 2px solid var(--datatable-theme-color);
    border-top: 2px solid transparent;
    border-radius: 50%;
    animation: datatableSpin 1s linear infinite;
    margin-right: 10px;
    vertical-align: middle;
}

.datatable-wrapper.loading::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.7);
    z-index: 9998;
    pointer-events: all;
}

.datatable-custom.loading {
    opacity: 0.7;
    pointer-events: none;
}

@keyframes datatableSpin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* ============================================
   RESPONSIVE FEATURES
   ============================================ */
/* Responsive Control Button */
.datatable-custom .dtr-control:before {
    content: '+';
    display: inline-block;
    color: var(--datatable-theme-color);
    font-weight: bold;
    font-size: 14px;
    text-align: center;
    border-radius: 12px;
    border: 1px solid var(--datatable-theme-color);
    width: 16px;
    height: 16px;
    line-height: 14px;
    transition: all 0.2s ease;
    cursor: pointer;
}

.datatable-custom .dtr-control.dtr-expanded:before {
    content: '-';
    background-color: var(--datatable-theme-color);
    color: white;
}

/* Responsive Detail Rows */
.datatable-custom .dtr-details {
    background-color: var(--datatable-hover-bg);
    border-top: 1px solid var(--datatable-border-color);
}

.datatable-custom .dtr-details .container-fluid {
    background-color: white;
    border-radius: 4px;
    border: 1px solid #e9ecef;
    margin: 8px 0;
    max-width: 100%;
}

.datatable-custom .dtr-details .row {
    margin-left: 0;
    margin-right: 0;
    align-items: center;
    min-height: 32px;
}

.datatable-custom .dtr-details .row:last-child {
    margin-bottom: 0 !important;
}

.datatable-custom .dtr-details .col-4 {
    padding-left: 12px;
    padding-right: 8px;
    font-size: 13px;
    line-height: 1.4;
}

.datatable-custom .dtr-details .col-1 {
    padding-left: 4px;
    padding-right: 4px;
    font-size: 13px;
    color: var(--datatable-muted-color);
}

.datatable-custom .dtr-details .col-7 {
    padding-left: 8px;
    padding-right: 12px;
    font-size: 13px;
    line-height: 1.4;
    word-wrap: break-word;
}

/* ============================================
   UTILITY CLASSES
   ============================================ */
.dataTables_wrapper:after {
    content: "";
    display: table;
    clear: both;
}

/* Column width controls */
.datatable-custom th,
.datatable-custom td {
    width: auto;
}

.datatable-custom th.col-no,
.datatable-custom td.col-no {
    width: 60px;
    min-width: 60px;
    max-width: 60px;
}

.datatable-custom th.col-action,
.datatable-custom td.col-action {
    width: 120px;
    min-width: 120px;
    max-width: 150px;
}

.datatable-custom th.col-status,
.datatable-custom td.col-status {
    width: 100px;
    min-width: 100px;
    max-width: 120px;
}

.datatable-custom th.col-date,
.datatable-custom td.col-date {
    width: 110px;
    min-width: 110px;
    max-width: 130px;
}

.datatable-custom th.col-name,
.datatable-custom td.col-name {
    width: auto;
    min-width: 150px;
}

.datatable-custom .text-center {
    text-align: center !important;
}

.datatable-custom .text-start {
    text-align: left !important;
}

.datatable-custom .text-end {
    text-align: right !important;
}

.dataTables_empty {
    text-align: center;
    padding: 40px 20px;
    color: var(--datatable-muted-color);
    font-style: italic;
}

/* ============================================
   RESPONSIVE MEDIA QUERIES
   ============================================ */
@media (max-width: 768px) {
    /* Custom Controls */
    .datatable-custom-controls .row {
        flex-direction: column;
        text-align: center;
        gap: 15px !important;
    }
    
    .datatable-custom-controls .custom-search-input {
        width: 100%;
        min-width: 100%;
    }
    
    /* Footer */
    .datatable-footer .row {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .datatable-info {
        justify-content: center;
        margin-bottom: 10px;
    }
    
    /* Pagination */
    .custom-pagination-wrapper {
        justify-content: center;
        flex-wrap: wrap;
        gap: 4px;
    }
    
    .custom-pagination-wrapper .pagination-btn {
        padding: 6px 10px;
        min-width: 36px;
        min-height: 32px;
        font-size: 13px;
        margin: 1px;
    }
    
    .custom-pagination-wrapper .pagination-btn.prev,
    .custom-pagination-wrapper .pagination-btn.next {
        padding: 6px 12px;
        font-size: 12px;
    }
    
    .custom-pagination-wrapper .pagination-btn.prev::before,
    .custom-pagination-wrapper .pagination-btn.next::after {
        font-size: 14px;
    }
}
</style>
@endpush

{{-- ============================================
     SCRIPTS SECTION
     ============================================ --}}
@push('scripts')
<script>
$(function() {
    'use strict';
    
    // ============================================
    // INITIALIZATION
    // ============================================
    const $table = $('#{{ $id }}');
    const tableId = '{{ $id }}';

    // Check if DataTables library is loaded
    if (!$.fn.DataTable) {
        console.error('[DataTable] DataTables library not loaded');
        return;
    }

    @php
        // Adjust DOM based on custom controls
        $domString = 'rt'; // Default: only table and responsive control
    @endphp

    // ============================================
    // DATATABLE OPTIONS
    // ============================================
    const dtOptions = {
        // Basic Options
        searching: {{ $searching ? 'true' : 'false' }},
        ordering: {{ $ordering ? 'true' : 'false' }},
        paging: {{ $paging ? 'true' : 'false' }},
        info: {{ $info ? 'true' : 'false' }},
        pageLength: {{ $pageLength }},
        lengthChange: {{ $lengthChange ? 'true' : 'false' }},
        autoWidth: {{ $autoWidth ? 'true' : 'false' }},
        dom: '{{ $domString }}',
        processing: true,
        
        @if($serverSide)
        // Server-Side Processing
        serverSide: true,
        @endif
        
        @if($ajax)
        // AJAX Configuration
        ajax: {!! json_encode($ajax) !!},
        @endif
        
        // Language Configuration
        language: {
            ...{!! json_encode($language) !!},
            emptyTable: "Data tidak tersedia",
            zeroRecords: "Data tidak ditemukan",
            processing: "Sedang memuat data...",
            loadingRecords: "Memuat data...",
            search: "",
            searchPlaceholder: "Ketik untuk mencari...",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(difilter dari _MAX_ total data)",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
        // Column Definitions
        @php
            $columnDefs = [];
            foreach($columns as $index => $column) {
                $colDef = [];
                
                if (isset($column['orderable']) && $column['orderable'] === false) {
                    $colDef[] = '"orderable": false';
                }
                if (isset($column['searchable']) && $column['searchable'] === false) {
                    $colDef[] = '"searchable": false';
                }
                if (isset($column['className'])) {
                    $colDef[] = '"className": "' . $column['className'] . '"';
                }
                if (isset($column['width'])) {
                    $colDef[] = '"width": "' . $column['width'] . '"';
                }
                if (isset($column['priority'])) {
                    $colDef[] = '"responsivePriority": ' . (int)$column['priority'];
                }
                if (isset($column['type'])) {
                    $colDef[] = '"type": "' . $column['type'] . '"';
                }
                
                if (!empty($colDef)) {
                    $columnDefs[] = '{ ' . implode(', ', $colDef) . ', "targets": ' . $index . ' }';
                }
            }
        @endphp
        @if(!empty($columnDefs))
        ,columnDefs: [ {!! implode(',', $columnDefs) !!} ]
        @endif
        // Columns Configuration (for AJAX/Server-Side)
        @if($ajax || $serverSide)
        ,columns: [
            @foreach($columns as $column)
            {
                @if(isset($column['data']))
                data: '{{ $column['data'] }}',
                @else
                data: null,
                @endif
                @if(isset($column['name']))
                name: '{{ $column['name'] }}',
                @endif
                @if(isset($column['render']))
                render: {!! $column['render'] !!},
                @endif
                @if(isset($column['defaultContent']))
                defaultContent: '{{ $column['defaultContent'] }}'
                @endif
            }@if(!$loop->last),@endif
            @endforeach
        ]
        @endif
    };

    // ============================================
    // RESPONSIVE CONFIGURATION
    // ============================================
    @if($responsive)
    dtOptions.responsive = {
        details: {
            type: 'column',
            target: -1,
            renderer: function(api, rowIdx, columns) {
                const hiddenCols = columns.filter(function(col) {
                    return col.hidden && (col.title || '').toString().trim() !== '';
                });

                if (!hiddenCols.length) return false;

                const rows = hiddenCols.map(function(col) {
                    let value = col.data;
                    if (
                        value === null ||
                        value === undefined ||
                        (typeof value === 'string' && value.trim() === '')
                    ) {
                        value = '<span class="text-muted">-</span>';
                    }

                    return (
                        '<div class="row mb-2">' +
                            '<div class="col-4 text-muted fw-semibold">' + col.title + '</div>' +
                            '<div class="col-1 text-center px-1">:</div>' +
                            '<div class="col-7 ps-2">' + value + '</div>' +
                        '</div>'
                    );
                }).join('');

                return '<div class="container-fluid px-0 py-3">' + rows + '</div>';
            }
        }
    };
    
    // Add responsive control column
    dtOptions.columnDefs = dtOptions.columnDefs || [];
    dtOptions.columnDefs.push({
        className: 'dtr-control text-center',
        orderable: false,
        searchable: false,
        data: null,
        defaultContent: '',
        width: '30px',
        targets: -1
    });
    @endif

    // ============================================
    // DATATABLE INITIALIZATION
    // ============================================
    try {
        // Destroy existing instance if any
        if ($table.hasClass('dataTable')) {
            $table.DataTable().destroy();
        }

        const dt = $table.DataTable(dtOptions);
        const $wrapper = $table.closest('.datatable-wrapper');
            
        // ============================================
        // CUSTOM SEARCH FUNCTIONALITY
        // ============================================
        @if ($customSearch)
        const customSearchInput = document.getElementById('customSearch' + tableId);
        const searchClearBtn = document.getElementById('searchClearBtn' + tableId);
        const searchIcon = customSearchInput?.parentElement.querySelector('.custom-search-icon');

        if (customSearchInput && searchClearBtn) {
            // Live search
            customSearchInput.addEventListener('input', function() {
                const searchValue = this.value;
                dt.search(searchValue).draw();
                
                // Toggle clear button and search icon
                if (searchValue) {
                    searchClearBtn.classList.remove('d-none');
                    if (searchIcon) searchIcon.style.display = 'none';
                } else {
                    searchClearBtn.classList.add('d-none');
                    if (searchIcon) searchIcon.style.display = 'block';
                }
            });

            // Clear button click
            searchClearBtn.addEventListener('click', function() {
                customSearchInput.value = '';
                dt.search('').draw();
                this.classList.add('d-none');
                if (searchIcon) searchIcon.style.display = 'block';
                customSearchInput.focus();
            });

            // Initialize button state
            if (customSearchInput.value) {
                searchClearBtn.classList.remove('d-none');
                if (searchIcon) searchIcon.style.display = 'none';
            }
        }
        @endif

        // ============================================
        // CUSTOM LENGTH SELECTOR
        // ============================================
        @if ($customLength)
        const customLengthSelect = document.getElementById('customLength' + tableId);
        
        if (customLengthSelect) {
            customLengthSelect.addEventListener('change', function() {
                const newLength = parseInt(this.value);
                dt.page.len(newLength).draw();
                setTimeout(updateCustomPagination, 100);
            });

            // Set initial value
            customLengthSelect.value = {{ $pageLength }};
        }
        @endif
            
        // ============================================
        // PROCESSING INDICATOR
        // ============================================
        $table.on('processing.dt', function(e, settings, processing) {
            if (processing) {
                $wrapper.addClass('loading');
            } else {
                $wrapper.removeClass('loading');
            }
        });

        // ============================================
        // CUSTOM PAGINATION UPDATE FUNCTION
        // ============================================
        function updateCustomPagination() {
            const info = dt.page.info();
            const customInfo = document.getElementById('datatableInfo' + tableId);
            const customPagination = document.getElementById('customPagination' + tableId);

            // Update info display
            if (customInfo) {
                if (info.recordsTotal === 0) {
                    customInfo.innerHTML = 'Tidak ada data yang tersedia';
                } else {
                    customInfo.innerHTML = `Menampilkan ${info.start + 1} sampai ${info.end} dari ${info.recordsTotal} data`;
                }
            }

            // Update pagination buttons
            if (customPagination) {
                if (info.recordsTotal === 0) {
                    customPagination.innerHTML = '';
                    return;
                }

                let paginationHTML = '';
                const currentPage = info.page + 1;
                const totalPages = info.pages;

                // Button styles
                const themeColor = '{{ $themeColor }}';
                const baseStyle = 'display: inline-flex; align-items: center; justify-content: center; padding: 8px 12px; margin: 0 2px; font-size: 14px; font-weight: 500; text-decoration: none; border-radius: 8px; transition: all 0.2s ease-in-out; cursor: pointer; min-width: 40px; min-height: 36px; text-align: center; line-height: 1; box-shadow: 0 1px 3px rgba(0,0,0,0.08);';
                const activeStyle = `${baseStyle} background: ${themeColor}; border: 1px solid ${themeColor}; color: #ffffff; font-weight: 600; box-shadow: 0 3px 10px ${themeColor}40;`;
                const disabledStyle = `${baseStyle} background: #f8f9fa; border: 1px solid #e9ecef; color: #adb5bd; cursor: not-allowed; opacity: 0.6;`;
                const normalStyle = `${baseStyle} background: #ffffff; border: 1px solid #dee2e6; color: #495057;`;

                // Single page
                if (totalPages <= 1) {
                    paginationHTML += `<button class="pagination-btn prev disabled" style="${disabledStyle}">‹</button>`;
                    paginationHTML += `<button class="pagination-btn active" style="${activeStyle}" data-page="1">1</button>`;
                    paginationHTML += `<button class="pagination-btn next disabled" style="${disabledStyle}">›</button>`;
                } 
                // Multiple pages
                else {
                    // Previous button
                    if (currentPage > 1) {
                        paginationHTML += `<button class="pagination-btn prev" style="${normalStyle}" data-page="${currentPage - 1}" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">‹</button>`;
                    } else {
                        paginationHTML += `<button class="pagination-btn prev disabled" style="${disabledStyle}">‹</button>`;
                    }

                    // Calculate page range
                    const pageWindow = {{ (int) $paginationWindow }};
                    let startPage = Math.max(1, currentPage - pageWindow);
                    let endPage = Math.min(totalPages, currentPage + pageWindow);

                    // First page
                    if (startPage > 1) {
                        paginationHTML += `<button class="pagination-btn" style="${normalStyle}" data-page="1" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">1</button>`;
                        if (startPage > 2) {
                            paginationHTML += `<span class="pagination-btn disabled" style="${disabledStyle}">...</span>`;
                        }
                    }

                    // Page numbers
                    for (let i = startPage; i <= endPage; i++) {
                        if (i === currentPage) {
                            paginationHTML += `<button class="pagination-btn active" style="${activeStyle}" data-page="${i}">${i}</button>`;
                        } else {
                            paginationHTML += `<button class="pagination-btn" style="${normalStyle}" data-page="${i}" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">${i}</button>`;
                        }
                    }

                    // Last page
                    if (endPage < totalPages) {
                        if (endPage < totalPages - 1) {
                            paginationHTML += `<span class="pagination-btn disabled" style="${disabledStyle}">...</span>`;
                        }
                        paginationHTML += `<button class="pagination-btn" style="${normalStyle}" data-page="${totalPages}" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">${totalPages}</button>`;
                    }

                    // Next button
                    if (currentPage < totalPages) {
                        paginationHTML += `<button class="pagination-btn next" style="${normalStyle}" data-page="${currentPage + 1}" onmouseover="this.style.background='${themeColor}'; this.style.borderColor='${themeColor}'; this.style.color='#ffffff'; this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 12px rgba(0,0,0,0.25)';" onmouseout="this.style.background='#ffffff'; this.style.borderColor='#dee2e6'; this.style.color='#495057'; this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.08)';">›</button>`;
                    } else {
                        paginationHTML += `<button class="pagination-btn next disabled" style="${disabledStyle}">›</button>`;
                    }
                }

                customPagination.innerHTML = paginationHTML;

                // Attach click handlers
                customPagination.querySelectorAll('.pagination-btn:not(.disabled)').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const page = parseInt(this.getAttribute('data-page'));
                        if (page && page !== currentPage) {
                            dt.page(page - 1).draw('page');
                        }
                    });
                });
            }
        }

        // ============================================
        // PAGINATION EVENT LISTENERS
        // ============================================
        $table.on('draw.dt', function() {
            updateCustomPagination();
        });

        $table.on('init.dt', function() {
            setTimeout(updateCustomPagination, 100);
        });

        // Initial update
        setTimeout(function() {
            updateCustomPagination();
        }, 200);
        
        @unless($ajax || $serverSide)
        setTimeout(function() {
            updateCustomPagination();
        }, 100);
        @endunless
        
        // ============================================
        // COLUMN FILTERS
        // ============================================
        $('.column-filter').on('keyup change', function() {
            const columnIndex = $(this).data('column');
            const filterType = $(this).data('type');
            let value = $(this).val();
            
            // Handle date range filter
            if (filterType === 'daterange') {
                const rangeType = $(this).data('range');
                const otherInput = $(this).siblings('.column-filter');
                const otherValue = otherInput.val();
                
                if (rangeType === 'start' && value && otherValue) {
                    value = value + '|' + otherValue;
                } else if (rangeType === 'end' && value && otherValue) {
                    value = otherValue + '|' + value;
                } else {
                    value = '';
                }
            }
            
            // Handle single date filter
            if (filterType === 'date' && value) {
                const dateObj = new Date(value);
                if (!isNaN(dateObj.getTime())) {
                    const month = (dateObj.getMonth() + 1).toString();
                    const day = dateObj.getDate().toString();
                    const year = dateObj.getFullYear().toString();
                    value = `${month}/${day}/${year}`;
                }
            }
            
            // Apply filter
            if (filterType === 'daterange') {
                dt.column(columnIndex).search(value, true, false).draw();
            } else {
                dt.column(columnIndex).search(value).draw();
            }
        });
        
        // Clear all filters
        $('.clear-filters').on('click', function() {
            $('.column-filter').val('');
            dt.search('').columns().search('').draw();
        });
        
        // ============================================
        // ADDITIONAL EVENT HANDLERS
        // ============================================
        $table.on('draw.dt', function() {
            // Table redrawn event
        });
        
        $table.on('search.dt order.dt', function() {
            dt.processing(true);
            setTimeout(function() {
                dt.processing(false);
            }, 200);
        });
        
    } catch (e) {
        console.error('[DataTable] Initialization error:', e);
    }
});
</script>
@endpush
