<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\JoinRequest;
use App\Models\Requirement;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function adminIndex()
    {
        $communities = Community::all();
        return view('admin.communities', compact('communities'));
    }

    public function create()
    {
        return view('admin.communities.create');
    }

    public function store(Request $request)
    {
        Community::create([
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'purpose' => $request->purpose,
            'created_by' => auth()->user()->email,
            'created_at' => now()->toDateString(),
        ]);

        return redirect('/admin/communities')->with('success', 'Komunitas berhasil dibuat.');
    }

    public function edit($id)
    {
        $community = Community::findOrFail($id);
        return view('admin.communities.edit', compact('community'));
    }

    public function update(Request $request, $id)
    {
        $community = Community::findOrFail($id);

        $community->update([
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'purpose' => $request->purpose,
        ]);

        return redirect('/admin/communities')->with('success', 'Komunitas berhasil diperbarui.');
    }

    public function deleteConfirm($id)
    {
        $community = Community::findOrFail($id);
        $requirementsCount = Requirement::where('community_name', $community->name)->count();
        $requestsCount = JoinRequest::where('community_name', $community->name)->count();

        return view('admin.communities.delete', compact('community', 'requirementsCount', 'requestsCount'));
    }

    public function destroy($id)
    {
        $community = Community::findOrFail($id);
        
        Requirement::where('community_name', $community->name)->delete();
        JoinRequest::where('community_name', $community->name)->delete();
        
        $community->delete();

        return redirect('/admin/communities')->with('success', 'Komunitas berhasil dihapus.');
    }

    public function userIndex()
    {
        $communities = Community::all();
        
        $myRequests = JoinRequest::where('user_email', auth()->user()->email)
            ->orderBy('_id', 'desc')
            ->get()
            ->unique('community_name')
            ->keyBy('community_name');

        return view('user.communities', compact('communities', 'myRequests'));
    }

    public function userShow($id)
    {
        $community = Community::findOrFail($id);
        $requirementsCount = Requirement::where('community_name', $community->name)->count();
        
        $request = JoinRequest::where('user_email', auth()->user()->email)
            ->where('community_name', $community->name)
            ->orderBy('_id', 'desc')
            ->first();

        return view('user.community-detail', compact('community', 'requirementsCount', 'request'));
    }
}