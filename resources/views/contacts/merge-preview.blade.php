@extends('layouts.app')

@section('content')
<h2 style="margin-bottom:20px;">Merge Preview</h2>

<div style="padding:12px;border-radius:5px;margin-bottom:20px;background:#fff3cd;color:#856404;">
    <strong>Review the differences</strong> between the Master and Secondary contact before confirming the merge.
</div>

<div style="display:flex;gap:20px;margin-bottom:25px;">
    <div style="width:50%;padding:15px;border:1px solid #ccc;border-radius:8px;background:#f7f7f7;">
        <h3 style="margin-top:0;">Master Contact</h3>
        <p><strong>Name:</strong> {{ $master->name }}</p>
        <p><strong>Email:</strong> {{ $master->primary_email }}</p>
        <p><strong>Phone:</strong> {{ $master->primary_phone }}</p>
        <p><strong>Gender:</strong> {{ ucfirst($master->gender) ?? '-' }}</p>

        <h4 style="margin-top:15px;">Custom Fields</h4>
        @foreach($masterCustom as $field)
            <p><strong>{{ $field['label'] }}:</strong> {{ $field['value'] ?? '-' }}</p>
        @endforeach
    </div>

    <div style="width:50%;padding:15px;border:1px solid #ccc;border-radius:8px;background:#fafafa;">
        <h3 style="margin-top:0;">Secondary Contact</h3>
        <p><strong>Name:</strong> {{ $secondary->name }}</p>
        <p><strong>Email:</strong> {{ $secondary->primary_email }}</p>
        <p><strong>Phone:</strong> {{ $secondary->primary_phone }}</p>
        <p><strong>Gender:</strong> {{ ucfirst($secondary->gender) ?? '-' }}</p>

        <h4 style="margin-top:15px;">Custom Fields</h4>
        @foreach($secondaryCustom as $field)
            <p><strong>{{ $field['label'] }}:</strong> {{ $field['value'] ?? '-' }}</p>
        @endforeach
    </div>
</div>

@if(!empty($conflicts))
<div style="padding:12px;border:1px solid #f5c2c7;background:#f8d7da;color:#842029;border-radius:6px;margin-bottom:25px;">
    <h4 style="margin-top:0;">Field Conflicts Found</h4>
    @foreach($conflicts as $c)
        <p><strong>{{ ucfirst($c['field']) }}:</strong> Master = <b>{{ $c['master'] }}</b>, Secondary = <b>{{ $c['secondary'] }}</b></p>
    @endforeach
</div>
@endif

<form id="confirmMergeForm">
    @csrf
    <input type="hidden" name="master_id" value="{{ $master->id }}">
    <input type="hidden" name="secondary_id" value="{{ $secondary->id }}">

    <button type="submit" style="padding:12px 20px;background:#28a745;color:white;border:none;border-radius:5px;cursor:pointer;">
        Confirm & Merge
    </button>

    <a href="{{ route('contacts.merge.page') }}" style="margin-left:15px;color:#555;text-decoration:underline;">Cancel</a>
</form>

<script>
document.getElementById('confirmMergeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = new FormData(this);

    fetch("{{ route('contacts.merge.execute') }}", {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: form
    })
    .then(r => r.json())
    .then(json => {
        if (json.status === 'success') {
            alert('Contacts merged successfully');
            window.location.href = "{{ route('contacts.index') }}";
        } else {
            alert(json.message || 'Merge failed');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Server error while merging.');
    });
});
</script>
@endsection
