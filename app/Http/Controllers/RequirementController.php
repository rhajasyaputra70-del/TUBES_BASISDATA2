<?php

namespace App\Http\Controllers;

use App\Models\Requirement;
use App\Models\Community;
use Illuminate\Http\Request;

class RequirementController extends Controller
{
    public function index()
    {
        // Get all communities with their requirement counts
        $communities = Community::all();
        $requirements = Requirement::all();

        // Group requirements by community_name and count them
        $requirementCounts = $requirements->groupBy('community_name')->map->count();

        return view('admin.requirements', compact('communities', 'requirementCounts'));
    }

    public function communityRequirements($communityName)
    {
        $communityName = urldecode($communityName);
        $community = Community::where('name', $communityName)->first();

        if (!$community) {
            return redirect('/admin/requirements')->with('error', 'Komunitas tidak ditemukan.');
        }

        $requirements = Requirement::where('community_name', $communityName)->get();

        return view('admin.requirements.community', compact('community', 'requirements', 'communityName'));
    }

    public function create(Request $request)
    {
        $communities = Community::all();
        $selectedCommunity = $request->query('community', null);
        return view('admin.requirements.create', compact('communities', 'selectedCommunity'));
    }

    public function store(Request $request)
    {
        // Build options array from submitted option_answer[] and option_point[]
        $options = [];
        $answers = $request->input('option_answer', []);
        $points  = $request->input('option_point', []);
        foreach ($answers as $i => $answer) {
            if (trim($answer) !== '') {
                $options[] = [
                    'answer' => trim($answer),
                    'point'  => (int) ($points[$i] ?? 0),
                ];
            }
        }

        Requirement::create([
            'community_name' => $request->community_name,
            'question'       => $request->question,
            'type'           => $request->type,
            'options'        => $options,
            'required'       => true,
        ]);

        return redirect('/admin/requirements/community/' . urlencode($request->community_name))->with('success', 'Requirement berhasil dibuat.');
    }

    public function edit($id)
    {
        $requirement = Requirement::findOrFail($id);
        $communities = Community::all();
        return view('admin.requirements.edit', compact('requirement', 'communities'));
    }

    public function update(Request $request, $id)
    {
        $requirement = Requirement::findOrFail($id);

        // Build options array from submitted option_answer[] and option_point[]
        $options = [];
        $answers = $request->input('option_answer', []);
        $points  = $request->input('option_point', []);
        foreach ($answers as $i => $answer) {
            if (trim($answer) !== '') {
                $options[] = [
                    'answer' => trim($answer),
                    'point'  => (int) ($points[$i] ?? 0),
                ];
            }
        }

        $requirement->update([
            'community_name' => $request->community_name,
            'question'       => $request->question,
            'type'           => $request->type,
            'options'        => $options,
        ]);

        return redirect('/admin/requirements/community/' . urlencode($request->community_name))->with('success', 'Requirement berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $requirement = Requirement::findOrFail($id);
        $communityName = $requirement->community_name;
        $requirement->delete();
        return redirect('/admin/requirements/community/' . urlencode($communityName))->with('success', 'Requirement berhasil dihapus.');
    }
}