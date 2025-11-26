@extends('layouts.app')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2 style="margin:0;">Custom Fields</h2>
    <a href="{{ route('custom-fields.create') }}"
       style="padding:10px 15px;background:#2d89ef;color:white;border-radius:5px;text-decoration:none;">
        + Add Custom Field
    </a>
</div>

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
    <div style="padding:10px;background:#d4edda;color:#155724;border-radius:5px;margin-bottom:15px;">
        ✓ {{ session('success') }}
    </div>
@endif

{{-- ERROR MESSAGE --}}
@if(session('error'))
    <div style="padding:10px;background:#f8d7da;color:#721c24;border-radius:5px;margin-bottom:15px;">
        ✗ {{ session('error') }}
    </div>
@endif

@if(count($fields) > 0)
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;background:white;box-shadow:0 1px 3px rgba(0,0,0,0.1);">
            <thead>
                <tr style="background:#f8f9fa;border-bottom:2px solid #dee2e6;">
                    <th style="padding:12px;text-align:left;font-weight:600;">Field Name</th>
                    <th style="padding:12px;text-align:left;font-weight:600;">Field Type</th>
                    <th style="padding:12px;text-align:left;font-weight:600;">Options</th>
                    <th style="padding:12px;text-align:center;font-weight:600;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($fields as $field)
                <tr style="border-bottom:1px solid #dee2e6;transition:background 0.2s;">

                    {{-- Field Name --}}
                    <td style="padding:12px;border:1px solid #ddd;">
                        <strong>{{ $field->name }}</strong>
                    </td>

                    {{-- Field Type --}}
                    <td style="padding:12px;border:1px solid #ddd;">
                        <span style="background:#e7f3ff;color:#0066cc;padding:4px 8px;border-radius:3px;font-size:12px;">
                            {{ ucfirst($field->field_type) }}
                        </span>
                    </td>

                    {{-- Options (metadata JSON) --}}
                    <td style="padding:12px;border:1px solid #ddd;">
                        @php
                            $options = $field->metadata['options'] ?? [];
                        @endphp

                        @if(count($options))
                            <small>{{ implode(', ', array_slice($options, 0, 3)) }}{{ count($options) > 3 ? '...' : '' }}</small>
                        @else
                            <span style="color:#999;">-</span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td style="padding:12px;border:1px solid #ddd;text-align:center;">
                        <a href="{{ route('custom-fields.edit', $field->id) }}"
                           style="padding:6px 12px;background:#ffc107;color:black;border-radius:4px;margin-right:5px;text-decoration:none;font-size:12px;display:inline-block;">
                            Edit
                        </a>

                        <form action="{{ route('custom-fields.destroy', $field->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Are you sure you want to delete this field?')"
                                    style="padding:6px 12px;background:#dc3545;color:white;border:none;border-radius:4px;cursor:pointer;font-size:12px;">
                                Delete
                            </button>
                        </form>
                    </td>

                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <div style="padding:30px;text-align:center;background:#f8f9fa;border-radius:5px;">
        <p style="color:#666;">No custom fields yet. <a href="{{ route('custom-fields.create') }}" style="color:#2d89ef;text-decoration:none;"><strong>Create one now</strong></a></p>
    </div>
@endif

@endsection