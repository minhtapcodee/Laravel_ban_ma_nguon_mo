$(document).ready(function () {
    // Khởi tạo intl-tel-input
    const input = document.querySelector("#phoneNumber");
    const iti = window.intlTelInput(input, {
        initialCountry: "auto", // Tự động nhận diện quốc gia
        geoIpLookup: function (callback) {
            // Nhận diện quốc gia tự động bằng địa chỉ IP của người dùng
            $.get("https://ipinfo.io", function () {}, "jsonp").always(
                function (resp) {
                    const countryCode =
                        resp && resp.country ? resp.country : "vn";
                    callback(countryCode);
                }
            );
        },
        separateDialCode: true, // Hiển thị mã quốc gia riêng biệt
        nationalMode: true, // Cho phép người dùng nhập số mà không cần mã quốc gia
        preferredCountries: ["vn"], // Các quốc gia ưu tiên
        utilsScript:
            "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/19.2.14/js/utils.js", // Cần thiết để validate
    });
    new AjaxHandler();
});
