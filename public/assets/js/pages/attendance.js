const API_URL = "/api/attendances";

$(document).ready(function () {
    loadAttendances();
});

$(document).on("submit", "#attendanceForm", function (e) {
    e.preventDefault();

    const _form = this;
    const url = $(_form).attr("action");
    const method = $(_form).attr("method").toUpperCase();
    const formData = new FormData(_form);

    if (method === "POST") {
        ApiHelper.createData(
            url,
            formData,
            function (res) {
                if (res.success) {
                    showToast(
                        "success",
                        res.message || "Data berhasil disimpan"
                    );
                    loadAttendances();
                }
            },
            _form
        );
    } else if (method === "PUT") {
        ApiHelper.updateData(
            url,
            null,
            formData,
            function (res) {
                if (res.success) {
                    showToast(
                        "success",
                        res.message || "Data berhasil diupdate"
                    );
                }
            },
            _form
        );
    }
});

function loadAttendances() {
    ApiHelper.fetchAll(API_URL, function (res) {
        if (res.success) {
            let rows = "";
            $.each(res.data, function (i, item) {
                rows += `
                    <tr>
                        <td>${item.id}</td>
                        <td>${item.name ?? "-"}</td>
                        <td>${item.date ?? "-"}</td>
                        <td>${item.status ?? "-"}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editData(${
                                item.id
                            })">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="removeData(${
                                item.id
                            })">Delete</button>
                        </td>
                    </tr>`;
            });
            $("#attendanceTable tbody").html(rows);
        }
    });
}

window.editData = function (id) {
    ApiHelper.updateData(API_URL, id, { status: "Izin" }, function (res) {
        if (res.success) {
            alert("Data berhasil diupdate");
            loadAttendances();
        }
    });
};

window.removeData = function (id) {
    let url = `${API_URL}/${id}`;
    let token = $('meta[name="csrf-token"]').attr("content");

    if (!confirm("Yakin ingin menghapus data ini?")) return;
    ApiHelper.deleteData(url, { _token: token }, function (res) {
        if (res.success) {
            showToast("success", res.message || "Data berhasil dihapus");
            loadAttendances();
        }
    });
};
