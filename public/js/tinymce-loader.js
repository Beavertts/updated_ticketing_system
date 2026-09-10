/**
 * TinyMCE Loader with CDN → Local Fallback
 * Attempts to load TinyMCE from CDN first, then falls back to local copy if CDN fails
 */

(function(window) {
    'use strict';

    // Track if we're already loading
    let isLoading = false;
    let loadCallbacks = [];

    /**
     * Ensure TinyMCE is loaded before executing callback
     * Tries CDN first, then local fallback
     * @param {Function} callback - Function to execute once TinyMCE is ready
     */
    window.ensureTinyMCE = function(callback) {
        // Already loaded
        if (window.tinymce && typeof window.tinymce.init === 'function') {
            callback();
            return;
        }

        // Add to queue
        loadCallbacks.push(callback);

        // Already loading, just wait
        if (isLoading) {
            return;
        }

        isLoading = true;

        // Try CDN first
        loadTinyMCE('https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.0/tinymce.min.js', function(success) {
            if (success) {
                executeCallbacks();
            } else {
                // CDN failed, try local fallback
                console.warn('TinyMCE CDN failed, loading from local copy...');
                loadTinyMCE('/public/js/tinymce/tinymce.min.js', function(localSuccess) {
                    if (localSuccess) {
                        executeCallbacks();
                    } else {
                        console.error('Failed to load TinyMCE from both CDN and local copy');
                        isLoading = false;
                        loadCallbacks = [];
                    }
                });
            }
        });
    };

    /**
     * Load TinyMCE script from given URL
     * @param {string} url - Script URL to load
     * @param {Function} callback - Callback with success boolean
     */
    function loadTinyMCE(url, callback) {
        const script = document.createElement('script');
        script.type = 'text/javascript';
        script.src = url;

        let loaded = false;

        script.onload = function() {
            if (!loaded) {
                loaded = true;
                // Give TinyMCE a moment to initialize
                setTimeout(function() {
                    callback(window.tinymce && typeof window.tinymce.init === 'function');
                }, 50);
            }
        };

        script.onerror = function() {
            if (!loaded) {
                loaded = true;
                callback(false);
            }
        };

        // Timeout fallback (10 seconds)
        setTimeout(function() {
            if (!loaded) {
                loaded = true;
                callback(false);
            }
        }, 10000);

        document.head.appendChild(script);
    }

    /**
     * Execute all queued callbacks
     */
    function executeCallbacks() {
        isLoading = false;
        const callbacks = loadCallbacks.slice();
        loadCallbacks = [];

        callbacks.forEach(function(cb) {
            try {
                cb();
            } catch (err) {
                console.error('TinyMCE callback error:', err);
            }
        });
    }

})(window);
