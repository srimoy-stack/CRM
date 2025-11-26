{{-- resources/views/contacts/_form.blade.php --}}
{{-- Task spec (uploaded): /mnt/data/PHP Task.pdf --}}

@php
    // Ensure variables exist for both create & edit views
    $contact = $contact ?? null;
    $customFields = $customFields ?? collect();

    // Helper: safe JSON check
    if (! function_exists('isJson')) {
        function isJson($str) {
            if (!is_string($str)) return false;
            json_decode($str);
            return json_last_error() === JSON_ERROR_NONE;
        }
    }

    // Helper: safe value -> string for input value attribute
    if (! function_exists('value_to_string')) {
        function value_to_string($v) {
            if (is_null($v)) return '';
            if (is_array($v)) return implode(',', $v); // for display in text inputs
            return (string) $v;
        }
    }
@endphp

{{-- BASIC FIELDS --}}
<div style="margin-bottom:12px;">
    <label style="font-weight:bold;">Name</label>
    <input type="text" name="name"
           value="{{ old('name', $contact->name ?? '') }}"
           style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;">
</div>

<div style="display:flex;gap:10px;margin-bottom:12px;">
    <div style="flex:1;">
        <label style="font-weight:bold;">Primary Email</label>
        <input type="email" name="primary_email"
               value="{{ old('primary_email', $contact->primary_email ?? '') }}"
               style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;">
    </div>

    <div style="width:220px;">
        <label style="font-weight:bold;">Primary Phone</label>
        <input type="text" name="primary_phone"
               value="{{ old('primary_phone', $contact->primary_phone ?? '') }}"
               style="width:100%;padding:10px;border:1px solid #ccc;border-radius:5px;">
    </div>
</div>

<div style="margin-bottom:12px;">
    <label style="font-weight:bold;">Gender</label><br>
    @php $g = old('gender', $contact->gender ?? '') @endphp
    <label style="margin-right:10px;">
        <input type="radio" name="gender" value="male" {{ $g === 'male' ? 'checked' : '' }}> Male
    </label>
    <label style="margin-right:10px;">
        <input type="radio" name="gender" value="female" {{ $g === 'female' ? 'checked' : '' }}> Female
    </label>
    <label>
        <input type="radio" name="gender" value="other" {{ $g === 'other' ? 'checked' : '' }}> Other
    </label>
</div>

{{-- ADDITIONAL EMAILS --}}
<div style="margin-bottom:16px;">
    <label style="font-weight:bold;">Additional Emails</label>
    <div id="extraEmails">
        @php
            $oldEmails = old('emails',
                $contact ? ($contact->emails->pluck('email')->toArray() ?? []) : []
            );
        @endphp

        @foreach((array)$oldEmails as $email)
            <div class="extra-row" style="display:flex;gap:8px;margin-top:8px;">
                <input type="email" name="emails[]" value="{{ $email }}" style="flex:1;padding:8px;border:1px solid #ccc;border-radius:4px;">
                <button type="button" onclick="this.closest('.extra-row').remove()" style="padding:6px 8px;background:#dc3545;color:white;border:none;border-radius:4px;">Remove</button>
            </div>
        @endforeach
    </div>

    <button type="button" id="addEmailBtn" style="margin-top:8px;padding:8px 12px;background:#2d89ef;color:#fff;border:none;border-radius:5px;">
        + Add Email
    </button>
</div>

{{-- ADDITIONAL PHONES --}}
<div style="margin-bottom:16px;">
    <label style="font-weight:bold;">Additional Phones</label>
    <div id="extraPhones">
        @php
            $oldPhones = old('phones',
                $contact ? ($contact->phones->pluck('phone')->toArray() ?? []) : []
            );
        @endphp

        @foreach((array)$oldPhones as $phone)
            <div class="extra-row" style="display:flex;gap:8px;margin-top:8px;">
                <input type="text" name="phones[]" value="{{ $phone }}" style="flex:1;padding:8px;border:1px solid #ccc;border-radius:4px;">
                <button type="button" onclick="this.closest('.extra-row').remove()" style="padding:6px 8px;background:#dc3545;color:white;border:none;border-radius:4px;">Remove</button>
            </div>
        @endforeach
    </div>

    <button type="button" id="addPhoneBtn" style="margin-top:8px;padding:8px 12px;background:#2d89ef;color:#fff;border:none;border-radius:5px;">
        + Add Phone
    </button>
</div>

{{-- FILES --}}
<div style="margin-bottom:16px;">
    <label style="font-weight:bold;">Profile Image</label>
    <input type="file" name="files[profile_image]" style="margin-top:6px;">
    @if($contact && $contact->files)
        @php $profile = $contact->files->firstWhere('type','profile_image') @endphp
        @if($profile)
            <div style="margin-top:8px;"><small>Current: {{ $profile->original_name }}</small></div>
        @endif
    @endif
</div>

<div style="margin-bottom:16px;">
    <label style="font-weight:bold;">Additional File</label>
    <input type="file" name="files[additional_file]" style="margin-top:6px;">
    @if($contact && $contact->files)
        @php $doc = $contact->files->firstWhere('type','additional_file') @endphp
        @if($doc)
            <div style="margin-top:8px;"><small>Current: {{ $doc->original_name }}</small></div>
        @endif
    @endif
</div>

{{-- CUSTOM FIELDS --}}
<div style="margin-top:14px;padding:12px;border:1px solid #eee;border-radius:6px;">
    <h4 style="margin:0 0 10px 0;">Custom Fields</h4>

    @foreach($customFields as $field)
        @php
            // Determine incoming value order:
            // 1) old('custom_fields.<id>') (user submitted, pref)
            // 2) contact's stored value (edit)
            // 3) null
            $oldField = old("custom_fields.{$field->id}");

            if ($oldField !== null) {
                $rawVal = $oldField;
            } else {
                // attempt to find stored value
                $stored = $contact ? $contact->customFields->firstWhere('custom_field_definition_id', $field->id) : null;
                $rawVal = $stored ? $stored->value : null;
            }

            // normalize value: if JSON string, decode to array; otherwise keep scalar
            if (is_string($rawVal) && isJson($rawVal)) {
                $value = json_decode($rawVal, true);
            } else {
                $value = $rawVal;
            }

            // convenience for options
            $options = $field->metadata['options'] ?? [];
        @endphp

        <div style="margin-bottom:12px;">
            <label style="font-weight:bold;display:block;margin-bottom:6px;">{{ $field->name }}</label>

            @switch($field->field_type)
                @case('text')
                    <input type="text" name="custom_fields[{{ $field->id }}]" value="{{ e(value_to_string(old("custom_fields.{$field->id}", $value))) }}" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                    @break

                @case('number')
                    <input type="number" name="custom_fields[{{ $field->id }}]" value="{{ e(value_to_string(old("custom_fields.{$field->id}", $value))) }}" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                    @break

                @case('date')
                    <input type="date" name="custom_fields[{{ $field->id }}]" value="{{ e(value_to_string(old("custom_fields.{$field->id}", $value))) }}" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                    @break

                @case('textarea')
                    <textarea name="custom_fields[{{ $field->id }}]" rows="3" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">{{ e(old("custom_fields.{$field->id}", is_array($value) ? implode(',', $value) : ($value ?? ''))) }}</textarea>
                    @break

                @case('select')
                @case('dropdown')
                    <select name="custom_fields[{{ $field->id }}]" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
                        <option value="">-- Select --</option>
                        @foreach($options as $opt)
                            <option value="{{ $opt }}" @selected((string)old("custom_fields.{$field->id}", (string)$value) === (string)$opt)>{{ $opt }}</option>
                        @endforeach
                    </select>
                    @break

                @case('checkbox')
                    @php
                        // value may be array or comma-separated string
                        if (is_array($value)) {
                            $vals = $value;
                        } elseif (is_string($value) && strlen($value)) {
                            $vals = explode(',', $value);
                        } else {
                            $vals = [];
                        }
                    @endphp

                    @foreach($options as $opt)
                        <label style="display:block;margin-top:6px;">
                            <input type="checkbox" name="custom_fields[{{ $field->id }}][]" value="{{ $opt }}" @if(in_array((string)$opt, array_map('strval', $vals))) checked @endif>
                            {{ $opt }}
                        </label>
                    @endforeach
                    @break

                @case('radio')
                    @foreach($options as $opt)
                        <label style="display:inline-block;margin-right:12px;margin-top:6px;">
                            <input type="radio" name="custom_fields[{{ $field->id }}]" value="{{ $opt }}" @if((string)old("custom_fields.{$field->id}", (string)$value) === (string)$opt) checked @endif>
                            {{ $opt }}
                        </label>
                    @endforeach
                    @break

                @default
                    <input type="text" name="custom_fields[{{ $field->id }}]" value="{{ e(value_to_string(old("custom_fields.{$field->id}", $value))) }}" style="width:100%;padding:8px;border:1px solid #ccc;border-radius:4px;">
            @endswitch
        </div>
    @endforeach
</div>

{{-- Add/Remove row JS (keeps form friendly UX) --}}
<script>
    document.getElementById('addEmailBtn')?.addEventListener('click', function () {
        const container = document.getElementById('extraEmails');
        const div = document.createElement('div');
        div.className = 'extra-row';
        div.style = 'display:flex;gap:8px;margin-top:8px;';
        div.innerHTML = `<input type="email" name="emails[]" style="flex:1;padding:8px;border:1px solid #ccc;border-radius:4px;">
                         <button type="button" onclick="this.closest('.extra-row').remove()" style="padding:6px 8px;background:#dc3545;color:white;border:none;border-radius:4px;">Remove</button>`;
        container.appendChild(div);
    });

    document.getElementById('addPhoneBtn')?.addEventListener('click', function () {
        const container = document.getElementById('extraPhones');
        const div = document.createElement('div');
        div.className = 'extra-row';
        div.style = 'display:flex;gap:8px;margin-top:8px;';
        div.innerHTML = `<input type="text" name="phones[]" style="flex:1;padding:8px;border:1px solid #ccc;border-radius:4px;">
                         <button type="button" onclick="this.closest('.extra-row').remove()" style="padding:6px 8px;background:#dc3545;color:white;border:none;border-radius:4px;">Remove</button>`;
        container.appendChild(div);
    });
</script>
