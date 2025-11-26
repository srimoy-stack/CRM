<div style="background:white;padding:15px;border-radius:8px;border:1px solid #ddd;">
    <table style="width:100%;border-collapse:collapse;">
        <thead>
            <tr style="background:#f0f0f0;">
                <th style="padding:10px;border:1px solid #ddd;">Select</th>
                <th style="padding:10px;border:1px solid #ddd;">Name</th>
                <th style="padding:10px;border:1px solid #ddd;">Email</th>
                <th style="padding:10px;border:1px solid:#ddd;">Phone</th>
                <th style="padding:10px;border:1px solid:#ddd;">Gender</th>
                <th style="padding:10px;border:1px solid:#ddd;">Actions</th>
            </tr>
        </thead>

        <tbody id="contacts_table_body">

            @foreach($contacts as $contact)
            <tr style="{{ $contact->is_active ? '' : 'opacity:0.6;background:#fafafa;' }}">

                <td style="padding:10px;border:1px solid #ddd;text-align:center;">
                    <input type="checkbox" class="merge-check" value="{{ $contact->id }}" 
                           {{ $contact->is_active ? '' : 'disabled' }}>
                </td>

                <td style="padding:10px;border:1px solid #ddd;">
                    {{ $contact->name }}
                    @if(!$contact->is_active)
                        <span style="margin-left:8px;padding:3px 6px;background:#ffc107;color:#000;border-radius:4px;font-size:12px;">Merged</span>
                    @elseif($contact->merged_to_id)
                        <span style="margin-left:8px;padding:3px 6px;background:#f0ad4e;color:#000;border-radius:4px;font-size:12px;">Merged → #{{ $contact->merged_to_id }}</span>
                    @endif
                </td>

                <td style="padding:10px;border:1px solid #ddd;">{{ $contact->primary_email }}</td>
                <td style="padding:10px;border:1px solid #ddd;">{{ $contact->primary_phone }}</td>
                <td style="padding:10px;border:1px solid #ddd;">{{ $contact->gender }}</td>

                <td style="padding:10px;border:1px solid #ddd;">
                    <a href="{{ route('contacts.show', $contact->id) }}" 
                       style="padding:6px 10px;background:#6c757d;color:white;border-radius:4px;text-decoration:none;margin-right:6px;">
                       View
                    </a>

                    <a href="{{ route('contacts.edit', $contact->id) }}" 
                       style="padding:6px 10px;background:#007bff;color:white;border-radius:4px;text-decoration:none;margin-right:6px;">
                       Edit
                    </a>

                    @if($contact->is_active)
                        <button onclick="deleteContact({{ $contact->id }})" 
                                style="padding:6px 10px;background:red;color:white;border:none;border-radius:4px;">
                            Delete
                        </button>
                    @else
                        <button disabled 
                                style="padding:6px 10px;background:#ccc;color:#666;border:none;border-radius:4px;">
                            Deleted
                        </button>
                    @endif
                </td>

            </tr>
            @endforeach

        </tbody>
    </table>
</div>
