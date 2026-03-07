<x-form.modal :title="$title" action="{{ $action ?? null }}">
    @if ($data->id)
        @method('PUT')
    @endif
    <div class="space-y-5">
        <x-form.input name="name" label="Name" value="{{ $data->name }}" />
        <x-form.input name="username" label="Username" value="{{ $data->username }}" />
        <x-form.input name="email" label="Email" value="{{ $data->email }}" />
        <x-form.input type="password" name="password" label="{{ $data->id ? 'New Password' : 'Password' }}"
            value="" />
        <x-form.input type="password" name="password_confirmation"
            label="{{ $data->id ? 'New Confirm Password' : 'Confirm Password' }}" value="" />
    </div>
</x-form.modal>
