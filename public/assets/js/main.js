$(document).ready(function () {
    // ---------------- Sidebar Toggle ----------------
    $("#toggle-menu").click((e) => {
        e.stopPropagation(); // Ngăn click lan ra document
        $("#sidebar").toggleClass("left-[-140rem] left-0");
        $("body").toggleClass("overflow-hidden"); // Ngăn cuộn khi sidebar mở
    });

    // Đóng sidebar khi click ngoài
    $(document).click(function (e) {
        var sidebar = $("#sidebar");
        if (!sidebar.is(e.target) && sidebar.has(e.target).length === 0) {
            sidebar.addClass("left-[-140rem]").removeClass("left-0");
            $("body").removeClass("overflow-hidden"); // Khôi phục cuộn
        }
    });

    // Ngăn sự kiện click trong sidebar lan ra document
    $("#sidebar").click(function (e) {
        e.stopPropagation();
    });

    // ---------------- Dropdown Toggle ----------------
    $(".dropdown-toggle").click(function (e) {
        e.preventDefault(); // Ngăn chặn chuyển trang

        const $submenu = $(this).next("ul");
        $submenu.slideToggle(200);

        const $icon = $(this).find(
            "i.fas.fa-chevron-right, i.fas.fa-chevron-down"
        );
        $icon.toggleClass("fa-chevron-right fa-chevron-down");
    });

    $(".dropdown-btn").click(function () {
        var dropdownMenu = $(this).next(".dropdown-menu");
        $(".dropdown-menu").not(dropdownMenu).addClass("hidden");
        dropdownMenu.toggleClass("hidden");
    });

    // Ẩn dropdown khi click ra ngoài
    $(document).click(function (e) {
        if (!$(e.target).closest(".dropdown-container").length) {
            $(".dropdown-menu").addClass("hidden");
        }
    });

    // ---------------- Owl Carousel ----------------
    if ($(".owl-carousel").length) {
        $(".owl-carousel").owlCarousel({
            loop: true,
            margin: 10,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            responsiveClass: true,
            responsive: {
                0: {
                    items: 1,
                    nav: false,
                },
                600: {
                    items: 2,
                    nav: false,
                },
                1000: {
                    items: 3,
                    nav: true,
                    loop: true,
                },
            },
        });
    }

    // ---------------- Swiper ----------------
    if (typeof Swiper !== "undefined") {
        new Swiper(".swiper", {
            loop: true,
            spaceBetween: 20,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
        });
    }

    console.log("✅ Main.js loaded successfully");
});

// ---------------- Utility Function ----------------
function number_format(number) {
    return number.toLocaleString("vi-VN");
}
