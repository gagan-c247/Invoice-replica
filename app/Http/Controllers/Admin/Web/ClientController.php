<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClientRequest;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Admin\Web\ProjectController;

class ClientController extends Controller
{
    public function index(Request $request)  {
        if ($request->expectsJson()) {
            $allClient = Client::query();
            if($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $allClient = $allClient->where(function($query) use ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('email', 'LIKE', "%{$search}%")
                          ->orWhere('phone', 'LIKE', "%{$search}%");
                });
            }
            $allClient = $allClient->orderByDesc('created_at')->paginate(50);
            return response()->json(['data' => $allClient], 200);
        }

        return view('admin.clients.index');
    }

    public function create() {
        return view('admin.clients.create');
    }

    public function store(ClientRequest $request) {
        $data = $request->validated();
        $client = Client::create($data);

        if ($client) {
            return response()->json([
                'success' => true,
                'message' => __('client.create_success', ['attribute' => 'Client']),
                'data' => $client
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => __('client.create_failed', ['attribute' => 'Client'])
            ], 422);
        }
    }

    public function edit($id)
    {
        $client = Client::findOrFail($id);
        return view('admin.clients.create', compact('client'));
    }

    public function update(ClientRequest $request, $id)
    {
        $client = Client::findOrFail($id);
        $data = $request->validated();
        $client->update($data);

        return redirect()
            ->route('clients.index')
            ->with('success', 'Client updated successfully');
    }

    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->delete();

        return response()->json([
            'message' => 'Client deleted successfully'
        ]);
    }

    public function updateStatus($id)
    {
        // 1. Get client from database
        $client = Client::findOrFail($id);

        // 2. Get current status
        $currentStatus = $client->status;

        // 3. Update status (example: toggle)
        $client->status = ($currentStatus == 'active') ? 'inactive' : 'active';

        // 4. Save changes
        $client->save();

        return response()->json([
            'success' => true,
            'message' => 'Client status updated successfully',
            'old_status' => $currentStatus,
            'new_status' => $client->status
        ]);
    }

    public function globalStore(Request $request)
    {
        try {
            // Validation
            $validated = $request->validate([
                'project_name'      => 'required|string|max:255',
                'organization_name' => 'required|string|max:255',
                'address'           => 'required|string',
            ]);

            // Store data
            $client = Client::create([
                'organization_name' => $validated['organization_name'],
                'address'           => $validated['address'],
            ]);

            Project::create([
                'project_name'      => $validated['project_name'],
                'client_id' => $client->id,
                'project_code' => (new ProjectController)->generateProjectCode(),
                'short_code' => 'Testing'
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Project added successfully',
                'data'    => Project::latest()->first(),
                'clientData' => Client::get()->keyBy('id')->toArray()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

}
