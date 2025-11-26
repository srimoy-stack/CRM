<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;
use App\Services\ContactService;
use App\Repositories\ContactRepository;
use App\Repositories\CustomFieldDefinitionRepository;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\CustomFieldDefinition;


class ContactController extends Controller
{
    use ApiResponse;

    protected ContactService $service;
    protected ContactRepository $contacts;
    protected CustomFieldDefinitionRepository $customDefs;

    public function __construct(
        ContactService $service,
        ContactRepository $contacts,
        CustomFieldDefinitionRepository $customDefs
    ) {
        $this->middleware('auth');
        $this->service = $service;
        $this->contacts = $contacts;
        $this->customDefs = $customDefs;
    }

    /**
     * List contacts (supports AJAX filtering)
     */
public function create()
{
    // Always use repository since you injected it
    $customFields = $this->customDefs->all();

    return view('contacts.create', [
        'customFields' => $customFields,
    ]);
}

public function edit(Contact $contact)
{
    $customFields = $this->customDefs->all();

    return view('contacts.edit', [
        'contact' => $contact,
        'customFields' => $customFields
    ]);
}
public function show(Contact $contact)
{
    // load dynamic custom fields
    $customFields = $this->customDefs->all();

    return view('contacts.show', [
        'contact' => $contact->load(['emails', 'phones', 'customFields', 'files']),
        'customFields' => $customFields
    ]);
}


public function index(Request $request)
{
    $query = Contact::query();

    if ($request->name) {
        $query->where('name', 'LIKE', '%' . $request->name . '%');
    }

    if ($request->email) {
        $query->where('primary_email', 'LIKE', '%' . $request->email . '%');
    }

    if ($request->gender) {
        $query->where('gender', $request->gender);
    }

    // Always order
    $contacts = $query->orderBy('name')->get();

    if ($request->ajax()) {
        return view('contacts.index', compact('contacts'));
    }

    return view('contacts.index', compact('contacts'));
}


    /**
     * Store contact (AJAX)
     */
    public function store(StoreContactRequest $request)
    {
        $data = $request->validated();

        // Move uploaded files into data array as UploadedFile objects
        $files = [];
        if ($request->hasFile('files.profile_image')) {
            $files['profile_image'] = $request->file('files.profile_image');
        }
        if ($request->hasFile('files.additional_file')) {
            $files['additional_file'] = $request->file('files.additional_file');
        }
        if (!empty($files)) $data['files'] = $files;

        $contact = $this->service->create($data, auth()->id());

        return $this->success($contact, 'Contact created successfully.');
    }

    /**
     * Update contact
     */
    public function update(UpdateContactRequest $request, Contact $contact)
    {
        $data = $request->validated();

        // collect files
        $files = [];
        if ($request->hasFile('files.profile_image')) {
            $files['profile_image'] = $request->file('files.profile_image');
        }
        if ($request->hasFile('files.additional_file')) {
            $files['additional_file'] = $request->file('files.additional_file');
        }
        if (!empty($files)) $data['files'] = $files;

        $contact = $this->service->update($contact, $data, auth()->id());

        return $this->success($contact, 'Contact updated successfully.');
    }

    /**
     * Delete contact
     */
    public function destroy(Contact $contact)
    {
        $this->service->delete($contact);
        return $this->success(null, 'Contact deleted successfully.');
    }
}
