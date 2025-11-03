class UserProfile {
    constructor(clientID = null) {
        this.toast = Swal.mixin({
            toast: true,
            position: "top",
            customClass: {
                popup: "colored-toast",
            },
            showConfirmButton: false,
            timer: 1500,
            timerProgressBar: true,
        });
        this.clientID = clientID;
        this.csrfToken = $('meta[name="csrf-token"]').attr("content");
        this.init();
    }

    init() {
        $("#editBtn").click(() => this.toggleEditMode());
        $("#saveBtn").click(() => this.saveProfile());
        $("#avatarDisplay").click((event) => this.selectAvatar(event));
        $("#avatarInput").change((event) => this.uploadAvatar(event));
        $("#editSecurityButton").click(() => this.toggleEditSecurity());
        $("#cancelEditSecurity").click(() => this.toggleCancelSecurity());
        $("#cancelEditSecurity").click(() => this.toggleCancelSecurity());
        $("#changePasswordForm").on("submit", (e) => this.updatepassword(e));
    }

    toggleEditSecurity() {
        $("#tabEditSecurity").removeClass("hidden");
        $("#tabSecurity").addClass("hidden");
    }

    toggleCancelSecurity() {
        $("#tabSecurity").removeClass("hidden");
        $("#tabEditSecurity").addClass("hidden");
    }

    toggleEditMode() {
        $(
            "#nameDisplay, #emailDisplay, #phoneDisplay, #nameInput, #emailInput, #phoneInput, #saveBtn, #editBtn"
        ).toggleClass("hidden");
        $("#nameInput").val($("#nameDisplay").text());
        $("#emailInput").val($("#emailDisplay").text());
        $("#phoneInput").val($("#phoneDisplay").text());
    }

    updatepassword(e) {
        e.preventDefault();
        this.sendRequest(
            "/api/profile/change-password",
            $(e.currentTarget).serialize(),
            () => {
                this.toggleCancelSecurity();
            }
        );
    }
    saveProfile() {
        const data = {
            _token: this.csrfToken,
            fullname: $("#nameInput").val(),
            email: $("#emailInput").val(),
            phone: $("#phoneInput").val(),
        };
        this.sendRequest("/api/profile/change-info", data, () => {
            $("#nameDisplay").text(data.fullname);
            $("#emailDisplay").text(data.email);
            $("#phoneDisplay").text(data.phone);
            this.toggleEditMode();
        });
    }

    selectAvatar(event) {
        event.stopPropagation();
        $("#avatarInput").click();
    }

    uploadAvatar(event) {
    const file = event.target.files[0];
    if (!file) return;

    $("#loadingSpinner").removeClass("hidden");

    // Xem trước ảnh trước khi upload
    const reader = new FileReader();
    reader.onload = (e) => $("#avatarDisplay img").attr("src", e.target.result);
    reader.readAsDataURL(file);

    const formData = new FormData();
    formData.append("avatar", file);
    formData.append("_token", this.csrfToken);

    $.ajax({
        url: "/api/profile/upload-avatar",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: (res) => {
            if (res.status === "success") {
                this.toast.fire({ icon: "success", title: res.message });
                $("#avatarDisplay img").attr("src", res.url);
            } else {
                this.toast.fire({ icon: "error", title: res.message });
            }
        },
        error: (err) => {
            let msg = "Có lỗi xảy ra.";
            if (err.responseJSON && err.responseJSON.message) {
                msg = err.responseJSON.message;
            }
            this.toast.fire({ icon: "error", title: msg });
        },
        complete: () => {
            $("#loadingSpinner").addClass("hidden");
        }
    });
}

    handleAvatarUploadSuccess(response) {
        if (!response.success) {
            return this.toast.fire({
                icon: "error",
                title: "Error uploading image to Imgur.",
            });
        }
        const imgUrl = response.data.link;
        this.sendRequest(
            "/api/profile/change-avatar",
            {
                _token: this.csrfToken,
                avatar: imgUrl,
            },
            () => {
                $("#avatarDisplay img").attr("src", imgUrl);
            }
        );
    }

    sendRequest(url, data, onSuccess) {
        $.post(url, data, (res) => {
            this.toast.fire({
                icon: res.status,
                title: res.message,
            });
            if (res.status === "success") {
                onSuccess();
                if (res.redirect)
                    setTimeout(
                        () => (window.location.href = res.redirect),
                        700
                    );
            }
        }).fail((req) => {
            let msg = "Lỗi không xác định";
            if (req.status === 404) msg = "Lỗi 404: Không tìm thấy tài nguyên";
            else if (req.status === 500) msg = "Lỗi máy chủ (500)";
            else if (req.responseText) {
                try {
                    msg = JSON.parse(req.responseText).message || msg;
                } catch {}
            }
            this.toast.fire({
                icon: "error",
                title: msg,
            });
        });
    }
}
