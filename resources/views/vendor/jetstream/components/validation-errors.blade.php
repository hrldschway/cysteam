@if ($errors->any())
    <div {{ $attributes }}>
        <div class="font-medium" style="color: #eb445a">{{ __('Whoops! Something went wrong.') }}</div>

        <ul class="mt-3 list-disc list-inside text-sm" style="color: #eb445a">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
