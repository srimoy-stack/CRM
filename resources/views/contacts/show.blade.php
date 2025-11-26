{{-- resources/views/contacts/show.blade.php --}}
@extends('layouts.app')

@section('content')
<h2 style="margin-bottom:12px;">Contact Details</h2>

<div style="display:flex;gap:20px;align-items:flex-start;">
    
    {{-- LEFT PANEL --}}
    <div style="flex:1;padding:16px;border:1px solid #eee;border-radius:8px;background:#fff;">
        
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <h3 style="margin:0;">{{ $contact->name }}</h3>

            @if(!$contact->is_active)
                <span style="background:#ffc107;color:#111;padding:6px 10px;border-radius:6px;font-weight:600;">
                    Merged / Inactive
                </span>
            @elseif($contact->merged_to_id)
                <span style="background:#f0ad4e;color:#111;padding:6px 10px;border-radius:6px;font-weight:600;">
                    Merged To #{{ $contact->merged_to_id }}
                </span>
            @endif
        </div>

        <p style="margin-top:10px;"><strong>Primary Email:</strong> {{ $contact->primary_email ?? '-' }}</p>
        <p><strong>Primary Phone:</strong> {{ $contact->primary_phone ?? '-' }}</p>
        <p><strong>Gender:</strong> {{ ucfirst($contact->gender ?? '-') }}</p>

        <h4 style="margin-top:18px;">Additional Emails</h4>
        <ul>
            @forelse($contact->emails as $email)
                <li>{{ $email->email }}</li>
            @empty
                <li>-</li>
            @endforelse
        </ul>

        <h4 style="margin-top:18px;">Additional Phones</h4>
        <ul>
            @forelse($contact->phones as $phone)
                <li>{{ $phone->phone }}</li>
            @empty
                <li>-</li>
            @endforelse
        </ul>

        {{-- CUSTOM FIELDS --}}
        <h4 style="margin-top:18px;">Custom Fields</h4>

        <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px;">
            @foreach($customFields as $field)
                @php
                    $existing = $contact->customFields
                        ->firstWhere('custom_field_definition_id', $field->id);
                    $val = $existing->value ?? '-';
                @endphp
                
                <div style="padding:8px;border:1px solid #f1f1f1;border-radius:6px;">
                    <strong>{{ $field->label }}</strong>
                    <div style="margin-top:6px;">{!! nl2br(e($val)) !!}</div>
                </div>
            @endforeach
        </div>

    </div>


    {{-- RIGHT PANEL --}}
    <div style="width:320px;">
        
        {{-- PROFILE IMAGE --}}
        <div style="padding:12px;border:1px solid #eee;border-radius:8px;background:#fff;margin-bottom:12px;text-align:center;">
            <h4 style="margin:6px 0;">Profile Image</h4>

            @php
                $profile = $contact->files->where('type','profile_image')->first();
            @endphp

            @if($profile)
                <img src="{{ asset('storage/' . $profile->path) }}" 
                     alt="profile" 
                     style="width:100%;height:auto;border-radius:6px;">
            @else
                <div style="height:140px;display:flex;align-items:center;justify-content:center;color:#888;border-radius:4px;">
                    No image
                </div>
            @endif
        </div>

        {{-- FILES --}}
        <div style="padding:12px;border:1px solid #eee;border-radius:8px;background:#fff;">
            <h4 style="margin:6px 0 12px 0;">Files</h4>

            @if($contact->files->count())
                <ul style="list-style:none;padding:0;margin:0;">
                    @foreach($contact->files as $file)
                        <li style="display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px dashed #eee;">
                            
                            <div>
                                <div style="font-weight:600;">{{ $file->original_name }}</div>

                                <div style="font-size:12px;color:#666;">
                                    {{ strtoupper(pathinfo($file->path, PATHINFO_EXTENSION)) }}  
                                    - 
                                    {{ round(Storage::disk('public')->size($file->path) / 1024, 2) }} KB
                                </div>
                            </div>

                            <div style="display:flex;gap:8px;">
                                <a href="{{ route('contacts.files.download', $file->id) }}" 
                                   class="btn"
                                   style="padding:6px 8px;background:#007bff;color:#fff;border-radius:4px;text-decoration:none;">
                                   Download
                                </a>

                                <form action="{{ route('contacts.files.destroy', $file->id) }}" 
                                      method="POST"
                                      onsubmit="return confirm('Delete file?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            style="padding:6px 8px;background:#dc3545;color:#fff;border-radius:4px;border:none;cursor:pointer;">
                                        Delete
                                    </button>
                                </form>
                            </div>

                        </li>
                    @endforeach
                </ul>
            @else
                <div style="color:#666;">No files uploaded.</div>
            @endif

        </div>
    </div>

</div>


{{-- MERGE HISTORY (Optional) --}}
@if(isset($mergeHistory) && $mergeHistory->count())
    <div style="margin-top:18px;padding:12px;border:1px solid #eee;border-radius:6px;background:#f8f9fa;">
        <h4 style="margin-top:0;">Merge History</h4>

        @foreach($mergeHistory as $history)
            <div style="margin-bottom:8px;">
                <strong>Merged From:</strong> Contact #{{ $history->secondary_contact_id }}
                <br>
                <small>{{ $history->created_at->format('d M Y, h:i A') }}</small>
            </div>
        @endforeach
    </div>
@endif

<a href="{{ route('contacts.index') }}" style="display:inline-block;margin-top:18px;">← Back to list</a>
@endsection
