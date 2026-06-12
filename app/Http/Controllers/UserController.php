<?php

namespace App\Http\Controllers;

use App\Models\JoinRequest;
use App\Models\Community;
use App\Models\Feedback;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        $email = auth()->user()->email;

        $stats = [
            'total' => JoinRequest::where('user_email', $email)->count(),
            'pending' => JoinRequest::where('user_email', $email)->where('status', 'pending')->count(),
            'approved' => JoinRequest::where('user_email', $email)->where('status', 'approved')->count(),
            'rejected' => JoinRequest::where('user_email', $email)->where('status', 'rejected')->count(),
            'cancelled' => JoinRequest::where('user_email', $email)->where('status', 'cancelled')->count(),
        ];

        // Fetch recent activities (registrations that were recently created or updated)
        $activities = JoinRequest::where('user_email', $email)
            ->orderBy('updated_at', 'desc')
            ->orderBy('_id', 'desc')
            ->take(5)
            ->get();

        // Fetch joined communities for 'Manage Your Communities' section
        $joinedRequests = JoinRequest::where('user_email', $email)
            ->where('status', 'approved')
            ->get();
        $joinedCommunityNames = $joinedRequests->pluck('community_name')->toArray();
        $joinedCommunities = Community::whereIn('name', $joinedCommunityNames)->get()->keyBy('name');

        return view('user.dashboard', compact('stats', 'activities', 'joinedRequests', 'joinedCommunities'));
    }

    public function myRequests()
    {
        // Display active and non-cancelled requests in myRequests
        $requests = JoinRequest::where('user_email', auth()->user()->email)
            ->orderBy('_id', 'desc')
            ->get();

        return view('user.my-requests', compact('requests'));
    }

    public function cancelRequest($id)
    {
        $request = JoinRequest::where('user_email', auth()->user()->email)
            ->findOrFail($id);

        if ($request->status === 'pending') {
            $request->status = 'cancelled';
            $request->save();
            return redirect('/user/my-requests')->with('success', 'Pendaftaran berhasil dibatalkan.');
        }

        return redirect('/user/my-requests')->with('error', 'Hanya pendaftaran berstatus pending yang dapat dibatalkan.');
    }

    public function leaveForm($id)
    {
        $joinRequest = JoinRequest::where('user_email', auth()->user()->email)
            ->findOrFail($id);

        if ($joinRequest->status !== 'approved') {
            return redirect('/user/my-requests')->with('error', 'Anda hanya dapat meninggalkan komunitas yang telah disetujui.');
        }

        return view('user.leave', compact('joinRequest'));
    }

    public function leaveSubmit(\Illuminate\Http\Request $request, $id)
    {
        $joinRequest = JoinRequest::where('user_email', auth()->user()->email)
            ->findOrFail($id);

        if ($joinRequest->status !== 'approved') {
            return redirect('/user/my-requests')->with('error', 'Anda hanya dapat meninggalkan komunitas yang telah disetujui.');
        }

        $request->validate([
            'leave_reason' => 'required|string|min:5|max:1000',
        ]);

        $joinRequest->status = 'left';
        $joinRequest->leave_reason = $request->leave_reason;
        $joinRequest->left_at = now()->toDateTimeString();
        $joinRequest->save();

        return redirect('/user/my-requests')->with('success', 'Anda telah berhasil keluar dari komunitas ' . $joinRequest->community_name . '.');
    }


    public function history()
    {
        $requests = JoinRequest::where('user_email', auth()->user()->email)
            ->orderBy('_id', 'desc')
            ->get();

        return view('user.history', compact('requests'));
    }

    public function feedbackForm($id)
    {
        $community = Community::findOrFail($id);

        $isApproved = JoinRequest::where('user_email', auth()->user()->email)
            ->where('community_name', $community->name)
            ->where('status', 'approved')
            ->exists();

        if (!$isApproved) {
            return redirect('/user/communities')->with('error', 'Anda hanya bisa memberikan feedback untuk komunitas yang pendaftarannya sudah disetujui.');
        }

        // Check if user already gave feedback
        $existingFeedback = Feedback::where('user_email', auth()->user()->email)
            ->where('community_name', $community->name)
            ->first();

        return view('user.feedback', compact('community', 'existingFeedback'));
    }

    public function submitFeedback(Request $request, $id)
    {
        $community = Community::findOrFail($id);

        $isApproved = JoinRequest::where('user_email', auth()->user()->email)
            ->where('community_name', $community->name)
            ->where('status', 'approved')
            ->exists();

        if (!$isApproved) {
            return redirect('/user/communities')->with('error', 'Anda hanya bisa memberikan feedback untuk komunitas yang pendaftarannya sudah disetujui.');
        }

        $request->validate([
            'rating' => 'required|integer|between:1,5',
            'feedback' => 'required|string|min:5',
        ]);

        // Create or update feedback
        Feedback::updateOrCreate(
            [
                'user_email' => auth()->user()->email,
                'community_name' => $community->name,
            ],
            [
                'rating' => (int) $request->rating,
                'feedback' => $request->feedback,
                'created_at' => now()->toDateString(),
            ]
        );

        return redirect('/user/communities')->with('success', 'Feedback dan rating berhasil dikirim.');
    }
}