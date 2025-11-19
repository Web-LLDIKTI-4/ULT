/**
 * Signature Pad Handler
 * Reusable JavaScript for managing multiple signature pads in modals
 * 
 * Requirements:
 * - SignaturePad library must be loaded first
 * - Canvas must have id="tanda-tangan-pad-{itemId}"
 * - Input must have id="{inputName}_{itemId}"
 * 
 * @version 1.0.0
 */

(function() {
    'use strict';

    // Store multiple signature pads by canvas ID
    let signaturePads = {};

    /**
     * Resize canvas to match container size while preserving signature
     */
    function resizeCanvas(canvas, pad) {
        if (!canvas || !pad) return;
        
        // Save current signature data
        const data = pad.toData();
        
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        const rect = canvas.getBoundingClientRect();
        
        canvas.width = rect.width * ratio;
        canvas.height = rect.height * ratio;
        
        const ctx = canvas.getContext('2d');
        ctx.scale(ratio, ratio);
        
        // Restore signature
        if (data && data.length > 0) {
            pad.fromData(data);
        }
    }

    /**
     * Initialize signature pad for a canvas
     */
    function initializeSignaturePad(canvasId, inputId) {
        const canvas = document.getElementById(canvasId);
        const input = document.getElementById(inputId);

        if (!canvas) {
            return null;
        }

        // Get actual size
        const rect = canvas.getBoundingClientRect();
        const ratio = Math.max(window.devicePixelRatio || 1, 1);
        
        canvas.width = rect.width * ratio;
        canvas.height = rect.height * ratio;
        
        const ctx = canvas.getContext('2d');
        ctx.scale(ratio, ratio);
        
        // Create signature pad
        const pad = new SignaturePad(canvas, {
            backgroundColor: 'rgba(255, 255, 255, 0)',
            penColor: 'rgb(0, 0, 0)',
            minWidth: 0.5,
            maxWidth: 2.5,
            throttle: 16,
            minDistance: 5
        });
        
        // Capture signature on stroke end
        pad.addEventListener('endStroke', function() {
            if (input && !pad.isEmpty()) {
                input.value = pad.toDataURL('image/png');
            }
        });
        return pad;
    }

    /**
     * Initialize all event handlers when DOM is ready
     */
    document.addEventListener('DOMContentLoaded', function() {
        
        // ============================================
        // INITIALIZE SIGNATURE PAD WHEN MODAL OPENS
        // ============================================
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('shown.bs.modal', function() {
                const canvas = this.querySelector('canvas[id^="tanda-tangan-pad"]');
                const input = this.querySelector('input[name="tanda_tangan_pegawai"]');
                
                if (canvas && input) {
                    const canvasId = canvas.id;
                    const inputId = input.id;
                    const existingSignature = canvas.getAttribute('data-signature-value');
                    
                    // Only clear and reinitialize if no existing signature or if pad doesn't exist
                    if (!signaturePads[canvasId]) {
                        // Initialize new pad
                        signaturePads[canvasId] = initializeSignaturePad(canvasId, inputId);
                    }
                    
                    // Load existing signature if available
                    if (existingSignature && existingSignature.trim() !== '') {
                        setTimeout(() => {
                            if (signaturePads[canvasId]) {
                                signaturePads[canvasId].fromDataURL(existingSignature);
                                // Update input value
                                if (input) input.value = existingSignature;
                            }
                        }, 100);
                    } else {
                        // Clear canvas if no existing signature
                        if (signaturePads[canvasId]) {
                            signaturePads[canvasId].clear();
                        }
                    }
                    
                    // Resize after a brief delay
                    setTimeout(() => {
                        if (signaturePads[canvasId]) {
                            resizeCanvas(canvas, signaturePads[canvasId]);
                        }
                    }, 150);
                }
            });
        });

        // ============================================
        // CLEAR SIGNATURE BUTTON
        // ============================================
        document.addEventListener('click', function(e) {
            if (e.target.closest('.clear-signature')) {
                e.preventDefault();
                const modal = e.target.closest('.modal');
                
                if (modal) {
                    const canvas = modal.querySelector('canvas[id^="tanda-tangan-pad"]');
                    const input = modal.querySelector('input[name="tanda_tangan_pegawai"]');
                    
                    if (canvas && signaturePads[canvas.id]) {
                        signaturePads[canvas.id].clear();
                        if (input) input.value = '';
                    }
                }
            }
        });

        // ============================================
        // CLEAR ON MODAL CLOSE (only if no existing data)
        // ============================================
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('hidden.bs.modal', function() {
                const canvas = this.querySelector('canvas[id^="tanda-tangan-pad"]');
                const input = this.querySelector('input[name="tanda_tangan_pegawai"]');
                
                // Only clear if there's no existing signature data
                const hasExistingData = canvas && canvas.getAttribute('data-signature-value');
                
                if (canvas && signaturePads[canvas.id] && !hasExistingData) {
                    signaturePads[canvas.id].clear();
                    if (input) input.value = '';
                }
            });
        });

        // ============================================
        // FORM SUBMIT - VALIDATE SIGNATURE
        // ============================================
        document.querySelectorAll('form[action*="updateSignPegawai"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                const modal = this.closest('.modal');
                if (modal) {
                    const canvas = modal.querySelector('canvas[id^="tanda-tangan-pad"]');
                    const input = modal.querySelector('input[name="tanda_tangan_pegawai"]');
                    
                    if (canvas && input && signaturePads[canvas.id]) {
                        const pad = signaturePads[canvas.id];
                        
                        if (!pad.isEmpty()) {
                            input.value = pad.toDataURL('image/png');
                        } else {
                            e.preventDefault();
                            alert('Silakan tanda tangan terlebih dahulu!');
                            return false;
                        }
                    }
                }
            });
        });

        // ============================================
        // WINDOW RESIZE HANDLER
        // ============================================
        window.addEventListener('resize', () => {
            Object.keys(signaturePads).forEach(canvasId => {
                const canvas = document.getElementById(canvasId);
                const pad = signaturePads[canvasId];
                if (canvas && pad) {
                    resizeCanvas(canvas, pad);
                }
            });
        });
    });

    // Expose functions globally if needed
    window.SignaturePadHandler = {
        initializeSignaturePad,
        resizeCanvas,
        getPads: () => signaturePads
    };
})();
