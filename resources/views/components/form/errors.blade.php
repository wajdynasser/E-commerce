@if ($errors->any())
    <div class="mb-6 rounded bg-red-50 p-4 text-red-700">
        <ul class="list-disc pr-5">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif
