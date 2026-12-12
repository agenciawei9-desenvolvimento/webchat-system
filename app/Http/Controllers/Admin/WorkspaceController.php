<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorkspaceController extends Controller
{
    public function index()
    {
        $workspaces = Workspace::latest()->get();
        return view('admin.workspaces.index', compact('workspaces'));
    }

    public function create()
    {
        return view('admin.workspaces.form', ['workspace' => new Workspace()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']) . '-' . strtolower(Str::random(5));
        Workspace::create($data);
        return redirect()->route('admin.workspaces.index')->with('ok', 'Workspace criado.');
    }

    public function edit(Workspace $workspace)
    {
        return view('admin.workspaces.form', compact('workspace'));
    }

    public function update(Request $request, Workspace $workspace)
    {
        $data = $this->validateData($request, $workspace->id);
        $workspace->update($data);
        return redirect()->route('admin.workspaces.index')->with('ok', 'Workspace atualizado.');
    }

    public function destroy(Workspace $workspace)
    {
        $workspace->delete();
        return redirect()->route('admin.workspaces.index')->with('ok', 'Workspace removido.');
    }

    private function validateData(Request $request, $id = null): array
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:80|alpha_dash|unique:workspaces,slug,' . ($id ?? 'NULL') . ',id',
            'welcome_message' => 'nullable|string|max:1000',
            'auto_start_message' => 'nullable|string|max:1000',
            'primary_color' => 'nullable|string|max:20',
            'webhook_url' => 'nullable|url|max:255',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['primary_color'] = $data['primary_color'] ?: '#001D7E';
        return $data;
    }
}
