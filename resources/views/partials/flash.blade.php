@if (session('success'))
    <div class="alert alert-success" role="status" data-autohide><x-icon name="check" /> <div>{{ session('success') }}</div></div>
@endif
@if (session('error'))
    <div class="alert alert-error" role="alert"><x-icon name="alert" /> <div>{{ session('error') }}</div></div>
@endif
