{{-- Success Alert --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
        <i class="ti ti-circle-check fs-5 me-2"></i>
        <div>
            <strong>Sukses!</strong> {{ session('success') }}
        </div>
        <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close" style="cursor: pointer;"></i>
    </div>
    @if (session('play_audio_called_queue') === true)
        <audio id="success-audio" src="{{ asset('sounds/called_queue.mp3') }}" autoplay></audio>
    @endif
    @if (session('play_audio_finish_queue') === true)
        <audio id="success-audio" src="{{ asset('sounds/finish_queue.mp3') }}" autoplay></audio>
    @endif
@endif

{{-- Error Alert (single message) --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-start mb-4" role="alert">
        <i class="ti ti-circle-x fs-5 me-2 mt-1"></i>
        <div class="flex-grow-1" style="white-space: pre-line; max-height: 400px; overflow-y: auto;">
            <strong>Gagal!</strong> {{ session('error') }}
        </div>
        <i class="ti ti-x fs-5 ms-auto align-self-start" data-bs-dismiss="alert" aria-label="Close" style="cursor: pointer;"></i>
    </div>
@endif

{{-- Container for dynamic alerts from AJAX --}}
<div id="ajax-alert-container"></div>

{{-- Script to show alert from sessionStorage (for AJAX uploads) --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Check for flash message from AJAX in sessionStorage
        const flashSuccess = sessionStorage.getItem('flash_success');
        const flashError = sessionStorage.getItem('flash_error');
        
        if (flashSuccess) {
            // Create and show success alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show d-flex align-items-center mb-4';
            alertDiv.setAttribute('role', 'alert');
            alertDiv.innerHTML = `
                <i class="ti ti-circle-check fs-5 me-2"></i>
                <div><strong>Sukses!</strong> ${flashSuccess}</div>
                <i class="ti ti-x fs-5 ms-auto align-self-center" data-bs-dismiss="alert" aria-label="Close" style="cursor: pointer;"></i>
            `;
            
            const container = document.getElementById('ajax-alert-container');
            if (container) {
                container.appendChild(alertDiv);
            }
            
            // Clear from sessionStorage
            sessionStorage.removeItem('flash_success');
            
            // Auto-hide after 5 seconds
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alertDiv);
                bsAlert.close();
            }, 5000);
        }
        
        if (flashError) {
            // Create and show error alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger alert-dismissible fade show d-flex align-items-start mb-4';
            alertDiv.setAttribute('role', 'alert');
            alertDiv.innerHTML = `
                <i class="ti ti-circle-x fs-5 me-2 mt-1"></i>
                <div class="flex-grow-1" style="white-space: pre-line; max-height: 400px; overflow-y: auto;">
                    <strong>Gagal!</strong> ${flashError}
                </div>
                <i class="ti ti-x fs-5 ms-auto align-self-start" data-bs-dismiss="alert" aria-label="Close" style="cursor: pointer;"></i>
            `;
            
            const container = document.getElementById('ajax-alert-container');
            if (container) {
                container.appendChild(alertDiv);
            }
            
            // Clear from sessionStorage
            sessionStorage.removeItem('flash_error');
        }
    });
</script>
