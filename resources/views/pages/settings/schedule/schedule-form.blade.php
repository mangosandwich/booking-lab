<x-form.modal :title="$title" action="{{ $action ?? null }}">
    @csrf
    @if ($data->id)
        @method('PUT')
    @endif
    <x-form.input label="Laboratory" name="labs" value="{{ $labs->name }}" disabled />
    <input type="hidden" name="lab_id" value="{{ $labs->id }}">
    <x-form.input name="name" label="Event Name" value="{{ $data->name }}" />
    <x-form.input name="description" label="Event Description" value="{{ $data->description }}" />
    <x-form.input type="datetime-local" name="start_datetime" label="Start Date & Time"
        value="{{ $data->start_datetime?->format('Y-m-d\TH:i') }}" />
    <x-form.input type="datetime-local" name="end_datetime" label="End Date & Time"
        value="{{ $data->end_datetime?->format('Y-m-d\TH:i') }}" />
    <x-form.input type="number" name="capacity" label="Capacity" value="{{ $data->capacity }}" />
    <label class="block mb-2 text-sm font-medium">Status</label>
    <input type="hidden" name="is_open" value="0">
    <x-form.checkbox name="is_open" value="1" label="Open" :checked="$data->is_open" />
</x-form.modal>
