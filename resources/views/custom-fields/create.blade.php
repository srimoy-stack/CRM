@extends('layouts.app')

@section('content')
<h2 style="margin-bottom:20px;">Create Custom Field</h2>

<div id="alertBox"
     style="display:none;padding:10px;border-radius:5px;margin-bottom:15px;">
</div>

<form id="createCustomFieldForm" style="max-width:600px;">

    @csrf

    {{-- Field Name --}}
    <div style="margin-bottom:18px;">
        <label style="font-weight:600;">Field Name</label>
        <input type="text"
               name="name"
               placeholder="e.g. birthday, company_name"
               required
               style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;">
        <small style="color:#666;">Internal field name (auto-generated key)</small>
    </div>

    {{-- Field Type --}}
    <div style="margin-bottom:18px;">
        <label style="font-weight:600;">Field Type</label>
        <select name="field_type"
                id="fieldType"
                required
                style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;">
            <option value="">Select Type</option>
            <option value="text">Text</option>
            <option value="number">Number</option>
            <option value="date">Date</option>
            <option value="textarea">Textarea</option>
            <option value="select">Dropdown</option>
            <option value="checkbox">Checkbox</option>
            <option value="radio">Radio</option>
        </select>
    </div>

    {{-- Options (only for dropdown, checkbox, radio) --}}
    <div id="optionsBox" style="margin-bottom:18px; display:none;">
        <label style="font-weight:600;">Options (Comma separated)</label>

        <textarea id="optionInput"
                  name="options"
                  placeholder="e.g. Small, Medium, Large"
                  style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;height:80px;"></textarea>
    </div>

    <button type="submit"
            style="padding:12px 20px;background:#2d89ef;color:white;border:none;border-radius:5px;cursor:pointer;">
        Create Field
    </button>

</form>

<script>
// Show options box only for dropdown, checkbox, radio
document.getElementById('fieldType').addEventListener('change', function() {
    let box = document.getElementById('optionsBox');
    const needsOptions = ["select", "checkbox", "radio"];
    box.style.display = needsOptions.includes(this.value) ? "block" : "none";
});

// AJAX Submission
document.getElementById('createCustomFieldForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("{{ route('custom-fields.store') }}", {
        method: "POST",
        headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        let alertBox = document.getElementById('alertBox');

        if (response.status === "success") {
            alertBox.style.display = "block";
            alertBox.style.background = "#d4edda";
            alertBox.style.color = "#155724";
            alertBox.innerHTML = "✓ " + response.message;

            setTimeout(() => {
                window.location.href = "{{ route('custom-fields.index') }}";
            }, 1500);
        } else {
            alertBox.style.display = "block";
            alertBox.style.background = "#f8d7da";
            alertBox.style.color = "#721c24";

            if (response.errors) {
                let errHtml = "<strong>Validation Errors:</strong><br>";
                Object.values(response.errors).forEach(errArr => {
                    errHtml += "• " + errArr.join('<br>• ');
                });
                alertBox.innerHTML = errHtml;
            } else {
                alertBox.innerHTML = "✗ " + (response.message || "Something went wrong");
            }
        }
    })
    .catch(err => {
        console.error(err);
        let alertBox = document.getElementById('alertBox');
        alertBox.style.display = "block";
        alertBox.style.background = "#f8d7da";
        alertBox.style.color = "#721c24";
        alertBox.innerHTML = "✗ Network error occurred";
    });
});
</script>

@endsection