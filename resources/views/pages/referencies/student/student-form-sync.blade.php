<x-form.modal title="Syncron Students" action="{{ $action ?? null }}">
    @if ($data->id)
        @method('PUT')
    @endif

    @php
        $currentYear = now()->year;
        $years = [];
        for ($y = 2018; $y <= $currentYear; $y++) {
            $years[$y] = $y;
        }
    @endphp
    <div class="space-y-5">
        <x-form.select name="year" label="Year" :options="$years" value="{{ old('year', $data->year ?? '') }}"
            class="select2 w-full" id="year_select" placeholder="Select Year" :required="$action" />
        <x-form.select name="students[]" label="Students" id="student_select" class="select2 w-full"
            placeholder="Select Students" multiple disabled />
        <p id="note" class="text-sm text-red-500">
            Select Year First
        </p>
    </div>
</x-form.modal>
