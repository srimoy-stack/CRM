@extends('layouts.app')

@section('content')

<h2 style="margin-bottom:20px;">Edit Contact</h2>

<div id="alert-box"></div>

<form id="editContactForm" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @include('contacts._form')

    <button type="submit"
            style="margin-top:15px;background:#4CAF50;color:white;padding:10px 18px;border:none;border-radius:5px;cursor:pointer;">
        Update Contact
    </button>
</form>

@endsection

@section('scripts')
<script>
$(document).ready(function () {

    $('#editContactForm').on('submit', function (e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: "{{ route('contacts.update', $contact->id) }}",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,

            success: function (res) {
                $('#alert-box').html(`
                    <div style="padding:10px;background:#d4edda;color:#155724;border-radius:5px;margin-bottom:15px;">
                        ${res.message}
                    </div>
                `);

                setTimeout(() => {
                    window.location.href = "{{ route('contacts.index') }}";
                }, 800);
            },

            error: async function (xhr) {
                const raw = await xhr.responseText;
                let msg = "Something went wrong";

                try {
                    msg = JSON.parse(raw).message ?? msg;
                } catch (e) { console.error(raw); }

                $('#alert-box').html(`
                    <div style="padding:10px;background:#f8d7da;color:#721c24;border-radius:5px;margin-bottom:15px;">
                        ${msg}
                    </div>
                `);
            }
        });
    });

});
</script>
@endsection
