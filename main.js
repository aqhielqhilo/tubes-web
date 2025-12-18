// assets/main.js

function getCookie(name) {
    const value = "; " + document.cookie;
    const parts = value.split("; " + name + "=");
    if (parts.length === 2) {
        return parts.pop().split(";").shift();
    }
    return null;
}

function setCookie(name, value, days) {
    let expires = "";
    if (days) {
        const date = new Date();
        date.setTime(date.getTime() + days*24*60*60*1000);
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + encodeURIComponent(value) + expires + "; path=/";
}

document.addEventListener('DOMContentLoaded', function () {
    // Character counter textarea
    const textareas = document.querySelectorAll('textarea[data-char-counter]');
    textareas.forEach(function (ta) {
        const targetId    = ta.getAttribute('data-char-counter');
        const counterSpan = document.getElementById(targetId);
        if (!counterSpan) return;

        const max = ta.getAttribute('maxlength') ? parseInt(ta.getAttribute('maxlength'), 10) : 300;

        function updateCounter() {
            const len = ta.value.length;
            counterSpan.textContent = len.toString();
            // optional: warna kalau mendekati batas
            if (len > max * 0.8) {
                counterSpan.style.fontWeight = '600';
            } else {
                counterSpan.style.fontWeight = '400';
            }
        }

        ta.addEventListener('input', updateCounter);
        updateCounter();
    });

    // Tombol copy link
    const copyBtn = document.getElementById('copy-link');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            const targetId = copyBtn.getAttribute('data-target');
            const input    = document.getElementById(targetId);
            const status   = document.getElementById('copy-status');
            if (!input) return;

            const text = input.value;

            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(function () {
                    if (status) {
                        status.textContent = "Link disalin ke clipboard.";
                    } else {
                        alert('Link disalin.');
                    }
                }).catch(function () {
                    input.select();
                    document.execCommand('copy');
                    if (status) {
                        status.textContent = "Link disalin (fallback).";
                    } else {
                        alert('Link disalin.');
                    }
                });
            } else {
                input.select();
                document.execCommand('copy');
                if (status) {
                    status.textContent = "Link disalin.";
                } else {
                    alert('Link disalin.');
                }
            }
        });
    }

    // Theme switcher (light/dark) pakai cookie
    const themeToggle = document.getElementById('theme-toggle');
    const body        = document.body;

    function applyTheme(theme) {
        body.classList.remove('theme-light', 'theme-dark');
        if (theme === 'dark') {
            body.classList.add('theme-dark');
        } else {
            body.classList.add('theme-light');
        }
    }

    const savedTheme = getCookie('theme');
    if (savedTheme) {
        applyTheme(savedTheme);
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            const isDark  = body.classList.contains('theme-dark');
            const newThem = isDark ? 'light' : 'dark';
            applyTheme(newThem);
            setCookie('theme', newThem, 365);
        });
    }

    function copyLink() {
    const input = document.getElementById("uniqueLink");
    navigator.clipboard.writeText(input.value);
    alert("Link berhasil disalin!");
}

});
