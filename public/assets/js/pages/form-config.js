const API_URL = "/form-config";

function loadFormConfigDetail(id) {
    let getDetailUrl = `${API_URL}/${id}/form-definition`;
    ApiHelper.fetchAll(
        getDetailUrl,
        function (response) {
            refreshFormConfigTable(response, id);
        },
        null,
        {
            onLoading: function (isLoading) {
                if (isLoading) refreshFormConfigTable(null, id, "loading");
            },
        }
    );
}

function refreshFormConfigTable(response, id, status = "success") {
    let $table = $("#form-config");
    let $thead = $table.find("thead tr");
    let $tbody = $table.find("tbody");

    $thead.empty();
    $tbody.empty();

    if (status === "loading") {
        $thead.append(
            `<th colspan="100%" class="text-center">Memuat data...</th>`
        );
        $tbody.append(`
            <tr>
                <td colspan="100%" class="text-center py-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </td>
            </tr>
        `);
        return;
    }

    if (!response || !response.data) {
        $thead.append(`<th colspan="100%" class="text-center">No Data</th>`);
        $tbody.append(
            `<tr><td colspan="100%" class="text-center">Tidak ada data document</td></tr>`
        );
        return;
    }

    let data = response.data;

    if (data.length === 0) {
        $thead.append(`<th colspan="100%" class="text-center">No Data</th>`);
        $tbody.append(
            `<tr><td colspan="100%" class="text-center">Tidak ada data document</td></tr>`
        );
        return;
    }

    $thead.append(`<th>ID</th>`);
    Object.keys(data[0]).forEach(function (key) {
        if (key !== "id" && key !== "children") {
            $thead.append(
                `<th>${key.charAt(0).toUpperCase() + key.slice(1)}</th>`
            );
        }
    });
    $thead.append(`<th>Action</th>`);

    data.forEach(function (item, index) {
        let editUrl = window.routes.updateFormConfig
            .replace(":formId", id)
            .replace(":configId", item.id);

        let configUrl = window.routes.createFormConfigItem
            .replace(":formId", id)
            .replace(":configId", item.id);

        let row = `<tr>`;
        row += `<td>${index + 1}</td>`;

        Object.keys(item).forEach(function (key) {
            if (key !== "id" && key !== "children") {
                let value = item[key];
                if (key == "is_multiple") {
                    value = value ? "Multiple" : "Single";
                }
                if (typeof value === "boolean") {
                    value = value ? "✅" : "❌";
                }
                row += `<td>${value ?? "-"}</td>`;
            }
        });

        row += `<td>
                    <div class="dropdown">
                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                            <i class="icon-base bx bx-dots-vertical-rounded"></i>
                        </button>
                        <div class="dropdown-menu">
                            <a class="action dropdown-item btn-edit" href="${editUrl}">
                                <i class="icon-base bx bx-pencil text-warning me-2"></i> Edit
                            </a>
                            <a class="dropdown-item btn-edit" href="${configUrl}">
                                <i class="icon-base bx bx-cog text-info me-2"></i> Config
                            </a>
                            <a class="dropdown-item btn-delete" href="javascript:void(0);" 
                               data-id="${item.id ?? ""}" data-form="${
            id ?? ""
        }">
                                <i class="icon-base bx bx-trash text-danger me-2"></i> Delete
                            </a>
                        </div>
                    </div>
                </td>`;
        row += `</tr>`;

        $tbody.append(row);
    });
}

function renderTable(formDefinition, formId) {
    const $tbody = $(".table-border-bottom-0");
    $tbody.empty(); // bersihkan isi tbody

    if (formDefinition.length === 0) {
        $tbody.append(`
            <tr>
                <td colspan="100%" class="text-center">Tidak ada data document</td>
            </tr>
        `);
        return;
    }

    formDefinition.forEach((form, index) => {
        let rowHtml = `<tr>`;
        rowHtml += `<td>${index + 1}</td>`;

        // Loop key-value (kecuali children & id)
        Object.entries(form).forEach(([key, value]) => {
            if (key !== "id" && key !== "children") {
                if (typeof value === "boolean") {
                    rowHtml += `<td>${value ? "✅" : "❌"}</td>`;
                } else {
                    rowHtml += `<td>${value ?? "-"}</td>`;
                }
            }
        });

        rowHtml += `
            <td>
                <div class="dropdown">
                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="icon-base bx bx-dots-vertical-rounded"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a class="action dropdown-item btn-edit"
                            href="/form-config/edit/${formId}/config/${
            form.id
        }">
                            <i class="icon-base bx bx-pencil text-warning me-2"></i> Edit
                        </a>
                        <a class="dropdown-item btn-edit"
                            href="/form-config/${formId}/item/${form.id}">
                            <i class="icon-base bx bx-cog text-info me-2"></i> Config
                        </a>
                        <a class="dropdown-item btn-delete" href="javascript:void(0);"
                            data-id="${form.id ?? ""}" data-form="${
            formId ?? ""
        }">
                            <i class="icon-base bx bx-trash text-danger me-2"></i> Delete
                        </a>
                    </div>
                </div>
            </td>
        `;

        rowHtml += `</tr>`;

        $tbody.append(rowHtml);
    });
}

function handleDeleteConfig(url, id) {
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
                        refreshFormConfigTable(response, id);
                    }
                },
                options
            );
        }
    });
}
