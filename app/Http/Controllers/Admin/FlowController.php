<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlowOption;
use App\Models\FlowStep;
use App\Models\Workspace;
use Illuminate\Http\Request;

class FlowController extends Controller
{
    public function index(Workspace $workspace)
    {
        $workspace->load(['flowSteps.options']);
        return view('admin.flows.index', compact('workspace'));
    }

    public function storeStep(Request $request, Workspace $workspace)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:120',
            'message' => 'required|string|max:2000',
            'is_start' => 'nullable|boolean',
            'is_handover' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);
        $data['is_start'] = $request->boolean('is_start');
        $data['is_handover'] = $request->boolean('is_handover');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if ($data['is_start']) {
            FlowStep::where('workspace_id', $workspace->id)->update(['is_start' => false]);
        }
        $workspace->flowSteps()->create($data);
        $this->ensureStart($workspace);
        return back()->with('ok', 'Etapa criada.');
    }

    public function updateStep(Request $request, Workspace $workspace, FlowStep $step)
    {
        $this->guard($workspace, $step);
        $data = $request->validate([
            'title' => 'nullable|string|max:120',
            'message' => 'required|string|max:2000',
            'is_start' => 'nullable|boolean',
            'is_handover' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
        ]);
        $data['is_start'] = $request->boolean('is_start');
        $data['is_handover'] = $request->boolean('is_handover');
        $data['sort_order'] = $data['sort_order'] ?? 0;
        if ($data['is_start']) {
            FlowStep::where('workspace_id', $workspace->id)->where('id','!=',$step->id)->update(['is_start' => false]);
        }
        $step->update($data);
        $this->ensureStart($workspace);
        return back()->with('ok', 'Etapa atualizada.');
    }

    public function destroyStep(Workspace $workspace, FlowStep $step)
    {
        $this->guard($workspace, $step);
        $step->delete();
        $this->ensureStart($workspace);
        return back()->with('ok', 'Etapa removida.');
    }

    public function storeOption(Request $request, Workspace $workspace, FlowStep $step)
    {
        $this->guard($workspace, $step);
        $data = $request->validate([
            'label' => 'required|string|max:200',
            'next_step_id' => 'nullable|integer|exists:flow_steps,id',
            'result_message' => 'nullable|string|max:2000',
            'sort_order' => 'nullable|integer',
        ]);
        if (!empty($data['next_step_id'])) {
            $next = FlowStep::where('id',$data['next_step_id'])->where('workspace_id',$workspace->id)->first();
            if (!$next) return back()->withErrors(['next_step_id'=>'Etapa destino inválida.']);
        }
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $step->options()->create($data);
        return back()->with('ok', 'Opção criada.');
    }

    public function updateOption(Request $request, Workspace $workspace, FlowStep $step, FlowOption $option)
    {
        $this->guard($workspace, $step);
        if ($option->flow_step_id != $step->id) abort(404);
        $data = $request->validate([
            'label' => 'required|string|max:200',
            'next_step_id' => 'nullable|integer|exists:flow_steps,id',
            'result_message' => 'nullable|string|max:2000',
            'sort_order' => 'nullable|integer',
        ]);
        if (!empty($data['next_step_id'])) {
            $next = FlowStep::where('id',$data['next_step_id'])->where('workspace_id',$workspace->id)->first();
            if (!$next) return back()->withErrors(['next_step_id'=>'Etapa destino inválida.']);
        } else {
            $data['next_step_id'] = null;
        }
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $option->update($data);
        return back()->with('ok', 'Opção atualizada.');
    }

    public function destroyOption(Workspace $workspace, FlowStep $step, FlowOption $option)
    {
        $this->guard($workspace, $step);
        if ($option->flow_step_id != $step->id) abort(404);
        $option->delete();
        return back()->with('ok', 'Opção removida.');
    }

    private function guard(Workspace $workspace, FlowStep $step): void
    {
        if ($step->workspace_id != $workspace->id) abort(404);
    }

    private function ensureStart(Workspace $workspace): void
    {
        $hasStart = FlowStep::where('workspace_id',$workspace->id)->where('is_start',true)->exists();
        if (!$hasStart) {
            $first = FlowStep::where('workspace_id',$workspace->id)->orderBy('sort_order')->orderBy('id')->first();
            if ($first) $first->update(['is_start'=>true]);
        }
    }
}
