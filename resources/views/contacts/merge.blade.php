@extends('layouts.app')

@section('content')
<h2 style="margin-bottom:20px;font-weight:600;">Merge Contacts</h2>

<div id="alertBox" style="display:none;padding:10px;border-radius:5px;margin-bottom:15px;font-weight:600;"></div>

<table style="width:100%;border-collapse:collapse;background:white;border-radius:8px;overflow:hidden;">
    <thead>
        <tr style="background:#f1f1f1;">
            <th style="padding:12px;border-bottom:1px solid #ddd;">Select</th>
            <th style="padding:12px;border-bottom:1px solid #ddd;">Name</th>
            <th style="padding:12px;border-bottom:1px solid #ddd;">Email</th>
            <th style="padding:12px;border-bottom:1px solid #ddd;">Phone</th>
            <th style="padding:12px;border-bottom:1px solid #ddd;">Gender</th>
        </tr>
    </thead>

    <tbody>
        @foreach($contacts as $contact)
        <tr style="border-bottom:1px solid #eee;">
            <td style="padding:10px;text-align:center;">
                <input type="checkbox" class="merge-check" value="{{ $contact->id }}">
            </td>
            <td style="padding:10px;">{{ $contact->name }}</td>
            <td style="padding:10px;">{{ $contact->primary_email }}</td>
            <td style="padding:10px;">{{ $contact->primary_phone }}</td>
            <td style="padding:10px;">{{ ucfirst($contact->gender) ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<button id="btn_open_merge" style="margin-top:20px;padding:12px 20px;background:#4b2cbf;color:white;border:none;border-radius:6px;cursor:pointer;">
    Proceed to Merge
</button>

<!-- Modal -->
<div id="mergeModal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.4);z-index:999;">
    <div style="width:420px;margin:100px auto;background:#fff;padding:25px;border-radius:8px;">
        <h3 style="margin-top:0;margin-bottom:18px;">Select Master Contact</h3>

        <div id="masterNamesBox" style="margin-bottom:20px;font-size:15px;"></div>

        <button id="btn_preview" style="background:#28a745;color:white;padding:10px 18px;border:none;border-radius:5px;">
            Preview
        </button>

        <button id="btn_close_modal" style="background:#dc3545;color:white;padding:10px 18px;border:none;border-radius:5px;margin-left:10px;">
            Cancel
        </button>
    </div>
</div>

<script>
(function(){

    const openBtn = document.getElementById('btn_open_merge');
    const modal = document.getElementById('mergeModal');
    const closeBtn = document.getElementById('btn_close_modal');
    const previewBtn = document.getElementById('btn_preview');

    function showAlert(msg) {
        let box = document.getElementById('alertBox');
        box.style.display = 'block';
        box.style.background = '#f8d7da';
        box.style.color = '#721c24';
        box.innerHTML = msg;
        box.scrollIntoView({ behavior: 'smooth' });
    }

    // Open modal after selecting 2 contacts
    openBtn.addEventListener('click', function(){
        const checked = Array.from(document.querySelectorAll('.merge-check:checked'));

        if (checked.length !== 2) {
            showAlert('Please select exactly 2 contacts to merge.');
            return;
        }

        const ids = checked.map(c => c.value);
        const first = ids[0];
        const second = ids[1];

        const getName = id => {
            const row = document.querySelector('.merge-check[value="' + id + '"]').closest('tr');
            return row.children[1].innerText.trim();
        };

        document.getElementById('masterNamesBox').innerHTML = `
            <label><input type="radio" name="master_id" value="${first}" checked> ${getName(first)} (ID ${first})</label><br>
            <label><input type="radio" name="master_id" value="${second}"> ${getName(second)} (ID ${second})</label>
        `;

        modal.style.display = 'block';
    });

    closeBtn.addEventListener('click', () => modal.style.display = 'none');

    // PREVIEW BUTTON → AJAX → redirect to preview page
    previewBtn.addEventListener('click', function(){

        const master = document.querySelector('input[name="master_id"]:checked').value;

        const selectedIds = Array.from(document.querySelectorAll('.merge-check:checked'))
            .map(c => c.value);

        const secondary = selectedIds.find(id => id.toString() !== master.toString());

        fetch("{{ route('contacts.merge.preview') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                master_id: master,
                secondary_id: secondary
            })
        })
        .then(res => res.json())
        .then(json => {
            if (json.status === "success" && json.data.redirect) {
                window.location.href = json.data.redirect;
            } else {
                showAlert(json.message || "Preview failed.");
            }
        })
        .catch(err => {
            console.error(err);
            showAlert("Server error while previewing merge.");
        });
    });

})();
</script>

@endsection
