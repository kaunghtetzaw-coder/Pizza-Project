
/* ==========================================
   ADMIN DASHBOARD
========================================== */

document.addEventListener("DOMContentLoaded", () => {

    console.log("Pizza Admin Dashboard Loaded");

});


/* ==========================================
   SIDEBAR SCROLL HINT
========================================== */

(function () {

    function initializeSidebarHint() {

        const menu = document.getElementById('sidebarMenuScroll');
        const hint = document.getElementById('sidebarScrollHint');

        if (!menu || !hint) return;

        function updateScrollHint() {

            const maxScroll = menu.scrollHeight - menu.clientHeight;

            const hasMoreContent = maxScroll > 3;

            const isAtBottom = menu.scrollTop >= maxScroll - 3;

            hint.classList.toggle(
                'is-hidden',
                !hasMoreContent || isAtBottom
            );
        }

        menu.addEventListener('scroll', updateScrollHint, {
            passive: true
        });

        window.addEventListener('resize', updateScrollHint);

        const mutationObserver = new MutationObserver(() => {
            requestAnimationFrame(updateScrollHint);
        });

        mutationObserver.observe(menu, {
            childList: true,
            subtree: true
        });

        if ('ResizeObserver' in window) {

            const resizeObserver = new ResizeObserver(updateScrollHint);

            resizeObserver.observe(menu);

            if (menu.firstElementChild) {
                resizeObserver.observe(menu.firstElementChild);
            }
        }

        updateScrollHint();

        requestAnimationFrame(updateScrollHint);

        setTimeout(updateScrollHint, 300);
        setTimeout(updateScrollHint, 800);
    }

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            initializeSidebarHint
        );

    } else {

        initializeSidebarHint();

    }

})();


/* ==========================================
   SIDEBAR MOBILE TOGGLE
========================================== */

$(document).ready(function () {

    $('.menu-toggle').click(function () {

        $('.sidebar').toggleClass('show');
        $('.sidebar-overlay').toggleClass('show');

    });

    $('.sidebar-overlay').click(function () {

        $('.sidebar').removeClass('show');
        $('.sidebar-overlay').removeClass('show');

    });

});


/* ==========================================
   PRODUCT CREATE IMAGE PREVIEW
========================================== */

const createImageInput = document.querySelector('input[name="image"]');

if (createImageInput) {

    createImageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        const preview = document.querySelector('.image-preview');

        if (!preview) return;

        const reader = new FileReader();

        reader.onload = function (e) {

            preview.innerHTML = `
                <img src="${e.target.result}"
                     class="w-100 h-100 rounded-4"
                     style="object-fit:cover;">
            `;

        };

        reader.readAsDataURL(file);

    });

}


/* ==========================================
   PRODUCT UPDATE IMAGE PREVIEW
========================================== */

const updateImageInput = document.querySelector('input[name="image"]');

if (updateImageInput) {

    updateImageInput.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) return;

        const previewImage = document.getElementById('previewImage');

        if (!previewImage) return;

        const reader = new FileReader();

        reader.onload = function (e) {

            previewImage.src = e.target.result;

        };

        reader.readAsDataURL(file);

    });

}
