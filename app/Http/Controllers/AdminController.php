<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Community;
use App\Models\JoinRequest;
use App\Models\Feedback;
use App\Models\Requirement;
use App\Models\RequirementAnswer;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $approvedEmails = JoinRequest::where('status', 'approved')->pluck('user_email')->unique()->toArray();
        
        return view('admin.dashboard', [
            'totalUsers' => User::where('role', 'user')->whereIn('email', $approvedEmails)->count(),
            'totalAdmins' => User::where('role', 'admin')->count(),
            'totalCommunities' => Community::count(),
            'pending' => JoinRequest::where('status', 'pending')->count(),
            'approved' => JoinRequest::where('status', 'approved')->count(),
            'rejected' => JoinRequest::where('status', 'rejected')->count(),
            'cancelled' => JoinRequest::where('status', 'cancelled')->count(),
            'left' => JoinRequest::where('status', 'left')->count(),
            'feedback' => Feedback::count(),
        ]);
    }

    public function requests()
    {
        $requests = JoinRequest::where('status', 'pending')
            ->orderBy('total_point', 'desc')
            ->get();
        return view('admin.requests', compact('requests'));
    }

    public function requestsByStatus($status)
    {
        $allowedStatuses = ['pending', 'approved', 'rejected', 'cancelled', 'left'];
        if (!in_array($status, $allowedStatuses)) {
            abort(404);
        }

        if ($status === 'pending') {
            return redirect('/admin/requests');
        }

        $requests = JoinRequest::where('status', $status)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.requests-status', compact('requests', 'status'));
    }

    public function viewRequest($id)
    {
        $joinRequest = JoinRequest::findOrFail($id);
        $user = User::where('email', $joinRequest->user_email)->first();
        
        $answers = RequirementAnswer::where('join_request_id', (string) $joinRequest->_id)->get();
        if ($answers->isEmpty()) {
            $answers = RequirementAnswer::where('user_email', $joinRequest->user_email)
                ->where('community_name', $joinRequest->community_name)
                ->get();
        }

        // Load requirements for this community to show other choices and points
        $requirements = Requirement::where('community_name', $joinRequest->community_name)->get();

        return view('admin.request-detail', compact('joinRequest', 'user', 'answers', 'requirements'));
    }

    public function approve($id)
    {
        $request = JoinRequest::findOrFail($id);
        $request->status = 'approved';
        $request->save();

        return redirect('/admin/requests')->with('success', 'Pendaftaran berhasil disetujui.');
    }

    public function rejectForm($id)
    {
        $joinRequest = JoinRequest::findOrFail($id);
        $user = User::where('email', $joinRequest->user_email)->first();
        return view('admin.reject-form', compact('joinRequest', 'user'));
    }

    public function reject(Request $request, $id)
    {
        $joinRequest = JoinRequest::findOrFail($id);

        $request->validate([
            'reject_reason' => 'required|string|min:3|max:1000',
        ]);

        $joinRequest->status = 'rejected';
        $joinRequest->reject_reason = $request->reject_reason;
        $joinRequest->rejected_at = now()->toDateTimeString();
        $joinRequest->save();

        return redirect('/admin/requests')->with('success', 'Pendaftaran berhasil ditolak.');
    }

    public function feedbacks()
    {
        $communities = Community::all();
        $communityStats = [];

        foreach ($communities as $community) {
            $avgRating = Feedback::where('community_name', $community->name)->avg('rating');
            $feedbackCount = Feedback::where('community_name', $community->name)->count();

            $communityStats[] = [
                'name' => $community->name,
                'category' => $community->category,
                'avg_rating' => $avgRating ? round($avgRating, 1) : 0,
                'feedback_count' => $feedbackCount,
            ];
        }

        $feedbacks = Feedback::orderBy('_id', 'desc')->get();

        return view('admin.feedbacks', compact('communityStats', 'feedbacks'));
    }

    public function dashboardCommunities()
    {
        $communities = Community::all();

        // Attach requirement count and applicant count per community
        $communityData = $communities->map(function ($community) {
            $requirementCount = Requirement::where('community_name', $community->name)->count();
            $applicantCount   = JoinRequest::where('community_name', $community->name)->count();

            return [
                'id'                => (string) $community->_id,
                'name'              => $community->name,
                'category'          => $community->category,
                'description'       => $community->description,
                'purpose'           => $community->purpose,
                'created_by'        => $community->created_by,
                'created_at'        => $community->created_at,
                'requirement_count' => $requirementCount,
                'applicant_count'   => $applicantCount,
            ];
        });

        return view('admin.dashboard-communities', compact('communityData'));
    }

    public function dashboardUsers()
    {
        $approvedEmails = JoinRequest::where('status', 'approved')->pluck('user_email')->unique()->toArray();
        $users = User::where('role', 'user')->whereIn('email', $approvedEmails)->orderBy('name')->get();

        $userData = $users->map(function ($user) {
            $joinCount  = JoinRequest::where('user_email', $user->email)
                ->where('status', 'approved')
                ->count();
            $lastRequest = JoinRequest::where('user_email', $user->email)
                ->where('status', 'approved')
                ->orderBy('updated_at', 'desc')
                ->first();

            return [
                'id'          => (string) $user->_id,
                'name'        => $user->name,
                'email'       => $user->email,
                'role'        => $user->role,
                'join_count'  => $joinCount,
                'last_status' => $lastRequest ? $lastRequest->status : null,
                'last_community' => $lastRequest ? $lastRequest->community_name : null,
            ];
        });

        return view('admin.dashboard-users', compact('userData'));
    }

    public function dashboardAdmins()
    {
        $admins = User::where('role', 'admin')->orderBy('name')->get();

        return view('admin.dashboard-admins', compact('admins'));
    }
}