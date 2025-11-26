<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomFieldDefinitionRequest;
use App\Http\Requests\UpdateCustomFieldDefinitionRequest;
use App\Services\CustomFieldDefinitionService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CustomFieldDefinitionController extends Controller
{
    use ApiResponse;

    protected CustomFieldDefinitionService $service;

    public function __construct(CustomFieldDefinitionService $service)
    {
        $this->middleware('auth');
        $this->service = $service;
    }

    /**
     * List all custom fields
     */
    public function index(Request $request)
    {
        $definitions = $this->service->listAll();

        if ($request->ajax()) {
            return $this->success(['definitions' => $definitions]);
        }

        return view('custom-fields.index', ['fields' => $definitions]);
    }

    /**
     * Show CREATE page
     */
    public function create()
    {
        return view('custom-fields.create');
    }

    /**
     * Store a new custom field definition
     */
    public function store(StoreCustomFieldDefinitionRequest $request)
    {
        try {
            $data = $request->validated();

            // Pass validated data directly to service
            $definition = $this->service->create($data);

            return $this->success($definition, 'Custom field created successfully.');
        } catch (\Throwable $e) {
            report($e);
            return $this->error('Failed to create custom field.', 500);
        }
    }

    /**
     * Show EDIT page
     */
    public function edit(int $id)
    {
        $definition = $this->service->find($id);

        if (!$definition) {
            return abort(404);
        }

        return view('custom-fields.edit', compact('definition'));
    }

    /**
     * Update custom field
     */
    public function update(UpdateCustomFieldDefinitionRequest $request, int $id)
    {
        $definition = $this->service->find($id);

        if (!$definition) {
            return abort(404);
        }

        try {
            $data = $request->validated();
            $this->service->update($definition, $data);

            return redirect()
                ->route('custom-fields.index')
                ->with('success', 'Field updated successfully.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Update failed.');
        }
    }

    /**
     * Delete custom field
     */
    public function destroy(int $id)
    {
        $definition = $this->service->find($id);

        if (!$definition) {
            return abort(404);
        }

        try {
            $this->service->delete($definition);

            return redirect()
                ->route('custom-fields.index')
                ->with('success', 'Field deleted successfully.');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Delete failed.');
        }
    }
}