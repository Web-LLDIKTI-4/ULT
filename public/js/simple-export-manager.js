/**
 * Simple Export Manager - Reusable Export for DataTables
 * @version 2.0.0 - Simplified
 */
class SimpleExportManager {
    constructor(tableId = 'dataTable', exportUrl = null) {
        this.tableId = tableId;
        this.baseUrl = window.location.pathname;
        this.exportUrl = exportUrl || (this.baseUrl + '/export');
        this.csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    // Get DataTable instance
    getTable() {
        try {
            return $(`#${this.tableId}`).DataTable();
        } catch (error) {
            console.error('DataTable not found:', this.tableId);
            return null;
        }
    }

    // Export all data
    exportAll() {
        window.location.href = `${this.exportUrl}`;
    }

    // Export with filters - if no filters, export all data
    exportWithFilters() {
        const table = this.getTable();
        if (!table) {
            // If no table, just export all
            this.exportAll();
            return;
        }

        const params = new URLSearchParams();
        let hasFilters = false;
        
        // Add search term if exists
        const searchTerm = table.search();
        if (searchTerm) {
            params.append('query', searchTerm);
            hasFilters = true;
        }

        // Add column filters with dynamic mapping
        $('.column-filter').each(function() {
            const column = $(this).data('column');
            const value = $(this).val();
            
            if (value) {
                hasFilters = true;
                // Check if there's a mapping for this column
                let mapped = false;
                
                // Loop through all available mappings
                for (const prop in window) {
                    if (prop.endsWith('Mapping') && window[prop] && typeof window[prop] === 'object') {
                        const mappingName = prop.replace('Mapping', '');
                        const paramName = window[mappingName + 'ParamName'];
                        
                        if (window[prop][value]) {
                            const mappedId = window[prop][value];
                            if (paramName) {
                                params.append(paramName, mappedId);
                                mapped = true;
                                break;
                            }
                        }
                    }
                }
                
                // If no mapping found, use default column parameter
                if (!mapped) {
                    params.append(`filter_col_${column}`, value);
                    params.append(`column_${column}`, value);
                }
            }
        });

        // Get IDs of filtered/visible rows
        const visibleIds = [];
        table.rows({ filter: 'applied', search: 'applied' }).every(function() {
            const data = this.data();
            // Try to get ID from data-id attribute or data object
            const rowNode = this.node();
            const id = $(rowNode).data('id') || (data ? (data.id || data.DT_RowId) : null);
            if (id) {
                visibleIds.push(id);
            }
        });

        // If we have visible IDs and filters are active, and it's NOT server-side
        const isServerSide = table.settings()[0].oFeatures.bServerSide;
        if (hasFilters && visibleIds.length > 0 && !isServerSide) {
            params.append('ids', visibleIds.join(','));
        }

        // If no filters, export all data. Otherwise, export with filters
        if (hasFilters) {
            window.location.href = `${this.exportUrl}?${params.toString()}`;
        } else {
            this.exportAll();
        }
    }

    // Export current filtered data (kept for backward compatibility)
    exportFiltered() {
        this.exportWithFilters();
    }

    // Get visible rows from DataTable (for future use if needed)
    getVisibleRows() {
        const table = this.getTable();
        if (!table) return [];

        const visibleData = [];
        table.rows({ filter: 'applied' }).every(function(rowIdx, tableLoop, rowLoop) {
            const rowNode = this.node();
            visibleData.push({
                no: rowLoop + 1,
                identitas_pelapor: $(rowNode).find('td:eq(1)').text().trim(),
                nama_instansi: $(rowNode).find('td:eq(2)').text().trim(),
                tanggal_pengaduan: $(rowNode).find('td:eq(3)').text().trim(),
                platform_pengaduan: $(rowNode).find('td:eq(4)').text().trim(),
                status: $(rowNode).find('td:eq(5)').text().trim()
            });
        });
        
        return visibleData;
    }
}

// Global initialization function
window.initExport = function(tableId = 'dataTable', exportUrl = null) {
    return new SimpleExportManager(tableId, exportUrl);
};
