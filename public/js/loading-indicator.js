/**
 * Loading Indicator System
 * Automatically shows loading feedback for all app logic:
 *  - Top progress bar during any fetch() / XMLHttpRequest call
 *  - Marked submit button ("Processing...") for native form submissions
 *  - Full-page overlay + spinner for heavy operations (opt-in via API)
 *  - Turns the bar red if a network-level failure occurs
 *
 * Usage:
 *  window.LoadingIndicator.showOverlay('Loading analytics...');
 *  window.LoadingIndicator.hideOverlay();
 *  window.LoadingIndicator.setButtonLoading(buttonEl, true|false);
 */
(function (window, document) {
    'use strict';

    // ---------- Styles (injected once) ----------
    var STYLES = '' +
        '#li-progress-bar{position:fixed;top:0;left:0;height:3px;width:0%;' +
        'background:#2563eb;box-shadow:0 0 8px rgba(37,99,235,.65);' +
        'z-index:999999;opacity:0;transition:width .25s ease,opacity .3s ease;' +
        'pointer-events:none;border-radius:0 3px 3px 0;}' +
        '#li-progress-bar.li-active{opacity:1;}' +
        '#li-progress-bar.li-error{background:#dc2626;box-shadow:0 0 8px rgba(220,38,38,.7);}' +
        '#li-overlay{position:fixed;top:0;right:0;bottom:0;left:0;z-index:999990;' +
        'background:rgba(15,23,42,.5);display:none;align-items:center;justify-content:center;' +
        'flex-direction:column;gap:16px;font-family:Arial,' +
        "'Segoe UI',sans-serif;}" +
        '#li-overlay.li-show{display:flex;}' +
        '#li-overlay .li-spinner{width:48px;height:48px;border:4px solid rgba(255,255,255,.25);' +
        'border-top-color:#fff;border-radius:50%;animation:li-spin .8s linear infinite;}' +
        '#li-overlay .li-overlay-msg{color:#fff;font-size:15px;font-weight:600;' +
        'text-align:center;padding:0 20px;}' +
        'button.li-btn-loading,input.li-btn-loading{pointer-events:none !important;' +
        'opacity:.7 !important;position:relative;}' +
        'button.li-btn-loading .li-btn-spinner,input.li-btn-loading~.li-btn-overlay{display:' +
        'inline-block;width:14px;height:14px;border:2px solid rgba(0,0,0,.22);' +
        'border-top-color:currentColor;border-radius:50%;animation:li-spin .7s linear infinite;}' +
        'button.li-btn-loading .li-btn-spinner{margin-right:7px;vertical-align:-2px;}' +
        '@keyframes li-spin{to{transform:rotate(360deg);}}';

    var styleEl = document.createElement('style');
    styleEl.type = 'text/css';
    styleEl.appendChild(document.createTextNode(STYLES));
    (document.head || document.documentElement).appendChild(styleEl);

    // ---------- State ----------
    var pending = 0;
    var bar = null;
    var overlay = null;
    var barInterval = null;
    var barWidth = 0;
    var barTicks = [];

    function getBar() {
        if (!bar) {
            bar = document.createElement('div');
            bar.id = 'li-progress-bar';
            (document.body || document.documentElement).appendChild(bar);
        }
        return bar;
    }

    function getOverlay() {
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.id = 'li-overlay';
            overlay.innerHTML = '<div class="li-spinner"></div>' +
                '<div class="li-overlay-msg">Please wait...</div>';
            (document.body || document.documentElement).appendChild(overlay);
        }
        return overlay;
    }

    function startBar() {
        var el = getBar();
        el.classList.remove('li-error');
        el.classList.add('li-active');
        barWidth = Math.max(barWidth, 6);
        el.style.width = barWidth + '%';
        if (barInterval) return;
        barInterval = setInterval(function () {
            var target = pending > 0 ? 92 : 100;
            var diff = target - barWidth;
            if (Math.abs(diff) > 0.3) {
                // Ease toward target; slow down the closer we get
                barWidth += diff * 0.12;
                if (barWidth > 99.5 && pending === 0) barWidth = 100;
                el.style.width = barWidth + '%';
            } else {
                barWidth = target;
                el.style.width = barWidth + '%';
                if (pending === 0) finishBar();
            }
        }, 90);
    }

    function finishBar() {
        var el = getBar();
        barWidth = 100;
        el.style.width = '100%';
        clearInterval(barInterval);
        barInterval = null;
        setTimeout(function () {
            el.classList.remove('li-active');
            barWidth = 0;
            el.style.width = '0%';
        }, 250);
    }

    function requestStart() {
        pending++;
        startBar();
    }

    function requestEnd(wasError) {
        pending = Math.max(0, pending - 1);
        if (pending === 0) {
            if (wasError) {
                var el = getBar();
                el.classList.add('li-error');
                el.style.width = '100%';
                clearInterval(barInterval);
                barInterval = null;
                setTimeout(function () {
                    el.classList.remove('li-error');
                    el.classList.remove('li-active');
                    barWidth = 0;
                    el.style.width = '0%';
                }, 600);
            } else {
                finishBar();
            }
        } else {
            startBar();
        }
    }

    // Background/polling requests should not flash the progress bar
    var BG_PATTERNS = [
        'get-notifications-count',
        'api-get-tickets-summary'
    ];

    function isBackgroundRequest(url) {
        if (typeof url !== 'string') return false;
        for (var i = 0; i < BG_PATTERNS.length; i++) {
            if (url.indexOf(BG_PATTERNS[i]) !== -1) return true;
        }
        return false;
    }

    // ---------- Intercept fetch ----------
    var origFetch = window.fetch;
    if (origFetch) {
        window.fetch = function () {
            var args = Array.prototype.slice.call(arguments);
            var inp = args[0];
            var url = typeof inp === 'string' ? inp : (inp && inp.url) || '';
            var skip = isBackgroundRequest(url);
            if (!skip) requestStart();
            return origFetch.apply(this, args).then(function (res) {
                if (!skip) requestEnd(false);
                return res;
            }, function (err) {
                if (!skip) requestEnd(true);
                throw err;
            });
        };
    }

    // ---------- Intercept XMLHttpRequest ----------
    var XHR = window.XMLHttpRequest;
    if (XHR) {
        var origOpen = XHR.prototype.open;
        var origSend = XHR.prototype.send;
        XHR.prototype.open = function (method, url) {
            this.__li_url = url || '';
            this.__li_method = (method || 'GET').toUpperCase();
            return origOpen.apply(this, arguments);
        };
        XHR.prototype.send = function () {
            var self = this;
            var track = function (wasError) {
                if (self.__li_active) {
                    self.__li_active = false;
                    if (wasError && self.status === 0) {
                        requestEnd(true); // network-level failure
                    } else {
                        requestEnd(false);
                    }
                }
            };
            this.__li_active = true;
            this.addEventListener('load', function () { track(false); });
            this.addEventListener('error', function () { track(true); });
            this.addEventListener('abort', function () { track(true); });
            return origSend.apply(this, arguments);
        };
    }

    // ---------- Native form submissions ----------
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form || form.nodeName !== 'FORM') return;
        if (form.dataset && form.dataset.liDisable === 'true') return;

        // Give all other submit listeners a chance to preventDefault.
        // If this is an AJAX form (prevented), skip the native button state.
        window.setTimeout(function () {
            if (e.defaultPrevented) return;
            if (form.dataset && form.dataset.liSubmitting === 'true') return;

            var btn = findSubmitButton(form);
            if (!btn) return;

            form.dataset.liSubmitting = 'true';
            setButtonLoading(btn, true);

            // Safety net: if navigation fails (e.g. network error) restore the button
            window.setTimeout(function () {
                if (form.dataset) form.dataset.liSubmitting = 'false';
                setButtonLoading(btn, false);
            }, 30000);
        }, 0);
    }, false);

    function findSubmitButton(form) {
        var buttons = form.querySelectorAll('button[type="submit"], input[type="submit"], button:not([type])');
        return buttons.length ? buttons[buttons.length - 1] : null;
    }

    // ---------- Public API ----------
    function setButtonLoading(btn, loading) {
        if (!btn) return;
        if (loading) {
            if (btn.dataset.liOrigHtml) return; // already loading
            btn.dataset.liOrigHtml = btn.innerHTML;
            btn.setAttribute('disabled', 'disabled');
            btn.classList.add('li-btn-loading');
            if (btn.nodeName === 'BUTTON') {
                btn.innerHTML = '<span class="li-btn-spinner"></span>Processing...';
            } else {
                var overlayEl = document.createElement('span');
                overlayEl.className = 'li-btn-overlay';
                overlayEl.style.marginTop = '-16px';
                overlayEl.style.position = 'absolute';
                btn.parentNode.appendChild(overlayEl);
            }
        } else {
            if (!btn.dataset.liOrigHtml) return;
            btn.innerHTML = btn.dataset.liOrigHtml;
            delete btn.dataset.liOrigHtml;
            btn.removeAttribute('disabled');
            btn.classList.remove('li-btn-loading');
            var ov = btn.parentNode.querySelector('.li-btn-overlay');
            if (ov) ov.parentNode.removeChild(ov);
        }
    }

    window.LoadingIndicator = {
        showOverlay: function (msg) {
            var ov = getOverlay();
            var text = ov.querySelector('.li-overlay-msg');
            if (text && typeof msg === 'string' && msg.length) text.textContent = msg;
            ov.classList.add('li-show');
        },
        hideOverlay: function () {
            getOverlay().classList.remove('li-show');
        },
        setButtonLoading: setButtonLoading,
        requestStart: requestStart,
        requestEnd: function (err) { requestEnd(!!err); },
        showBar: startBar,
        hideBar: finishBar
    };

})(window, document);