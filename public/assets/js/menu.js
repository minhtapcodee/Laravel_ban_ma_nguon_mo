$(document).ready(function () {
    // Lấy URL đầy đủ và path hiện tại
    let currentURL = window.location.href;
    let currentPath = window.location.pathname;

    $("#menu a").each(function () {
        let linkURL = $(this).attr("href");

        // Kiểm tra nếu URL của thẻ <a> khớp với URL hiện tại hoặc path hiện tại
        if (linkURL === currentURL || linkURL === currentPath) {
            $(this).removeClass("text-gray-700 hover:text-black hover:bg-gray-50 rounded").addClass("hover:text-white hover:bg-blue-500 bg-blue-500 rounded-xl text-white");
        }
    });
});
