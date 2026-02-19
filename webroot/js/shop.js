document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("search-toggle");
    const box = document.getElementById("search-box");

    toggle.addEventListener("click", () => {
        box.classList.toggle("hidden");
    });
});

document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('nav-search-toggle');
            const panel = document.getElementById('nav-search-panel');
            toggleBtn.addEventListener('click', function() {
                panel.classList.toggle('hidden');
            });
        });


document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.getElementById('nav-search-toggle');
    const panel = document.getElementById('nav-search-panel');

    toggleBtn.addEventListener('click', function() {
        panel.classList.toggle('show');
    });
});

document.addEventListener("DOMContentLoaded", function () {
    const cart = document.getElementById("floatingCart");

    let isDragging = false;
    let offsetX, offsetY;

    cart.addEventListener("mousedown", function (e) {
        isDragging = true;
        offsetX = e.clientX - cart.offsetLeft;
        offsetY = e.clientY - cart.offsetTop;
        cart.style.transition = "none";
    });

    document.addEventListener("mousemove", function (e) {
        if (!isDragging) return;

        cart.style.left = (e.clientX - offsetX) + "px";
        cart.style.top = (e.clientY - offsetY) + "px";
        cart.style.right = "auto";
    });

    document.addEventListener("mouseup", function () {
        if (isDragging) {
            isDragging = false;
            cart.style.transition = "all 0.2s ease";

            // Save position
            localStorage.setItem("cartPosition", JSON.stringify({
                left: cart.style.left,
                top: cart.style.top
            }));
        }
    });

    // Restore position on page load
    const savedPosition = JSON.parse(localStorage.getItem("cartPosition"));
    if (savedPosition) {
        cart.style.left = savedPosition.left;
        cart.style.top = savedPosition.top;
        cart.style.right = "auto";
    }
});






