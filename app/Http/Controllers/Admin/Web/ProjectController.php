<?php

namespace App\Http\Controllers\Admin\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectRequest;
use App\Models\Client;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

    public function index(Request $request)  {
        if ($request->expectsJson()) {

            $allProjects = Project::query();
            if($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $allProjects = $allProjects->where(function($query) use ($search) {
                    $query->where('project_name', 'LIKE', "%{$search}%")
                          ->orWhere('project_code', 'LIKE', "%{$search}%")
                          ->orWhere('short_code', 'LIKE', "%{$search}%");
                });
            }
            $allProjects = $allProjects->with('client:id,organization_name,name')->orderByDesc('created_at')->paginate(50);
            return response()->json(['data' => $allProjects], 200);
        }
        return view('admin.project.index');
    }

    public function create() {
        $clients = Client::get();
        return view('admin.project.create', compact('clients'));
    }

    public function store(ProjectRequest $request) {
        $data = $request->validated();
        $data['project_code'] = $this->generateProjectCode();
        $project = Project::create($data);

        if ($project) {
            return redirect()->route('projects.index')->with('success', __('project.create_success', ['attribute' => 'Project']));
        } else {
            return redirect()->back()->with('error', __('project.create_failed', ['attribute' => 'Project']))->withInput();
        }
    }

    public function edit($id)
    {
        $project = Project::findOrFail($id);
        $clients = Client::get();

        return view('admin.project.create', compact('project', 'clients'));
    }

    public function update(ProjectRequest $request, $id)
    {
        $project = Project::findOrFail($id);
        $data = $request->validated();
        $project->update($data);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully');
    }

    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return response()->json([
            'message' => 'Project deleted successfully'
        ]);
    }

    public function updateStatus($id)
    {
        // 1. Get project from database
        $project = Project::findOrFail($id);

        // 2. Get current status
        $currentStatus = $project->status;

        // 3. Update status (example: toggle)
        $project->status = ($currentStatus == 'active') ? 'inactive' : 'active';

        // 4. Save changes
        $project->save();

        return response()->json([
            'success' => true,
            'message' => 'Project status updated successfully',
            'old_status' => $currentStatus,
            'new_status' => $project->status
        ]);
    }

    public function generateProjectCode()
    {
        $lastProject = Project::orderBy('id', 'desc')->first();
        if ($lastProject) {
            $lastCode = $lastProject->project_code;
            $number = intval(substr($lastCode, 3)) + 1;
            return "PRJ" . str_pad($number, 3, '0', STR_PAD_LEFT);
        }
        return "PRJ001";
    }
}
