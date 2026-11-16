@if ($errors->any())
    <div class="validation_error mb-5 flex items-start gap-3 rounded-xl bg-rose-50 px-4 py-3 text-sm text-rose-700 ring-1 ring-rose-200" role="alert">
        <svg class="mt-1 h-5 w-5 shrink-0" aria-hidden="true"><use href="/images/icons.svg#i-triangle-alert"></use></svg>
        <ul class="space-y-1 leading-7">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
