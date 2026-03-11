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
                        "border-red-500",
                        "rounded-lg",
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
                dropdownParent: $select.closest("#basicModal").length
                    ? $select.closest("#basicModal")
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
            dropdownParent: $(this).closest("#basicModal"),
            theme: "bootstrap-5",
            tags: true,
            tokenSeparators: [",", ";"],
            placeholder: placeholder,
            width: "100%",
        });
    });
}

function showToast(status = "success", message = "") {
    const icons = {
        success: `
        <div class="inline-flex items-center justify-center shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg">
            ✓
        </div>`,

        error: `
        <div class="inline-flex items-center justify-center shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg">
            ✕
        </div>`,

        warning: `
        <div class="inline-flex items-center justify-center shrink-0 w-8 h-8 text-yellow-500 bg-yellow-100 rounded-lg">
            !
        </div>`,
    };

    const id = "toast-" + Date.now();

    const toast = `
<div id="${id}" 
class="flex items-start w-full max-w-xs p-4 text-gray-500 bg-white rounded-lg shadow-sm" 
role="alert">
        
    ${icons[status] ?? icons.success}

    <div class="ms-3 text-sm font-normal flex-1 min-w-0 break-words">
        ${message}
    </div>

    <button type="button"
        class="ms-auto text-gray-400 hover:text-gray-900 rounded-lg p-1.5 inline-flex items-center justify-center h-8 w-8"
        onclick="document.getElementById('${id}').remove()">
        ✕
    </button>

</div>
`;

    $("#toastContainer").append(toast);
    setTimeout(() => {
        $("#" + id).remove();
    }, 3000);
}

$(document).on("click", ".toast-close", function () {
    $(this).closest("div").remove();
});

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

        const url = this.href;

        showConfirmModal(() => {
            handleAjax(url, "DELETE")
                .onSuccess((res) => {
                    onSuccessAction && onSuccessAction(res);
                    showToast(res.status, res.message);

                    window.LaravelDataTables[datatable].ajax.reload(
                        null,
                        false,
                    );
                }, false)
                .execute();
        });
    });
}
function showConfirmModal(onConfirm) {
    const modal = $("#confirmModal");

    modal.html(`
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transform transition-all scale-95 opacity-0"
             id="confirmModalPanel">

            <h2 class="text-lg font-bold text-zinc-900 mb-2">
                Confirm Delete
            </h2>

            <p class="text-sm text-zinc-500 mb-6">
                This action cannot be undone.
            </p>

            <div class="flex justify-end gap-3">
                <button id="cancelConfirm"
                    class="px-4 py-2 bg-zinc-100 hover:bg-zinc-200 rounded-xl text-sm font-medium transition">
                    Cancel
                </button>

                <button id="confirmDelete"
                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-bold transition">
                    Delete
                </button>
            </div>
        </div>
    `);

    modal.removeClass("hidden").addClass("flex");
    setTimeout(() => {
        $("#confirmModalPanel")
            .removeClass("scale-95 opacity-0")
            .addClass("scale-100 opacity-100");
    }, 10);
    $("#cancelConfirm").on("click", closeConfirmModal);
    modal.on("click", function (e) {
        if (e.target === this) closeConfirmModal();
    });
    $("#confirmDelete").on("click", function () {
        closeConfirmModal();
        onConfirm && onConfirm();
    });
}

function closeConfirmModal() {
    $("#confirmModalPanel")
        .removeClass("scale-100 opacity-100")
        .addClass("scale-95 opacity-0");

    setTimeout(() => {
        $("#confirmModal").addClass("hidden").html("");
    }, 200);
}

function showConfirmApproveModal(onConfirm) {
    const modal = $("#confirmModal");

    modal.html(`
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6 transform transition-all scale-95 opacity-0"
             id="confirmModalPanel">
            <h2 class="text-lg font-bold text-zinc-900 mb-2">
                Approve User
            </h2>
            <p class="text-sm text-zinc-500 mb-6">
                Are you sure you want to approve this user?
            </p>
            <div class="flex justify-end gap-3">
                <button id="cancelConfirm"
                    class="px-4 py-2 bg-zinc-100 hover:bg-zinc-200 rounded-xl text-sm font-medium transition">
                    Cancel
                </button>
                <button id="confirmApprove"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-bold transition">
                    Approve
                </button>
            </div>
        </div>
    `);

    modal.removeClass("hidden").addClass("flex");
    setTimeout(() => {
        $("#confirmModalPanel")
            .removeClass("scale-95 opacity-0")
            .addClass("scale-100 opacity-100");
    }, 10);

    $("#cancelConfirm").on("click", closeConfirmModal);
    modal.on("click", function (e) {
        if (e.target === this) closeConfirmModal();
    });
    $("#confirmApprove").on("click", function () {
        closeConfirmModal();
        onConfirm && onConfirm();
    });
}

function handleApprove(datatable, onSuccessAction) {
    $("#" + datatable).on("click", ".approve", function (e) {
        e.preventDefault();
        let url = this.href;
        showConfirmApproveModal(() => {
            handleAjax(url, "PATCH")
                .onSuccess((res) => {
                    onSuccessAction && onSuccessAction(res);
                    showToast(res.status, res.message);
                    $("#" + datatable)
                        .DataTable()
                        .ajax.reload(null, false);
                }, false)
                .execute();
        });
    });
}

function submitLoader(formId = "#form_action") {
    const button = $(formId).find('button[type="submit"]');

    function show() {
        button.attr("disabled", true).html(`
                <span class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white"
                        xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24">
                        <circle class="opacity-25"
                            cx="12" cy="12" r="10"
                            stroke="currentColor"
                            stroke-width="4"></circle>
                        <path class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8v8H4z">
                        </path>
                    </svg>
                    Loading...
                </span>
            `);
    }

    function hide(text = "Save") {
        button.removeAttr("disabled").text(text);
    }

    return { show, hide };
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
                    $(_form)
                        .find(".border-red-500")
                        .removeClass(
                            "border border-red-500 focus:border-red-500 focus:ring-red-500",
                        );
                    $(_form).find(".text-red-500").remove();

                    submitLoader().show();
                },
                success: (res) => {
                    if (_this.runDefaultSuccessCallback) {
                        $("#basicModal").addClass("hidden").html("");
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
                                .addClass(
                                    "border border-red-500 focus:border-red-500 focus:ring-red-500",
                                )
                                .after(
                                    `<p class="mt-1 text-sm text-red-500">${message}</p>`,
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
                    modal.removeClass("hidden").addClass("flex").html(res);
                }
                this.onSuccessCallback && this.onSuccessCallback(res);
            },
            error: function (err) {
                let message =
                    err.responseJSON?.message ||
                    Object.values(err.responseJSON?.errors || {})
                        .flat()
                        .join(", ") ||
                    "Something went wrong";

                showToast("error", message);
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


$(document).ready(function () {
    $(document).on("click", ".modal-close", function () {
        $("#basicModal").removeClass("flex").addClass("hidden").html("");
    });
});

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
};

function applyGlobalDataTableStyle(tableId) {
    const wrapper = $("#" + tableId).closest(".dataTables_wrapper");

    // Header
    $("#" + tableId + " thead tr").addClass(
        "bg-zinc-50 border-b border-zinc-200",
    );

    // Body
    $("#" + tableId + " tbody").addClass("divide-y divide-zinc-100");

    $("#" + tableId + " tbody tr").addClass(
        "hover:bg-zinc-50/50 transition-colors",
    );

    $("#" + tableId + " tbody td").addClass("px-6 py-4 text-sm text-zinc-600");

    $("#" + tableId + " tbody td.dataTables_empty").addClass(
        "text-center py-10 text-zinc-400",
    );

    // Pagination
    const paginate = wrapper.find(".dataTables_paginate");

    paginate
        .find("ul.pagination")
        .addClass("flex items-center gap-2 list-none p-0 m-0");

    paginate.find("li").addClass("list-none");

    paginate
        .find("a")
        .addClass(
            "px-3 py-1.5 rounded-xl border border-zinc-200 text-sm hover:bg-zinc-50 transition",
        );

    paginate
        .find(".active a")
        .addClass("bg-zinc-900 text-white border-zinc-900");

    paginate.addClass("flex items-center gap-2");

    if (window.lucide) {
        lucide.createIcons();
    }
     if (window.initFlowbite) {
         initFlowbite();
     }
}

$(document).on("draw.dt", function (e) {
    const tableId = $(e.target).attr("id");
    if (tableId) {
        applyGlobalDataTableStyle(tableId);
    }
});

