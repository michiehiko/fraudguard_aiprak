<?php

namespace App\Http\Controllers;

use App\Models\InferenceRule;
use App\Services\AuditLogger;
use App\Services\BackwardChainingEngine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KnowledgeBaseController extends Controller
{
    public function index()
    {
        $rules = InferenceRule::with('creator')->latest()->paginate(8);
        return view('knowledge_base', compact('rules'));
    }

    public function store(Request $request)
    {
        $data = $this->validateRule($request);
        $rule = InferenceRule::create([...$data, 'created_by' => Auth::id()]);

        AuditLogger::record('rule.created', "Rule \"{$rule->name}\" created.", 'InferenceRule', $rule->id);

        return back()->with('success', "Rule \"{$rule->name}\" created.");
    }

    public function update(Request $request, InferenceRule $knowledgeBase)
    {
        $data = $this->validateRule($request);
        $knowledgeBase->update($data);

        AuditLogger::record('rule.updated', "Rule \"{$knowledgeBase->name}\" updated.", 'InferenceRule', $knowledgeBase->id);

        return back()->with('success', "Rule updated.");
    }

    public function destroy(InferenceRule $knowledgeBase)
    {
        $name = $knowledgeBase->name;
        $id   = $knowledgeBase->id;
        $knowledgeBase->delete();

        AuditLogger::record('rule.deleted', "Rule \"{$name}\" deleted.", 'InferenceRule', $id);

        return back()->with('success', "Rule \"{$name}\" deleted.");
    }

    public function toggle(InferenceRule $knowledgeBase)
    {
        $knowledgeBase->update(['is_active' => !$knowledgeBase->is_active]);
        $state = $knowledgeBase->is_active ? 'activated' : 'deactivated';

        AuditLogger::record('rule.toggled', "Rule \"{$knowledgeBase->name}\" {$state}.", 'InferenceRule', $knowledgeBase->id);

        return back()->with('success', "Rule {$state}.");
    }

    public function test(Request $request, InferenceRule $knowledgeBase, BackwardChainingEngine $engine)
    {
        $txData = $request->validate([
            'amount'              => ['required', 'numeric'],
            'location'            => ['required', 'string'],
            'device_id'           => ['required', 'string'],
            'time_of_transaction' => ['required', 'string'],
            'account_history'     => ['required', 'in:normal,suspicious,new'],
            'transaction_type'    => ['required', 'in:transfer,withdrawal,payment'],
        ]);

        $result = $engine->analyze($txData);

        return response()->json($result);
    }

    private function validateRule(Request $request): array
    {
        $validated = $request->validate([
            'name'               => ['required', 'string', 'max:150'],
            'hypothesis'         => ['required', 'in:fraud,suspicious,normal'],
            'confidence_weight'  => ['required', 'numeric', 'min:0.01', 'max:100'],
            'is_active'          => ['nullable', 'boolean'],
            'conditions'         => ['required', 'array', 'min:1'],
            'conditions.*.field'    => ['required', 'in:amount,location,device_id,time_of_transaction,account_history,transaction_type'],
            'conditions.*.operator' => ['required', 'in:>,<,>=,<=,==,!=,contains'],
            'conditions.*.value'    => ['required', 'string'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        return $validated;
    }
}
