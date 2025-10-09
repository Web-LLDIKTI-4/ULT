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

    // Export current filtered data
    exportFiltered() {
        const table = this.getTable();
        if (!table) return;

        const params = new URLSearchParams();
        
        // Add search term if exists
        const searchTerm = table.search();
        if (searchTerm) {
            params.append('query', searchTerm);
        }

        // Add column filters with dynamic mapping
        $('.column-filter').each(function() {
            const column = $(this).data('column');
            const value = $(this).val();
            console.log(`Column ${column}: ${value}`);
            
            if (value) {
                // Check if there's a mapping for this column
                let mapped = false;
                
                // Loop through all available mappings
                for (const prop in window) {
                    if (prop.endsWith('Mapping') && window[prop] && typeof window[prop] === 'object') {
                        const mappingName = prop.replace('Mapping', '');
                        const paramName = window[mappingName + 'ParamName'];
                        
                        console.log(`Checking mapping: ${prop}, paramName: ${paramName}`);
                        console.log(`Mapping data:`, window[prop]);
                        
                        if (window[prop][value]) {
                            const mappedId = window[prop][value];
                            console.log(`Found mapping: ${value} -> ${mappedId}`);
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
                    console.log(`No mapping found for column ${column}, using default parameter`);
                    params.append(`column_${column}`, value);
                }
            }
        });

        console.log('Final export URL:', `${this.exportUrl}?${params.toString()}`);
        window.location.href = `${this.exportUrl}?${params.toString()}`;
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
