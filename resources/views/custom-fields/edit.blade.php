@extends('layouts.app')

@section('content')
<h2 style="margin-bottom:20px;">Edit Custom Field</h2>

{{-- ALERT BOX --}}
@if(session('success'))
    <div style="padding:10px;background:#d4edda;color:#155724;border-radius:5px;margin-bottom:15px;">
        ✓ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="padding:10px;background:#f8d7da;color:#721c24;border-radius:5px;margin-bottom:15px;">
        ✗ {{ session('error') }}
    </div>
@endif

{{-- VALIDATION ERROR BOX --}}
@if($errors->any())
    <div style="padding:10px;background:#f8d7da;color:#721c24;border-radius:5px;margin-bottom:15px;">
        <strong>Validation Errors:</strong><br>
        @foreach($errors->all() as $err)
            • {{ $err }} <br>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('custom-fields.update', $definition->id) }}" style="max-width:600px;">
    @csrf
    @method('PUT')

    {{-- Field Name --}}
    <div style="margin-bottom:18px;">
        <label style="font-weight:600;">Field Name</label>
        <input type="text"
               name="name"
               value="{{ old('name', $definition->name) }}"
               placeholder="Enter field name"
               required
               style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;">
        <small style="color:#666;">Internal field name</small>
    </div>

    {{-- Field Type --}}
    <div style="margin-bottom:18px;">
        <label style="font-weight:600;">Field Type</label>
        <select name="field_type"
                id="fieldType"
                required
                style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;">
            @php
                $types = ['text','number','date','textarea','select','checkbox','radio'];
            @endphp

            @foreach($types as $type)
                <option value="{{ $type }}"
                        {{ $definition->field_type === $type ? 'selected' : '' }}>
                    {{ ucfirst($type) }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- OPTIONS (for dropdown/select/checkbox/radio) --}}
    @php
        $options = $definition->metadata['options'] ?? [];
        $optionsString = implode(', ', $options);
    @endphp

    <div id="optionsBox" style="margin-bottom:18px;
         display: {{ in_array($definition->field_type, ['select','checkbox','radio']) ? 'block' : 'none' }};">
        <label style="font-weight:600;">Options (Comma separated)</label>
        <textarea name="options"
                  style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;height:80px;">{{ $optionsString }}</textarea>
    </div>

    <div>
        <button type="submit"
                style="padding:12px 20px;background:#2d89ef;color:white;border:none;border-radius:5px;cursor:pointer;margin-right:10px;">
            Update Field
        </button>
        <a href="{{ route('custom-fields.index') }}"
           style="padding:12px 20px;background:#6c757d;color:white;border-radius:5px;text-decoration:none;display:inline-block;">
            Cancel
        </a>
    </div>
</form>

<script>
document.getElementById('fieldType').addEventListener('change', function() {
    const box = document.getElementById('optionsBox');
    const typesWithOptions = ['select', 'checkbox', 'radio'];
    box.style.display = typesWithOptions.includes(this.value) ? 'block' : 'none';
});
</script>

@endsection