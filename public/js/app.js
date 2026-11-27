/* Small UI helpers (the only JavaScript the Laravel version still needs). */

// ---------- toast (student portal) ----------
function showToast(msg) {
    var t = document.querySelector(".toast");
    if (!t) { t = document.createElement("div"); t.className = "toast"; document.body.appendChild(t); }
    t.textContent = msg;
    requestAnimationFrame(function () { t.classList.add("show"); });
    clearTimeout(showToast._timer);
    showToast._timer = setTimeout(function () { t.classList.remove("show"); }, 2200);
}

// ---------- confirm popup (student portal look) ----------
function confirmDialog(opts) {
    var overlay = document.createElement("div");
    overlay.className = "modal-overlay";
    var box = document.createElement("div");
    box.className = "modal";
    box.setAttribute("role", "dialog");
    box.innerHTML =
        '<div class="modal-icon"><i class="fa-solid fa-triangle-exclamation"></i></div><h2></h2><p></p>' +
        '<div class="modal-actions"><button type="button" class="no-btn">Cancel</button><button type="button" class="yes-btn"></button></div>';
    box.querySelector("h2").textContent = opts.title || "Are you sure?";
    box.querySelector("p").textContent = opts.message || "";
    box.querySelector(".yes-btn").textContent = opts.confirmText || "Yes";
    overlay.appendChild(box);
    document.body.appendChild(overlay);
    requestAnimationFrame(function () { overlay.classList.add("show"); });

    function close() {
        overlay.classList.remove("show");
        document.removeEventListener("keydown", onKey);
        setTimeout(function () { overlay.remove(); }, 250);
    }
    function onKey(e) { if (e.key === "Escape") close(); }
    document.addEventListener("keydown", onKey);
    box.querySelector(".no-btn").addEventListener("click", close);
    overlay.addEventListener("click", function (e) { if (e.target === overlay) close(); });
    box.querySelector(".yes-btn").addEventListener("click", function () { close(); if (opts.onConfirm) opts.onConfirm(); });
}

document.addEventListener("DOMContentLoaded", function () {
    var student = document.body.classList.contains("portal-student");
    var teacher = document.body.classList.contains("portal-teacher");

    // <form data-confirm="Message"> asks before submitting
    document.querySelectorAll("form[data-confirm]").forEach(function (form) {
        form.addEventListener("submit", function (e) {
            if (form.dataset.confirmed) return;
            e.preventDefault();
            var msg = form.dataset.confirm;
            if (student || teacher) {
                confirmDialog({
                    title: form.dataset.confirmTitle || "Are you sure?",
                    message: msg,
                    confirmText: form.dataset.confirmText || "Yes",
                    onConfirm: function () { form.dataset.confirmed = "1"; form.submit(); }
                });
            } else if (window.confirm(msg)) {
                form.dataset.confirmed = "1";
                form.submit();
            }
        });
    });

    // flash message -> toast (student) or auto-hide banner (admin / teacher)
    var flash = document.querySelector("[data-flash]");
    if (flash) {
        if (student) { showToast(flash.dataset.flash); flash.remove(); }
        else { setTimeout(function () { flash.style.display = "none"; }, 4500); }
    }

    // classwork accordion (student class page)
    document.querySelectorAll(".work-head").forEach(function (h) {
        h.addEventListener("click", function () {
            var w = h.parentElement;
            w.classList.toggle("open");
            h.setAttribute("aria-expanded", w.classList.contains("open"));
        });
    });
    var open = document.querySelector(".work.open");
    if (open) open.scrollIntoView({ block: "center" });

    // Clicking a class card opens that class's attendance page.
    // Clicks on the controls inside the card (selects, buttons, links) are left alone.
    document.addEventListener("click", function (e) {
        if (!teacher || !e.target.closest) return;
        var card = e.target.closest("[data-class-url]");
        if (!card) return;
        if (e.target.closest("a, button, select, option, input, textarea, label, .attendance-actions")) return;
        window.location.href = card.dataset.classUrl;
    });
});
