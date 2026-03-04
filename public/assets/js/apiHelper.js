window.ApiHelper = {
    fetchAll: function (url, callback, _form = null, options = {}) {
        $.ajax({
            url: url,
            type: "GET",
            headers: buildHeaders(options.headers),
            dataType: options.dataType || "json",
            beforeSend: function () {
                clearValidation(_form);
                if (typeof options.onLoading === "function") {
                    options.onLoading(true);
                }
            },
            success: function (res) {
                if (typeof options.onLoading === "function") {
                    options.onLoading(false);
                }
                callback(res);
            },
            error: function (xhr) {
                if (typeof options.onLoading === "function") {
                    options.onLoading(false);
                }
                handleAjaxError(xhr, _form);
            },
        });
    },

    createData: function (url, data, callback, _form = null, options = {}) {
        $.ajax({
            url: url,
            method: "POST",
            data: data,
            processData: false,
            contentType: false,
            headers: buildHeaders(options.headers),
            dataType: options.dataType || "json",
            beforeSend: function () {
                clearValidation(_form);
                if (typeof options.onLoading === "function") {
                    options.onLoading(true);
                }
            },
            success: function (res) {
                if (typeof options.onLoading === "function") {
                    options.onLoading(false);
                }
                callback(res);
            },
            error: function (xhr) {
                if (typeof options.onLoading === "function") {
                    options.onLoading(false);
                }
                handleAjaxError(xhr, _form);
            },
        });
    },

    updateData: function (url, id, data, callback, _form = null, options = {}) {
        $.ajax({
            url: id ? `${url}/${id}` : url,
            type: "PUT",
            data: data,
            processData: false,
            contentType: false,
            headers: buildHeaders(options.headers),
            dataType: options.dataType || "json",
            beforeSend: function () {
                clearValidation(_form);
                if (typeof options.onLoading === "function") {
                    options.onLoading(true);
                }
            },
            success: function (res) {
                if (typeof options.onLoading === "function") {
                    options.onLoading(false);
                }
                callback(res);
            },
            error: function (xhr) {
                if (typeof options.onLoading === "function") {
                    options.onLoading(false);
                }
                handleAjaxError(xhr, _form);
            },
        });
    },

    deleteData: function (url, data, callback, _form = null, options = {}) {
        $.ajax({
            url: url,
            type: "DELETE",
            data,
            headers: buildHeaders(options.headers),
            dataType: options.dataType || "json",
            beforeSend: function () {
                clearValidation(_form);
                if (typeof options.onLoading === "function") {
                    options.onLoading(true);
                }
            },
            success: function (res) {
                if (typeof options.onLoading === "function") {
                    options.onLoading(false);
                }
                callback(res);
            },
            error: function (xhr) {
                if (typeof options.onLoading === "function") {
                    options.onLoading(false);
                }
                handleAjaxError(xhr, _form);
            },
        });
    },
};

function buildHeaders(custom = {}) {
    return Object.assign(
        {
            "x-parent-id": localStorage.getItem("parent_id") || "",
        },
        custom
    );
}

function clearValidation(_form) {
    if (!_form) return;
    $(_form).find(".is-invalid").removeClass("is-invalid");
    $(_form).find(".invalid-feedback").remove();
}

function handleAjaxError(xhr, _form = null) {
    console.error("AJAX Error:", xhr);

    if (xhr.status === 419) {
        alert("CSRF token mismatch (419). Please refresh the page.");
        return;
    }

    const errors = xhr.responseJSON?.errors;
    if (errors && _form) {
        for (let [key, messages] of Object.entries(errors)) {
            let $input = $(_form).find(`[name="${key}"]`);
            if (!$input.length) continue;

            let message = Array.isArray(messages) ? messages[0] : messages;

            $input.addClass("is-invalid");

            let inputType = $input.attr("type");

            if (inputType === "radio" || inputType === "checkbox") {
                let $wrapper = $input.closest(
                    ".form-group, .mb-3, .form-check-group"
                );
                if ($wrapper.find(".invalid-feedback").length === 0) {
                    $wrapper.append(
                        `<div class="invalid-feedback d-block">${message}</div>`
                    );
                }
            } else {
                if ($input.parent().find(".invalid-feedback").length === 0) {
                    $input
                        .parent()
                        .append(
                            `<div class="invalid-feedback">${message}</div>`
                        );
                }
            }

            $(`input[name="${key}"].opsi`).each(function () {
                if ($(this).hasClass("is-invalid")) {
                    $(`#${$(this).attr("name")}-editor`).addClass(
                        "border border-danger"
                    );
                }
            });
        }
    }

    if (xhr.responseJSON?.message) {
        showToast("error", xhr.responseJSON.message);
    } else {
        showToast("error", "An error occurred, check the console for details.");
    }
}
