{{-- Validation errors for the booking forms. --}}
@if ($errors->any())
    <div class="cl-alert" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
