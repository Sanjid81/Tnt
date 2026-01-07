import "./styles/tailwind.css";

document.addEventListener("DOMContentLoaded", () => {
    const hamburger = document.getElementById("hamburger");
    const mobileMenu = document.getElementById("mobileMenu");

    if (hamburger && mobileMenu) {
        hamburger.addEventListener("click", () => {
            hamburger.classList.toggle("active");
            mobileMenu.classList.toggle("max-h-[calc(100vh-103px)]");
            mobileMenu.classList.toggle("opacity-100");
            mobileMenu.classList.toggle("visible");

            document.body.style.overflow = mobileMenu.classList.contains("max-h-[calc(100vh-103px)]") ? "hidden" : "auto";
        });
    }

    // Submenu toggle (works for both desktop hover and mobile click)
    const menuItemsWithChildren = document.querySelectorAll(".menu-item-has-children");

    menuItemsWithChildren.forEach((item) => {
        const link = item.querySelector("a");
        const submenu = item.querySelector(".sub-menu");

        if (!submenu) return;

        link.addEventListener("click", (e) => {
            // Only prevent default on mobile
            if (window.innerWidth < 1024) {
                e.preventDefault();
                item.classList.toggle("active");

                if (item.classList.contains("active")) {
                    submenu.style.maxHeight = submenu.scrollHeight + "px";
                } else {
                    submenu.style.maxHeight = null;
                }
            }
        });

        // Reset on window resize (optional improvement)
        window.addEventListener("resize", () => {
            if (window.innerWidth >= 1024) {
                submenu.style.maxHeight = null;
                item.classList.remove("active");
            }
        });
    });
});