<x-master-layout>
    @push('jsLibrary')
        <script src="{{ asset('') }}assets/js/pages/attendance.js"></script>
    @endpush
    <div class="card">
        <div class="card-header">
            <h3>Attendance List</h3>

            <form id="attendanceForm" action="{{ url('/api/attendances') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <input type="text" name="name" class="form-control" placeholder="Nama">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="date" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-control">
                            <option value="Hadir">Hadir</option>
                            <option value="Izin">Izin</option>
                        </select>
                    </div>
                    <div class="col">
                        <button type="submit" class="btn btn-primary">Submit</button>

                    </div>
                </div>
            </form>
        </div>

        <div class="card-body">
            <table class="table table-bordered" id="attendanceTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</x-master-layout>
