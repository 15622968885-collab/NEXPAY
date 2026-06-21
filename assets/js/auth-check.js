(function() {
    'use strict';
    
    var AUTH_CONFIG = {
        proxyApi: '/admin/ajax.php?act=proxy_auth_check',
        checkInterval: 3600000,
        timeout: 10000,
        minCheckInterval: 300000,
        storageKey: 'auth_check_state'
    };
    
    var authState = {
        isValid: false,
        lastCheck: 0,
        isChecking: false
    };
    
    function loadState() {
        try {
            var saved = localStorage.getItem(AUTH_CONFIG.storageKey);
            if (saved) {
                var data = JSON.parse(saved);
                if (data && typeof data.lastCheck === 'number') {
                    authState.lastCheck = data.lastCheck;
                    authState.isValid = data.isValid || false;
                }
            }
        } catch (e) {}
    }
    
    function saveState() {
        try {
            localStorage.setItem(AUTH_CONFIG.storageKey, JSON.stringify({
                lastCheck: authState.lastCheck,
                isValid: authState.isValid
            }));
        } catch (e) {}
    }
    
    function checkAuthFromProxy(callback) {
        var url = window.location.origin + AUTH_CONFIG.proxyApi;
        
        var xhr = new XMLHttpRequest();
        xhr.timeout = AUTH_CONFIG.timeout;
        xhr.open('GET', url, true);
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    try {
                        var res = JSON.parse(xhr.responseText);
                        if (res && res.code === 0) {
                            callback(true, res.data, res.api);
                        } else {
                            callback(false, null, null);
                        }
                    } catch (e) {
                        callback(false, null, null);
                    }
                } else {
                    callback(false, null, null);
                }
            }
        };
        xhr.ontimeout = function() {
            callback(false, null, null);
        };
        xhr.onerror = function() {
            callback(false, null, null);
        };
        xhr.send();
    }
    
    function showAuthWarning() {
        if (document.getElementById('js-auth-warning')) {
            return;
        }
        
        var warningDiv = document.createElement('div');
        warningDiv.id = 'js-auth-warning';
        warningDiv.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.95);z-index:999999;display:flex;align-items:center;justify-content:center;font-family:Arial,sans-serif;';
        
        warningDiv.innerHTML = '<div style="background:#fff;border-radius:12px;padding:40px;max-width:500px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.3);">' +
            '<div style="width:80px;height:80px;margin:0 auto 20px;background:linear-gradient(135deg,#FF4560,#E1354F);border-radius:50%;display:flex;align-items:center;justify-content:center;">' +
            '<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>' +
            '</div>' +
            '<h2 style="color:#333;margin:0 0 15px;font-size:24px;">授权验证失败</h2>' +
            '<p style="color:#666;margin:0 0 20px;font-size:14px;line-height:1.6;">系统授权验证未通过，请检查授权码是否正确或联系客服处理</p>' +
            '<div style="display:flex;gap:12px;justify-content:center;">' +
            '<button onclick="location.reload()" style="padding:12px 24px;background:#409EFF;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:14px;">重新验证</button>' +
            '<a href="https://www.ge-bai.cn" target="_blank" style="padding:12px 24px;background:#FF4560;color:#fff;border:none;border-radius:6px;text-decoration:none;font-size:14px;">购买正版</a>' +
            '</div>' +
            '</div>';
        
        document.body.appendChild(warningDiv);
        document.body.style.overflow = 'hidden';
    }
    
    function hideAuthWarning() {
        var warning = document.getElementById('js-auth-warning');
        if (warning) {
            warning.remove();
            document.body.style.overflow = '';
        }
    }
    
    function performAuthCheck(force) {
        var now = Date.now();
        
        if (authState.isChecking) {
            return;
        }
        
        if (!force && authState.isValid && (now - authState.lastCheck < AUTH_CONFIG.minCheckInterval)) {
            return;
        }
        
        authState.isChecking = true;
        
        checkAuthFromProxy(function(success, data, api) {
            authState.isChecking = false;
            authState.lastCheck = now;
            
            if (success) {
                authState.isValid = true;
                hideAuthWarning();
            } else {
                authState.isValid = false;
                showAuthWarning();
            }
            
            saveState();
        });
    }
    
    function startPeriodicCheck() {
        setInterval(function() {
            if (!authState.isValid) {
                performAuthCheck(true);
            }
        }, AUTH_CONFIG.checkInterval);
    }
    
    function init() {
        loadState();
        
        var now = Date.now();
        var needCheck = !authState.isValid || (now - authState.lastCheck > AUTH_CONFIG.minCheckInterval);
        
        if (needCheck) {
            setTimeout(function() {
                performAuthCheck(true);
            }, 2000);
        }
        
        startPeriodicCheck();
        
        window.addEventListener('focus', function() {
            var now = Date.now();
            if (now - authState.lastCheck > AUTH_CONFIG.minCheckInterval) {
                performAuthCheck(false);
            }
        });
    }
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            init();
        });
    } else {
        init();
    }
    
    window.__authCheck = {
        check: performAuthCheck,
        getState: function() {
            return {
                isValid: authState.isValid,
                lastCheck: authState.lastCheck,
                isChecking: authState.isChecking
            };
        }
    };
    
})();
