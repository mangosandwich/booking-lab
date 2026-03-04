window.DynamicForm = {
    ajaxFormHandler: function (selector) {
        $(document).on("submit", selector, function (e) {
            e.preventDefault();

            let _form = this;
            let url = $(_form).attr("action");
            let formData = new FormData(_form);

            const options = {
                dataType: "json",
                headers: {
                    "x-parent-id": localStorage.getItem("parent_id"),
                },
            };

            ApiHelper.createData(
                url,
                formData,
                function (result) {
                    submitLoader($(_form).attr("id")).hide();
                    showToast("success", result.message);

                    const baseSegment = window.location.pathname
                        .split("/")
                        .filter(Boolean)[0];

                    let parentId = localStorage.getItem("parent_id");

                    if (result.redirect) {
                        showToast("success", result.message);
                        window.location.href = result.redirect;
                    }

                    if ($(_form).attr("id") == "1" && result.data.id) {
                        localStorage.setItem("parent_id", result.data.id);

                        window.history.pushState(
                            {},
                            "",
                            "/" + baseSegment + "/" + result.data.id
                        );
                    } else if (result.data.form_id) {
                        $("#basic-table-container-" + result.data.form_id).load(
                            `/${baseSegment}/${result.data.form_id}/documents?parentId=${parentId}`
                        );
                    } else {
                        $("#basic-table-container-" + parentId).load(
                            `/${baseSegment}/${parentId}/documents`
                        );
                    }

                    const currentTabButton =
                        document.querySelector(".nav-link.active");

                    if (currentTabButton) {
                        currentTabButton.removeAttribute("disabled");

                        const nextTabLi =
                            currentTabButton.closest("li").nextElementSibling;
                        if (nextTabLi) {
                            const nextTabButton =
                                nextTabLi.querySelector(".nav-link");

                            if (nextTabButton) {
                                nextTabButton.removeAttribute("disabled");

                                nextTabButton.click();
                            }
                        } else {
                            window.location.href = `/${baseSegment}/${parentId}`;
                        }
                    }
                },
                _form,
                options
            );
        });
    },
    handleDeleteSubItem: function (url, formId) {
        let token = $('meta[name="csrf-token"]').attr("content");
        Swal.fire({
            title: "Apakah Anda yakin?",
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, hapus!",
            cancelButtonText: "Batal",
        }).then((result) => {
            if (result.isConfirmed) {
                const options = {
                    headers: {
                        "x-parent-id": localStorage.getItem("parent_id"),
                    },
                };
                ApiHelper.deleteData(
                    url,
                    { _token: token },
                    function (response) {
                        if (response.success) {
                            showToast("success", response.message);

                            const parentId = localStorage.getItem("parent_id");
                            const baseSegment = window.location.pathname
                                .split("/")
                                .filter(Boolean)[0];
                            if (parentId) {
                                $("#basic-table-container-" + formId).load(
                                    `/${baseSegment}/${formId}/documents?parentId=${parentId}`
                                );
                            } else {
                                $("#basic-table-container-" + formId).load(
                                    `/${baseSegment}/${formId}/documents`
                                );
                            }
                        }
                    },
                    options
                );
            }
        });
    },
};
