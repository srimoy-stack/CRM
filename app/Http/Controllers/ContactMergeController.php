<?php

namespace App\Http\Controllers;

use App\Http\Requests\MergeContactsRequest;
use App\Repositories\ContactRepository;
use App\Services\MergeService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class ContactMergeController extends Controller
{
    use ApiResponse;

    protected MergeService $mergeService;
    protected ContactRepository $contacts;

    public function __construct(MergeService $mergeService, ContactRepository $contacts)
    {
        $this->middleware('auth');
        $this->mergeService = $mergeService;
        $this->contacts     = $contacts;
    }

    /**
     * Load the main merge page with a list of contacts
     */
    public function showMergePage()
    {
        $contacts = $this->contacts->query()
            ->with(['emails', 'phones'])
            ->orderBy('name')
            ->get();

        return view('contacts.merge', compact('contacts'));
    }

    /**
     * Preview merge before executing (AJAX).
     * Returns JSON with redirect URL.
     */
    public function preview(Request $request)
    {
        try {
            $masterId = $request->input('master_id');
            $secondaryId = $request->input('secondary_id');

            if (!$masterId || !$secondaryId) {
                return $this->error("Master and Secondary IDs are required", 422);
            }

            // Build preview page route (use previewPage route name)
            $url = route('contacts.merge.previewPage', [
                'master_id' => $masterId,
                'secondary_id' => $secondaryId
            ]);

            return $this->success(['redirect' => $url]);
        } catch (Throwable $e) {
            Log::error("Preview failed: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return $this->error("Preview failed", 500);
        }
    }

    /**
     * Display the preview page for master/secondary details (GET).
     */
    public function previewPage(Request $request)
    {
        $masterId = $request->query('master_id');
        $secondaryId = $request->query('secondary_id');

        if (!$masterId || !$secondaryId) {
            abort(404, "Missing IDs");
        }

        $master = \App\Models\Contact::with(['emails', 'phones', 'customFields.definition'])->find($masterId);
        $secondary = \App\Models\Contact::with(['emails', 'phones', 'customFields.definition'])->find($secondaryId);

        if (!$master || !$secondary) {
            abort(404, "Contacts not found");
        }

        // Prepare custom fields for display
        $masterCustom = $master->customFields->map(function ($f) {
            return [
                'label' => $f->definition->name ?? 'Field',
                'value' => $f->value,
            ];
        });

        $secondaryCustom = $secondary->customFields->map(function ($f) {
            return [
                'label' => $f->definition->name ?? 'Field',
                'value' => $f->value,
            ];
        });

        // Detect basic conflicts
        $conflicts = [];
        if ($master->name !== $secondary->name) {
            $conflicts[] = ['field' => 'name', 'master' => $master->name, 'secondary' => $secondary->name];
        }
        if ($master->primary_email !== $secondary->primary_email) {
            $conflicts[] = ['field' => 'primary_email', 'master' => $master->primary_email, 'secondary' => $secondary->primary_email];
        }
        if ($master->primary_phone !== $secondary->primary_phone) {
            $conflicts[] = ['field' => 'primary_phone', 'master' => $master->primary_phone, 'secondary' => $secondary->primary_phone];
        }

        return view('contacts.merge-preview', compact(
            'master',
            'secondary',
            'masterCustom',
            'secondaryCustom',
            'conflicts'
        ));
    }

    /**
     * Execute merge (POST). Uses MergeService for business logic.
     */
    public function merge(MergeContactsRequest $request)
    {
        try {
            $validated = $request->validated();

            $result = $this->mergeService->merge(
                masterId:    (int)$validated['master_id'],
                secondaryId: (int)$validated['secondary_id'],
                actorUserId: auth()->id(),
                policies: ['source' => 'manual'] // default policy, extendable
            );

            return $this->success(data: $result, message: 'Contacts merged successfully.');
        } catch (Throwable $e) {
            Log::error('Contact merge failed', [
                'master_id'    => $request->master_id ?? null,
                'secondary_id' => $request->secondary_id ?? null,
                'user_id'      => auth()->id(),
                'error'        => $e->getMessage(),
                'trace'        => $e->getTraceAsString(),
            ]);

            return $this->error(message: 'Merge failed due to an internal error.', status: 500);
        }
    }
}
