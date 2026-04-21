document.addEventListener('DOMContentLoaded', function () {

    const input = document.querySelector('.wd-search-form input[name="s"]');

    if (!input) return;

    input.addEventListener('invalid', function () {
        this.setCustomValidity('Vui lòng nhập từ khóa tìm kiếm');
    });

    input.addEventListener('input', function () {
        this.setCustomValidity('');
    });

});

document.addEventListener("DOMContentLoaded", function () {
    const select = document.querySelector('.woocommerce-ordering select');

    if (!select) return;

    select.addEventListener('change', function (e) {
        e.preventDefault();

        const url = new URL(window.location.href);
        url.searchParams.set('orderby', this.value);

        // Nếu theme có PJAX (Woodmart thường có)
        if (window.jQuery && jQuery.pjax) {
            jQuery.pjax({
                url: url.toString(),
                container: '.wd-page-content',
                fragment: '.wd-page-content'
            });
        } else {
            // fallback AJAX đơn giản
            fetch(url)
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    const newContent = doc.querySelector('.wd-page-content');
                    const currentContent = document.querySelector('.wd-page-content');

                    if (newContent && currentContent) {
                        currentContent.innerHTML = newContent.innerHTML;
                    }
                });
        }
    });
});

document.addEventListener("click", function(e) {
    if (e.target.classList.contains("copy-product-link")) {
        e.preventDefault();

        const link = e.target.getAttribute("data-link");

        navigator.clipboard.writeText(link).then(() => {
            e.target.innerText = " copy!";
        }).catch(() => {
            alert("Không copy được");
        });
    }
});

document.addEventListener("DOMContentLoaded", function () {
    const tabs = document.querySelectorAll('.wc-tabs a');

    tabs.forEach(tab => {
        tab.addEventListener('click', function (e) {
            e.preventDefault(); // ❌ chặn nhảy

            const target = document.querySelector(this.getAttribute('href'));

            // kích hoạt tab (giữ logic WooCommerce)
            const li = this.closest('li');

            li.parentNode.querySelectorAll('li').forEach(el => {
                el.classList.remove('active');
            });

            li.classList.add('active');

            document.querySelectorAll('.woocommerce-Tabs-panel').forEach(panel => {
                panel.style.display = 'none';
            });

            if (target) {
                target.style.display = 'block';
            }
        });
    });
});

// document.addEventListener('contextmenu', function(e) {
//   e.preventDefault();
// });

document.addEventListener("DOMContentLoaded", function () {
    const btn = document.querySelector('.wd-btn-back span');
    if (!btn) return;

    const lang = document.documentElement.lang.toLowerCase();

    if (lang.includes('vi')) {
        btn.textContent = 'Quay lại trang sản phẩm';
    } else {
        btn.textContent = 'Back to products';
    }
});