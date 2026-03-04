let childCounter = 0;
let itemCounter = 0;
const childrenContainer = document.getElementById("childrenContainer");

function addChild(data = null) {
    childCounter++;
    const thisChildId = childCounter;

    const childHtml = `
        <div class="card mb-3 child-section border border-secondary" data-child-id="${thisChildId}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Heading of Content</h5>
                <button type="button" class="btn btn-danger btn-sm btn-remove-child">
                    <i class="icon-base bx bx-trash text-white me-2"></i> Remove
                </button>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">ID</label>
                        <input type="text" class="form-control" name="children[${thisChildId}][id]" value="${
        data?.id ?? ""
    }" placeholder="e.g., child-1" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="children[${thisChildId}][name]" value="${
        data?.name ?? ""
    }" maxlength="100" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Label (optional)</label>
                        <input type="text" class="form-control" name="children[${thisChildId}][label]" value="${
        data?.label ?? ""
    }" maxlength="100">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-select child-type" name="children[${thisChildId}][type]" required>
                            <option value="">Select Type</option>
                            <option value="heading" ${
                                data?.type === "heading" ? "selected" : ""
                            }>Heading</option>
                            <option value="text" ${
                                data?.type === "text" ? "selected" : ""
                            }>Text</option>
                            <option value="textarea" ${
                                data?.type === "textarea" ? "selected" : ""
                            }>Textarea</option>
                            <option value="richtext" ${
                                data?.type === "richtext" ? "selected" : ""
                            }>Richtext</option>
                            <option value="date" ${
                                data?.type === "date" ? "selected" : ""
                            }>Date</option>
                            <option value="table" ${
                                data?.type === "table" ? "selected" : ""
                            }>Table</option>
                        </select>
                    </div>
                </div>

                <!-- Section untuk heading -->
                <div class="items-section mt-3">
                <div class="mb-3">
                        <label class="form-label">Description (optional)</label>
                        <textarea class="form-control" rows="2" 
                            name="children[${thisChildId}][description]">${
        data?.description ?? ""
    }</textarea>
                    </div>
                    <h6>Items (Form Input)</h6>
                    <div class="items-container mt-2"></div>
                    <button type="button" class="btn btn-outline-primary btn-sm btn-add-item mt-2">Add Item</button>
                </div>

                <!-- Section untuk selain heading -->
                <div class="input-section mt-3 d-none">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Placeholder</label>
                            <input type="text" class="form-control" name="children[${thisChildId}][placeholder]" value="${
        data?.placeholder ?? ""
    }">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Required?</label>
                            <select class="form-select" name="children[${thisChildId}][is_required]">
                                <option value="0" ${
                                    (data?.is_required ?? "") == 0
                                        ? "selected"
                                        : ""
                                }>No</option>
                                <option value="1" ${
                                    (data?.is_required ?? "") == 1
                                        ? "selected"
                                        : ""
                                }>Yes</option>
                            </select>
                        </div>
                    </div>
                    ${renderValidationInput(
                        `children[${thisChildId}][validation]`,
                        data?.validation ?? ""
                    )}
                    
                    <div class="table-section mt-3 d-none">
                        <h6>Table Config</h6>

                        <!-- Input nama kolom -->
                        <div class="mb-2">
                            <label class="form-label">Table Columns</label>
                            <div class="columns-container"></div>
                            <button type="button" class="btn btn-outline-primary btn-sm btn-add-column mt-2">Add Column</button>
                        </div>

                        <!-- Tempat tabel muncul setelah kolom dibuat -->
                        <div class="table-data-container mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    `;
    childrenContainer.insertAdjacentHTML("beforeend", childHtml);

    const newChild = childrenContainer.querySelector(
        `.child-section[data-child-id="${thisChildId}"]`
    );
    const removeBtn = newChild.querySelector(".btn-remove-child");
    const addItemBtn = newChild.querySelector(".btn-add-item");
    const typeSelect = newChild.querySelector(".child-type");
    const itemsSection = newChild.querySelector(".items-section");
    const inputSection = newChild.querySelector(".input-section");
    const tableSection = newChild.querySelector(".table-section");

    removeBtn.addEventListener("click", () => newChild.remove());
    addItemBtn.addEventListener("click", () => addItem(thisChildId));

    const toggleSections = (val) => {
        if (val === "heading") {
            itemsSection.classList.remove("d-none");
            inputSection.classList.add("d-none");
            tableSection.classList.add("d-none");
        } else if (val === "table") {
            itemsSection.classList.add("d-none");
            inputSection.classList.remove("d-none");
            tableSection.classList.remove("d-none");
        } else if (val) {
            itemsSection.classList.add("d-none");
            inputSection.classList.remove("d-none");
            tableSection.classList.add("d-none");
        }
    };

    setupTableConfig(newChild, thisChildId, data);

    typeSelect.addEventListener("change", (e) =>
        toggleSections(e.target.value)
    );
    toggleSections(typeSelect.value); // initial state

    if (data?.items?.length) {
        data.items.forEach((item) => addItem(thisChildId, item));
    }
}

function addItem(childId, data = null) {
    itemCounter++;
    const childEl = childrenContainer.querySelector(
        `.child-section[data-child-id="${childId}"]`
    );
    if (!childEl) return;

    const itemsContainer = childEl.querySelector(".items-container");
    const validationComponent = renderValidationInput(
        `children[${childId}][items][${itemCounter}][validation]`,
        data?.validation ?? ""
    );

    const itemHtml = `
        <div class="card mb-2 item-entry" data-item-id="${itemCounter}" data-child-id="${childId}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <small>Form Item</small>
                <button type="button" class="btn btn-danger btn-sm btn-remove-item"><i class="icon-base bx bx-trash text-white"></i></button>
            </div>
            <div class="card-body">
                <!-- ID & Name -->
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label class="form-label">ID</label>
                        <input type="text" class="form-control form-control-sm" name="children[${childId}][items][${itemCounter}][id]" value="${
        data?.id ?? ""
    }" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control form-control-sm" name="children[${childId}][items][${itemCounter}][name]" value="${
        data?.name ?? ""
    }" maxlength="100" required>
                    </div>
                </div>

                <!-- Label & Type -->
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Label</label>
                        <input type="text" class="form-control form-control-sm" name="children[${childId}][items][${itemCounter}][label]" value="${
        data?.label ?? ""
    }" maxlength="100" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Type</label>
                        <select class="form-select form-select-sm item-type" name="children[${childId}][items][${itemCounter}][type]" required>
                            <option value="">Select Type</option>
                            <option value="number" ${
                                data?.type === "number" ? "selected" : ""
                            }>Number</option>
                            <option value="text" ${
                                data?.type === "text" ? "selected" : ""
                            }>Text</option>
                            <option value="email" ${
                                data?.type === "email" ? "selected" : ""
                            }>Email</option>
                            <option value="select" ${
                                data?.type === "select" ? "selected" : ""
                            }>Select</option>
                            <option value="radio" ${
                                data?.type === "radio" ? "selected" : ""
                            }>Radio</option>
                            <option value="checkbox" ${
                                data?.type === "checkbox" ? "selected" : ""
                            }>Checkbox</option>
                            <option value="textarea" ${
                                data?.type === "textarea" ? "selected" : ""
                            }>Textarea</option>
                            <option value="date" ${
                                data?.type === "date" ? "selected" : ""
                            }>Date</option>
                        </select>
                    </div>
                </div>

                <!-- Placeholder, Required, Validation -->
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <label class="form-label">Placeholder</label>
                        <input type="text" class="form-control form-control-sm" name="children[${childId}][items][${itemCounter}][placeholder]" value="${
        data?.placeholder ?? ""
    }" maxlength="255">
                    </div>
                    <div class="col-md-1 mb-2">
                        <label class="form-label">Required</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="children[${childId}][items][${itemCounter}][is_required]" value="1" ${
        data?.is_required ? "checked" : ""
    }>
                            <label class="form-check-label">Yes</label>
                        </div>
                    </div>
                    <div class="col-md-8 mb-2">
                         ${validationComponent}
                    </div>
                </div>

                <!-- Options -->
                <div class="options-container mt-2" style="display: ${
                    ["select", "radio", "checkbox"].includes(data?.type)
                        ? "block"
                        : "none"
                };">
                    <h6>Options (for Select/Radio/Checkbox)</h6>
                    <button type="button" class="btn btn-outline-primary btn-sm btn-add-option">Add Option</button>
                    <div class="options-list mt-2"></div>
                </div>
            </div>
        </div>
    `;
    itemsContainer.insertAdjacentHTML("beforeend", itemHtml);

    const newItem = itemsContainer.querySelector(
        `.item-entry[data-item-id="${itemCounter}"]`
    );
    newItem
        .querySelector(".btn-remove-item")
        .addEventListener("click", () => newItem.remove());

    const typeSelect = newItem.querySelector(".item-type");
    typeSelect.addEventListener("change", (e) =>
        toggleOptionsForItem(newItem, e.target.value)
    );

    const addOptionBtn = newItem.querySelector(".btn-add-option");
    addOptionBtn.addEventListener("click", () => addOption(newItem));

    if (
        data?.options?.length &&
        ["select", "radio", "checkbox"].includes(data.type)
    ) {
        data.options.forEach((opt) => {
            const optionsList = newItem.querySelector(".options-list");
            const optionRowHtml = `
                <div class="row mb-1 option-row">
                    <div class="col-md-5">
                        <input type="text" class="form-control form-control-sm" name="children[${childId}][items][${itemCounter}][options][][value]" value="${opt.value}" placeholder="Value" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control form-control-sm" name="children[${childId}][items][${itemCounter}][options][][text]" value="${opt.text}" placeholder="Text" required>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm btn-remove-option"><i class="icon-base bx bx-trash text-white"></i></button>
                    </div>
                </div>
            `;
            optionsList.insertAdjacentHTML("beforeend", optionRowHtml);

            const newOptionRow = optionsList.lastElementChild;
            newOptionRow
                .querySelector(".btn-remove-option")
                .addEventListener("click", () => newOptionRow.remove());
        });
    }
}

function toggleOptionsForItem(itemEl, type) {
    const typesWithOptions = ["select", "radio", "checkbox"];
    const optionsContainer = itemEl.querySelector(".options-container");
    const optionsList = itemEl.querySelector(".options-list");
    if (typesWithOptions.includes(type)) {
        optionsContainer.style.display = "block";
    } else {
        optionsContainer.style.display = "none";
        optionsList.innerHTML = "";
    }
}

function renderValidationInput(name, value = "") {
    const rules = value.split("|");
    const requirement =
        rules.find((r) => r === "required" || r === "nullable") || "";
    const datatype =
        rules.find((r) => ["string", "numeric", "email", "date"].includes(r)) ||
        "";
    const minRule =
        rules.find((r) => r.startsWith("min:"))?.split(":")[1] || "";
    const maxRule =
        rules.find((r) => r.startsWith("max:"))?.split(":")[1] || "";

    return `
        <div class="validation-builder mb-3">
            <label class="form-label">Validation Rule</label>
            <div class="input-group input-group-sm flex-wrap">
                <select class="form-select w-auto validation-requirement" name="${name}[requirement]">
                    <option value="">Requirement</option>
                    <option value="array" ${
                        requirement === "array" ? "selected" : ""
                    }>Array</option>
                    <option value="required" ${
                        requirement === "required" ? "selected" : ""
                    }>Required</option>
                    <option value="nullable" ${
                        requirement === "nullable" ? "selected" : ""
                    }>Nullable</option>
                </select>
                <select class="form-select w-auto validation-datatype" name="${name}[datatype]">
                    <option value="">Data Type</option>
                    <option value="string" ${
                        datatype === "string" ? "selected" : ""
                    }>String</option>
                    <option value="numeric" ${
                        datatype === "numeric" ? "selected" : ""
                    }>Number</option>
                    <option value="email" ${
                        datatype === "email" ? "selected" : ""
                    }>Email</option>
                    <option value="date" ${
                        datatype === "date" ? "selected" : ""
                    }>Date</option>
                </select>
                <input type="number" class="form-control w-auto validation-min" name="${name}[min]" placeholder="min" value="${minRule}">
                <input type="number" class="form-control w-auto validation-max" name="${name}[max]" placeholder="max" value="${maxRule}">
            </div>
            <input type="hidden" name="${name}" class="validation-final" value="${value}">
        </div>
    `;
}

function addOption(itemEl) {
    const childId = itemEl.dataset.childId;
    const itemId = itemEl.dataset.itemId;
    const optionsList = itemEl.querySelector(".options-list");

    const optionRowHtml = `
        <div class="row mb-1 option-row">
            <div class="col-md-5">
                <input type="text" class="form-control form-control-sm" name="children[${childId}][items][${itemId}][options][][value]" placeholder="Value" required>
            </div>
            <div class="col-md-5">
                <input type="text" class="form-control form-control-sm" name="children[${childId}][items][${itemId}][options][][text]" placeholder="Text" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger btn-sm btn-remove-option"><i class="icon-base bx bx-trash text-white"></i></button>
            </div>
        </div>
    `;
    optionsList.insertAdjacentHTML("beforeend", optionRowHtml);

    const newOptionRow = optionsList.lastElementChild;
    newOptionRow
        .querySelector(".btn-remove-option")
        .addEventListener("click", () => newOptionRow.remove());
}

function setupTableConfig(newChild, thisChildId, data = null) {
    const tableSection = newChild.querySelector(".table-section");
    const columnsContainer = tableSection.querySelector(".columns-container");
    const addColumnBtn = tableSection.querySelector(".btn-add-column");
    const tableDataContainer = tableSection.querySelector(
        ".table-data-container"
    );

    let columns = [];

    // ✅ Prefill columns & data kalau ada existing data
    if (data?.data && Array.isArray(data.data) && data.data.length > 0) {
        columns = Object.keys(data.data[0]);
        renderColumns();
        renderTableData();

        const tbody = tableDataContainer.querySelector("tbody");
        data.data.forEach((row, rowIndex) => {
            const rowHtml = `
                <tr data-row="${rowIndex}">
                    ${columns
                        .map(
                            (col) => `
                        <td>
                            <input type="text"
                                name="children[${thisChildId}][data][${rowIndex}][${col}]"
                                class="form-control form-control-sm"
                                value="${row[col] ?? ""}"
                                placeholder="${col}">
                        </td>
                    `
                        )
                        .join("")}
                    <td>
                        <button type="button" class="btn btn-danger btn-sm btn-remove-row">X</button>
                    </td>
                </tr>
            `;
            tbody.insertAdjacentHTML("beforeend", rowHtml);
        });

        tbody.querySelectorAll(".btn-remove-row").forEach((btn) => {
            btn.addEventListener("click", () => btn.closest("tr").remove());
        });
    }

    function renderColumns() {
        columnsContainer.innerHTML = "";
        columns.forEach((col, idx) => {
            const colHtml = `
                <div class="input-group input-group-sm mb-1" data-col="${idx}">
                    <input type="text" class="form-control column-name" value="${col}" placeholder="Column name">
                    <button type="button" class="btn btn-danger btn-sm btn-remove-column">&times;</button>
                </div>
            `;
            columnsContainer.insertAdjacentHTML("beforeend", colHtml);

            const thisRow = columnsContainer.lastElementChild;
            const input = thisRow.querySelector(".column-name");
            const removeBtn = thisRow.querySelector(".btn-remove-column");

            input.addEventListener("input", (e) => {
                const oldCol = columns[idx];
                const newCol = e.target.value.trim();
                columns[idx] = newCol;

                // 🔄 Update nama input di data table
                const inputs = tableDataContainer.querySelectorAll(
                    `input[name*="[${oldCol}]"]`
                );
                inputs.forEach((inp) => {
                    const newName = inp.name.replace(
                        `[${oldCol}]`,
                        `[${newCol}]`
                    );
                    inp.setAttribute("name", newName);
                    inp.setAttribute("placeholder", newCol);
                });

                renderTableData();
            });

            removeBtn.addEventListener("click", () => {
                columns.splice(idx, 1);
                renderColumns();
                renderTableData();
            });
        });
    }

    function renderTableData() {
        if (columns.filter((c) => c.trim() !== "").length === 0) {
            tableDataContainer.innerHTML = "";
            return;
        }

        const rows = tableDataContainer.querySelectorAll("tbody tr").length;
        tableDataContainer.innerHTML = `
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        ${columns
                            .map((col) => {
                                let split = col
                                    .split("_")
                                    .map(
                                        (kata) =>
                                            kata.charAt(0).toUpperCase() +
                                            kata.slice(1)
                                    )
                                    .join(" ");
                                return `<th>${split}</th>`;
                            })
                            .join("")}
                        <th style="width:50px;">Act</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <button type="button" class="btn btn-sm btn-primary btn-add-row mt-2">Add Row</button>
        `;

        const addRowBtn = tableDataContainer.querySelector(".btn-add-row");
        const tbody = tableDataContainer.querySelector("tbody");

        addRowBtn.addEventListener("click", () => {
            if (columns.length === 0) {
                alert("Tambahkan minimal 1 kolom sebelum tambah row!");
                return;
            }
            const rowIndex = tbody.querySelectorAll("tr").length;
            const rowHtml = `
                <tr data-row="${rowIndex}">
                    ${columns
                        .map(
                            (col) => `
                        <td>
                            <input type="text"
                                name="children[${thisChildId}][data][${rowIndex}][${col}]"
                                class="form-control form-control-sm"
                                placeholder="${col}">
                        </td>
                    `
                        )
                        .join("")}
                    <td>
                        <button type="button" class="btn btn-danger btn-sm btn-remove-row">X</button>
                    </td>
                </tr>
            `;
            tbody.insertAdjacentHTML("beforeend", rowHtml);

            const removeBtn = tbody.querySelector(
                `tr[data-row="${rowIndex}"] .btn-remove-row`
            );
            removeBtn.addEventListener("click", () =>
                removeBtn.closest("tr").remove()
            );
        });
    }

    addColumnBtn.addEventListener("click", () => {
        columns.push(`column_${columns.length + 1}`);
        renderColumns();
        renderTableData();
    });
}

function handleFormSubmit(formSelector, options = {}) {
    const form = document.querySelector(formSelector);
    if (!form) {
        console.error(`[handleFormSubmit] Form not found: ${formSelector}`);
        return;
    }

    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        const formData = new FormData(form);

        ApiHelper.createData(
            form.action,
            formData,
            (res) => {
                if (res.success) {
                    showToast(
                        "success",
                        res.message || "Data berhasil disimpan"
                    );

                    if (res.redirect) {
                        window.location.href = res.redirect;
                    } else if (typeof options.onSuccess === "function") {
                        options.onSuccess(res);
                    }
                }
            },
            form
        );
    });
}
