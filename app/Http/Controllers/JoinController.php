<?php

namespace App\Http\Controllers;

use App\Models\Community;
use App\Models\Requirement;
use App\Models\JoinRequest;
use App\Models\RequirementAnswer;
use Illuminate\Http\Request;

class JoinController extends Controller
{
    public function form($id)
    {
        $community = Community::findOrFail($id);

        $requirements = Requirement::where('community_name', $community->name)->get();

        return view('user.join', compact('community', 'requirements'));
    }

    public function submit(Request $request, $id)
    {
        $community = Community::findOrFail($id);
        $communityName = $community->name;

        $requirements = Requirement::where('community_name', $communityName)->get();

        $totalPoint = 0;
        $answersData = [];

        foreach ($requirements as $requirement) {
            $field  = 'answer_' . $requirement->_id;
            $answer = $request->input($field);

            $earnedPoint = 0;

            // Find the matching option and retrieve its point value
            if ($answer !== null && is_array($requirement->options)) {
                foreach ($requirement->options as $option) {
                    $optionAnswer = is_array($option) ? ($option['answer'] ?? '') : ($option->answer ?? '');
                    $optionPoint  = is_array($option) ? ($option['point']  ?? 0)  : ($option->point  ?? 0);
                    if (strtolower(trim($answer)) === strtolower(trim($optionAnswer))) {
                        $earnedPoint = (int) $optionPoint;
                        break;
                    }
                }
            }

            $totalPoint += $earnedPoint;

            $answersData[] = [
                'question'     => $requirement->question,
                'answer'       => $answer,
                'earned_point' => $earnedPoint,
            ];
        }

        // Create the JoinRequest first to get the generated ID
        $joinRequest = JoinRequest::create([
            'user_email'     => auth()->user()->email,
            'community_name' => $communityName,
            'status'         => 'pending',
            'total_point'    => $totalPoint,
            'created_at'     => now()->toDateString(),
        ]);

        // Create RequirementAnswer records linked to this JoinRequest ID
        foreach ($answersData as $ans) {
            RequirementAnswer::create([
                'user_email'      => auth()->user()->email,
                'community_name'  => $communityName,
                'join_request_id' => (string) $joinRequest->_id,
                'question'        => $ans['question'],
                'answer'          => $ans['answer'],
                'earned_point'    => $ans['earned_point'],
            ]);
        }

        return redirect('/user/my-requests');
    }
}