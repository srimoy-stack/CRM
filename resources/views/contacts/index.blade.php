@extends('layouts.app')

@section('content')

<h2 style="margin-bottom:20px;">Contacts</h2>

<!-- Filters -->
<div style="padding:15px;border:1px solid #ddd;border-radius:8px;margin-bottom:20px;background:white;">
    <h4 style="margin-top:0;">Search & Filters</h4>

    <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <input type="text" id="filter_name" placeholder="Search Name"
               style="padding:8px;border:1px solid #ccc;border-radius:5px;flex:1;">

        <input type="text" id="filter_email" placeholder="Search Email"
               style="padding:8px;border:1px solid #ccc;border-radius:5px;flex:1;">

        <select id="filter_gender"
                style="padding:8px;border:1px solid #ccc;border-radius:5px;width:180px;">
            <option value="">Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
        </select>

        <button id="btn_search"
                style="padding:8px 14px;background:black;color:white;border:none;border-radius:5px;">
            Search
        </button>
    </div>
</div>


<!-- Contact Table -->
<div id="contacts_table_wrapper">
    @include('contacts.table')
</div>


<!-- ========================== MERGE MODAL ============================== -->
<div id="mergeModal"
     style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;
            background:rgba(0,0,0,0.65);align-items:center;justify-content:center;">
    
    <div style="background:white;padding:20px;border-radius:8px;width:400px;">
        <h3>Select Master Contact</h3>
        <p>Choose which contact should remain as primary.</p>

        <select id="master_select"
                style="padding:10px;border:1px solid #ccc;border-radius:5px;width:100%;">
        </select>

        <button id="btn_preview_merge"
                style="margin-top:15px;padding:10px 16px;background:black;color:white;border:none;border-radius:5px;width:100%;">
            Continue
        </button>

        <button onclick="closeMergeModal()"
                style="margin-top:10px;padding:10px 16px;background:#aaa;color:white;border:none;border-radius:5px;width:100%;">
            Cancel
        </button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

/* =====================================================================
   DELETE CONTACT
===================================================================== */
function deleteContact(id){
    if(!confirm("Are you sure?")) return;

    $.ajax({
        url: "/contacts/" + id,
        type: "DELETE",
        data: {_token: "{{ csrf_token() }}"},
        success: function(res){
            alert(res.message);
            location.reload();
        }
    });
}


/* =====================================================================
   FILTER CONTACTS (AJAX RELOAD)
===================================================================== */
$("#btn_search").click(function(){

    $.ajax({
        url: "{{ route('contacts.index') }}",
        type: "GET",
        data: {
            name: $("#filter_name").val(),
            email: $("#filter_email").val(),
            gender: $("#filter_gender").val()
        },
        success: function (html) {
    let newBody = $(html).find("#contacts_table_body").html();
    $("#contacts_table_body").html(newBody);
}

    });
});


/* =====================================================================
   MERGE HANDLERS
===================================================================== */
function bindMergeButton(){

    $("#btn_merge").off().on("click", function(){

        let selected = $(".merge-check:checked").map(function(){ 
            return $(this).val();
        }).get();

        if(selected.length !== 2){
            alert("Please select exactly TWO contacts to merge.");
            return;
        }

        $("#master_select").html(`
            <option value="${selected[0]}">Contact ${selected[0]}</option>
            <option value="${selected[1]}">Contact ${selected[1]}</option>
        `);

        document.getElementById("mergeModal").style.display = "flex";
    });
}

bindMergeButton(); // initial binding


function closeMergeModal(){
    document.getElementById("mergeModal").style.display = "none";
}


/* =====================================================================
   PREVIEW MERGE → REDIRECT
===================================================================== */
$("#btn_preview_merge").click(function(){

    let selected = $(".merge-check:checked").map(function(){ 
        return $(this).val(); 
    }).get();

    let master = $("#master_select").val();
    let secondary = selected.find(id => id.toString() !== master.toString());

    $.ajax({
        url: "{{ route('contacts.merge.preview') }}",
        type: "POST",
        data: {
            master_id: master,
            secondary_id: secondary,
            _token: "{{ csrf_token() }}"
        },
        success: function(res){

            if(res.status !== "success"){
                alert("Error generating preview");
                return;
            }

            window.location.href = res.data.redirect;
        }
    });

});

</script>

@endsection
