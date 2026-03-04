$.ajaxSetup({
    headers: {
        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
    },
});

// document.addEventListener("DOMContentLoaded", function () {

// });

const defaultToolbar = [
    ["bold", "italic", "underline"],
    [{ list: "ordered" }, { list: "bullet" }],
    ["clean"],
];

const toolbarOptions = [
    ["bold", "italic", "underline", "strike"],
    ["blockquote", "code-block"],
    ["link", "image", "video", "formula"],

    [{ header: 1 }, { header: 2 }],
    [{ list: "ordered" }, { list: "bullet" }, { list: "check" }],
    [{ script: "sub" }, { script: "super" }],
    [{ indent: "-1" }, { indent: "+1" }],

    [{ size: ["small", false, "large", "huge"] }],
    [{ header: [1, 2, 3, 4, 5, 6, false] }],

    [{ color: [] }, { background: [] }],
    [{ font: [] }],
    [{ align: [] }],

    ["clean"],
];

function initializeMultipleQuillEditors(configs) {
    const instances = {};

    configs.forEach(
        ({ editorSelector, inputSelector, toolbarStyle = false }) => {
            let toolbar;

            if (toolbarStyle === true) {
                toolbar = toolbarOptions;
            } else if (Array.isArray(toolbarStyle)) {
                toolbar = toolbarStyle;
            } else {
                toolbar = defaultToolbar;
            }

            const quill = new Quill(editorSelector, {
                theme: "snow",
                modules: { toolbar: toolbar },
            });

            // LOAD VALUE DARI INPUT HIDDEN KE EDITOR QUILL
            const inputEl = document.querySelector(inputSelector);
            if (inputEl && inputEl.value) {
                quill.root.innerHTML = inputEl.value;
            }

            instances[editorSelector] = quill;
            // Tambahkan border error jika editor mengandung error (dari server)
            const errorKey = inputEl?.name;

            // Cek apakah field punya error class dari Laravel
            if (inputEl && inputEl.classList.contains("is-invalid")) {
                const container = document.querySelector(
                    `${editorSelector} .ql-container`,
                );
                if (container) {
                    container.classList.add(
                        "border",
                        "border-danger",
                        "rounded",
                    );
                }
            }
        },
    );

    $("#form_action").on("submit", function () {
        configs.forEach(({ editorSelector, inputSelector }) => {
            const html = instances[editorSelector].root.innerHTML;
            $(inputSelector).val(html);
        });
    });
}

function datepickerInit(context = document) {
    $(context)
        .find(".datepicker")
        .each(function () {
            flatpickr(this, {
                dateFormat: "Y-m-d",
                allowInput: true,
            });
        });
}

function select2Init(context = document) {
    $(context)
        .find(".select2")
        .each(function () {
            const $select = $(this);

            // Destroy terlebih dulu kalau sudah diinit sebelumnya
            if ($select.hasClass("select2-hidden-accessible")) {
                $select.select2("destroy");
            }

            $select.select2({
                dropdownParent: $select.closest(".modal").length
                    ? $select.closest(".modal")
                    : $(document.body),
                theme: "bootstrap-5",
                allowClear: true,
                dropdownPosition: "above",
                width: "100%",
            });
        });
}

function showHud() {
    $("#progressHud").css("display", "flex").hide().fadeIn(200);
}

function hideHud() {
    $("#progressHud").fadeOut(200);
}
function tagsInit(placeholder = "Nama Sub topik; Nama Sub topik") {
    $(".tags").each(function () {
        $(".tags").select2({
            dropdownParent: $(this).closest(".modal"),
            theme: "bootstrap-5",
            tags: true,
            tokenSeparators: [",", ";"],
            placeholder: placeholder,
            width: "100%",
        });
    });
}

function showToast(status = "success", message) {
    const toastEl = document.createElement("div");
    toastEl.className = `bs-toast toast toast-placement-ex top-0 end-0 m-2 ${
        status === "success"
            ? "bg-success"
            : status === "error"
              ? "bg-danger"
              : ""
    }`;
    toastEl.role = "alert";
    toastEl.ariaLive = "assertive";
    toastEl.ariaAtomic = "true";
    toastEl.setAttribute("data-bs-delay", "3000");

    toastEl.innerHTML = `
            <div class="toast-header text-white">
                <i class="icon-base bx bx-bell me-2"></i>
                <div class="me-auto fw-medium">${status.toUpperCase()}</div>
                <small>Now</small>
                <button type="button" class="btn-close btn-close-white bg-danger" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">${message}</div>
`;
    document.getElementById("toastContainer").appendChild(toastEl);

    const toast = new bootstrap.Toast(toastEl);
    toast.show();

    toastEl.addEventListener("hidden.bs.toast", () => {
        toastEl.remove();
    });
}

function handleAction(datatable, onShowAction, onSuccessAction) {
    $(".content-wrapper").on("click", ".action", function (e) {
        e.preventDefault();
        showHud();
        handleAjax(this.href)
            .onSuccess(function (res) {
                hideHud();
                onShowAction && onShowAction(res);
                formFormSubmit("#form_action")
                    .setDataTable(datatable)
                    .onSuccess(function (res) {
                        onSuccessAction && onSuccessAction(res);
                    })
                    .init();
            })
            .execute();
    });
}

function handleDelete(datatable, onSuccessAction) {
    $("#" + datatable).on("click", ".delete", function (e) {
        e.preventDefault();
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!",
        }).then((result) => {
            if (result.isConfirmed) {
                handleAjax(this.href, "DELETE")
                    .onSuccess((res) => {
                        onSuccessAction && onSuccessAction(res);
                        showToast(res.status, res.message);
                        window.LaravelDataTables[datatable].ajax.reload(
                            null,
                            false,
                        );
                    }, false)
                    .execute();
            }
        });
    });
}

function submitLoader(formId = "#form_action") {
    const button = $(formId).find('button[type="submit"]');

    function show() {
        button
            .addClass("btn-load")
            .attr("disabled", true)
            .html(
                '<span class="d-flex align-items-center"><span class="spinner-border spinner-border flex-shrink-0" style="width: 1.2rem; height: 1.2rem"></span><span class="flex-grow-1 ms-2">Loading...</span></span>',
            );
    }

    function hide(text = "Save") {
        button.removeClass("btn-load").removeAttr("disabled").text(text);
    }

    return {
        show,
        hide,
    };
}

function formFormSubmit(selector) {
    function init() {
        const _this = this;
        $(selector).on("submit", function (e) {
            e.preventDefault();
            const _form = this;
            $.ajax({
                url: this.action,
                method: this.method,
                data: new FormData(_form),
                contentType: false,
                processData: false,
                beforeSend: function () {
                    $(_form).find(".is-invalid").removeClass("is-invalid");
                    $(_form).find(".invalid-feedback").remove();

                    submitLoader().show();
                },
                success: (res) => {
                    if (_this.runDefaultSuccessCallback) {
                      $("#basicModal")
                          .find("> div:last-child")
                          .removeClass("scale-100 opacity-100")
                          .addClass("scale-95 opacity-0");

                      setTimeout(() => {
                          $("#basicModal")
                              .addClass("hidden")
                              .removeClass("flex")
                              .html("");
                      }, 200);
                        showToast(res.status, res.message);
                    }

                    if (res.data) {
                        refreshFormConfigTable(
                            res,
                            localStorage.getItem("parent_id"),
                        );
                    }

                    _this.onSuccessCallback && _this.onSuccessCallback(res);
                    _this.dataTableId &&
                        window.LaravelDataTables[_this.dataTableId].ajax.reload(
                            null,
                            false,
                        );
                },
                complete: function () {
                    submitLoader().hide();
                },
                error: function (err) {
                    const errors = err.responseJSON?.errors;

                    if (errors && typeof errors === "object") {
                        for (let [key, message] of Object.entries(errors)) {
                            $(`[name="${key}"]`)
                                .addClass("is-invalid")
                                .parent()
                                .append(
                                    `<div class="invalid-feedback">${message}</div>`,
                                );

                            //handling ungtu editor
                            $(`input[name="${key}"].opsi`).each(function () {
                                if ($(this).hasClass("is-invalid")) {
                                    $(
                                        `#${$(this).attr("name")}-editor`,
                                    ).addClass("border border-danger");
                                }
                            });
                        }
                    }
                    showToast("error", err.responseJSON?.message);
                },
            });
        });
    }

    function onSuccess(cb, runDefault = true) {
        this.onSuccessCallback = cb;
        this.runDefaultSuccessCallback = runDefault;
        return this;
    }

    function setDataTable(id) {
        this.dataTableId = id;
        return this;
    }

    return {
        init,
        onSuccess,
        runDefaultSuccessCallback: true,
        setDataTable,
    };
}

function handleAjax(url, method = "GET", data = {}) {
    function onSuccess(cb, runDefault = true) {
        this.onSuccessCallback = cb;
        this.runDefaultSuccessCallback = runDefault;
        return this;
    }

    function execute() {
        $.ajax({
            url,
            method,
            data,
            success: (res) => {
                if (this.runDefaultSuccessCallback) {
                    const modal = $("#basicModal");

                    modal.html(`
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm modal-close"></div>
    <div class="relative bg-white w-full max-w-2xl mx-4 rounded-3xl shadow-2xl
                transform scale-95 opacity-0 transition-all duration-200">
        ${res}
    </div>
`);

                    modal.removeClass("hidden").addClass("flex");

                    setTimeout(() => {
                        modal
                            .find("> div:last-child")
                            .removeClass("scale-95 opacity-0")
                            .addClass("scale-100 opacity-100");
                    }, 10);
                }
                this.onSuccessCallback && this.onSuccessCallback(res);
            },
            error: function (err) {
                const errors = err.responseJSON?.errors;
                showToast("error", errors);
            },
        });
    }

    function onError(cb) {
        this.onErrorCallback = cb;
        return this;
    }

    return {
        execute,
        onSuccess,
        runDefaultSuccessCallback: true,
        onError,
    };
}

const getGreetingMessage = (name) => {
    const currentTime = new Date();
    const currentHour = currentTime.getHours();

    let greeting;

    if (currentHour >= 5 && currentHour < 12) {
        greeting = "Good Morning 😎";
    } else if (currentHour >= 12 && currentHour < 18) {
        greeting = "Good Afternoon 🌤️";
    } else {
        greeting = "Good Evening 🌙";
    }

    return `${greeting}, ${name}!`;
};

const showGreeting = (name) => {
    const greetingEl = document.querySelector("#greetings");
    if (greetingEl) {
        greetingEl.textContent = getGreetingMessage(name);
    }
};

const hoverScroll = (selector) => {
    const scrollContainer = document.querySelector(selector);
    if (!scrollContainer) return;

    scrollContainer.addEventListener(
        "wheel",
        (e) => {
            if (scrollContainer.scrollWidth > scrollContainer.clientWidth) {
                e.preventDefault();
                scrollContainer.scrollLeft += e.deltaY * 1;
            }
        },
        {
            passive: false,
        },
    );

    $(document).on("click", ".modal-close", function () {
        const modal = $("#basicModal");
        const panel = modal.find("> div:last-child");

        panel
            .removeClass("scale-100 opacity-100")
            .addClass("scale-95 opacity-0");

        setTimeout(() => {
            modal.addClass("hidden").removeClass("flex");
            modal.html("");
        }, 200);
    });
};
