@extends('layouts.app')

@section('content')

<h2 style="margin-bottom:20px;">Create New Contact</h2>

<div id="alertBox" style="display:none;padding:10px;border-radius:5px;margin-bottom:15px;"></div>

<form id="createContactForm" enctype="multipart/form-data">
    @csrf

    {{-- Use only the master form --}}
    @include('contacts._form')

    <button type="submit" 
            style="margin-top:20px;padding:12px 20px;background:#2d89ef;color:white;border:none;border-radius:5px;cursor:pointer;">
        Create Contact
    </button>
</form>

<script>
document.getElementById('createContactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let form = document.getElementById('createContactForm');
    let formData = new FormData(form);

    fetch("{{ route('contacts.store') }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: formData
    })
    .then(async res => {
        // handle non-JSON errors
        const text = await res.text();
        try { return JSON.parse(text); }
        catch(e) { throw text; }
    })
    .then(response => {
        const alertBox = document.getElementById('alertBox');

        if(response.status === "success") {
            alertBox.style.display = "block";
            alertBox.style.background = "#d4edda";
            alertBox.style.color = "#155724";
            alertBox.innerHTML = response.message;

            setTimeout(() => {
                window.location.href = "{{ route('contacts.index') }}";
            }, 1000);

        } else {
            alertBox.style.display = "block";
            alertBox.style.background = "#f8d7da";
            alertBox.style.color = "#721c24";
            alertBox.innerHTML = response.message ?? "Validation failed";
        }
    })
    .catch(err => {
        console.error("SERVER ERROR:", err);
        alert("Something went wrong");
    });

});
</script>

@endsection
