class AjaxHandler {
    constructor(selector = '[submit-ajax="true"]') {
        this.selector = selector;
        this.toast = Swal.mixin({
            toast: true,
            position: "top",
            customClass: { popup: "colored-toast" },
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
        });
        this.init();
    }

    getIconColor(status) {
        const colors = {
            success: "green",
            error: "red",
            warning: "orange",
            info: "blue",
        };
        return colors[status] || "gray";
    }

    setLoadingState(button, form, isLoading) {
        if (!button || button.data("loading") === "not") return; // Nếu loading = false thì bỏ qua

        button.prop("disabled", isLoading);

        if (isLoading) {
            button
                .data("original-text", button.html())
                .html(
                    '<div class="flex items-center justify-center w-full space-x-2"><i class="fas fa-spinner fa-spin"></i> <span>Đang xử lý...</span></div>'
                );
            form?.find("input, textarea, select, button").prop(
                "disabled",
                true
            );
        } else {
            button.html(button.data("original-text"));
            form?.find("input, textarea, select, button").prop(
                "disabled",
                false
            );
        }
    }

    sendRequest(url, method = "GET", data = null, button = null, form = null) {
        this.setLoadingState(button, form, true);

        let isFormData = data instanceof FormData; // Kiểm tra nếu `data` là FormData

        $.ajax({
            url,
            type: method,
            data: data,
            processData: !isFormData, // Nếu là FormData thì không xử lý
            contentType: isFormData ? false : "application/x-www-form-urlencoded; charset=UTF-8",
            dataType: "json",
            success: (res) => {
                let status = res?.status || "error";
                let msg = res?.message || "Lỗi dữ liệu từ API";
                this.toast.fire({
                    icon: status,
                    title: msg,
                    iconColor: this.getIconColor(status),
                });

                if (status === "success" && res?.redirect) {
                    if (res.redirect === "RELOAD") {
                        window.location.reload();
                    } else {
                        setTimeout(() => {
                            window.location.href = encodeURI(res.redirect);
                        }, 700);
                    }
                } else {
                    this.setLoadingState(button, form, false);
                }
            },
            error: (req) => {
                let status = "error",
                    msg = "Lỗi không xác định";
                if (req.status === 404)
                    msg = "Lỗi 404: Không tìm thấy tài nguyên";
                else if (req.status === 500) msg = "Lỗi máy chủ (500)";
                else if (req.responseText) {
                    try {
                        let err = JSON.parse(req.responseText);
                        status = err?.status || "error";
                        msg = err?.message || msg;
                    } catch { }
                }
                this.toast.fire({
                    icon: status,
                    title: msg,
                    iconColor: this.getIconColor(status),
                });
                this.setLoadingState(button, form, false);
            },
        });
    }

    init() {
        $(document).on("submit", this.selector, (e) => {
            e.preventDefault();
            let form = $(e.currentTarget),
                button = form.find('button[type="submit"]').last();


            // Kiểm tra form có input file không, nếu có thì dùng FormData
            let formData = new FormData(form[0]);

            this.sendRequest(
                form.attr("action"),
                form.attr("method"),
                formData,
                button,
                form
            );
        });
    }
}
