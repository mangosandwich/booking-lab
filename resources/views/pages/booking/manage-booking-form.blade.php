<x-form.modal :title="$title" action="{{ $action ?? null }}">

    @if ($data->id)
        @method('PUT')
    @endif

    {{-- Student --}}
    <div class="col-md-12">
        <x-form.select
            name="user_id"
            label="Student"
            :options="$students"
            :value="old('user_id', $data->user_id)"
        />
    </div>

    {{-- Schedule --}}
    <div class="col-md-12">
        <x-form.select
            name="schedule_id"
            label="Name Event"
            :options="$schedules"
            :value="old('schedule_id', $data->schedule_id)"
        />
    </div>

    {{-- Status --}}
    <div class="col-md-12">
        <x-form.select
            name="status"
            label="Status"
            :options="[
                'pending' => 'Pending',
                'approved' => 'Approved',
                'rejected' => 'Rejected',
                'cancelled' => 'Cancelled',
            ]"
            :value="old('status', $data->status)"
        />
    </div>

    {{-- Submitted --}}
    <div class="col-md-12">
        <x-form.select
            name="is_submitted"
            label="Submitted"
            :options="[
                1 => 'Yes',
                0 => 'No',
            ]"
            :value="old('is_submitted', $data->is_submitted)"
        />
    </div>

</x-form.modal>