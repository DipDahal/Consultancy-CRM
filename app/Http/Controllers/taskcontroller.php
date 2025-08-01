<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\task;
use App\Models\User;
use App\Models\agency;
use App\Models\event;

class taskcontroller extends Controller
{
    public function index()
    {
        $AuthUser = User::where('userName', '=', session('LoggedIn'))->get();
        $Agency = agency::find(session('agency'));
        $task = task::where('user', '=', session('LoggedIn'))->where('agencyId', '=', (session('agency')))->get();
        return view('task', ['task' => $task, 'AuthUser' => $AuthUser[0], 'Agency' => $Agency]);
    }
    public function add(Request $request)
    {
        $request->validate(
            [
                'Title' => 'required',
                'priority' => 'required',
                'duedate' => 'required|date',

                'description' => 'required'
            ]
        );
        $task = new task();
        $user = "";
        if(!empty($request->user)){

            $user = implode(",", $request->user);
        }
        $color = "#000000";
        if ($request->priority == '1') {
            $color = "#6600FF";
        } else if ($request->priority == '2') {
            $color = "#FFFF00";
        } else if ($request->priority == '3') {
            $color = "#FF0000";
        }
        try {
            $task->title = $request->post('Title');
            $task->taggedClient = $request->post('clientAdd');
            $task->Duedate = $request->post('duedate');
            $task->Priority = $request->post('priority');
            $task->user = $user;
            $task->branch = $request->post('branch');
            $task->status = '0';
            $task->agencyId = session('agency');
            $task->description = $request->post('description');
            $task->save();
            $event = new event();
            $event->agencyId = session('agency');
            $event->title = "Task " . $task->title . " is due";
            $event->startDate = $task->Duedate;
            $event->hour = "1";
            $event->assignTo = session('LoggedIn');
            $event->color = $color;
            $event->save();
            if (!empty($request->user)) {
                $event = new event();
                $event->agencyId = session('agency');
                $event->title = "  Task " . $task->title . " has been assigned to you";
                $event->startDate = $task->Duedate;
                $event->hour = "1";
                $event->assignTo = session('LoggedIn');
                $event->color = $color;
                $event->save();
            }
            return back()->with('status', 'Task Added Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Their is a problem while adding task ! Try again later.');
        }

    }
    public function update(Request $request)
    {
        $request->validate(
            [
                'id' => 'required|exists:task,id',
                'Title' => 'required',
                'priority' => 'required',
                'duedate' => 'required|date',
                'user' => 'required',
                'branch' => 'required',
                'description' => 'required'
            ]
        );
        $user = implode(",", $request->user);
        $task = task::find($request->id);
        if ($task->agencyId == session('agency')) {
            try {
                $task->title = $request->post('Title');
                $task->Duedate = $request->post('duedate');
                $task->Priority = $request->post('priority');
                $task->user = $user;
                $task->branch = $request->post('branch');
                $task->agencyId = session('agency');
                $task->description = $request->post('description');
                $task->update();
                return back()->with('status', 'Task Updated Successfully.');
            } catch (\Exception $e) {
                return back()->with('status', 'Their is a problem while updating task ! Try again later.');
            }
        } else {
            return back();
        }
    }
    public function filter($sort, $priority, $assign, $status)
    {
        if($assign == "not"){
        $assign = "";
        }

        if ($sort == 1) {
            $sort = 'created_at';
        } elseif ($sort == 2) {
            $sort = 'Duedate';
        }
        if ($status == 3 ) {
            $task = task::where('Priority', '=', $priority)->where('user', 'like', '%' . $assign . '%')->where('agencyId', '=', (session('agency')))->orderBy($sort, 'DESC')->get();
            return response()->json([
                'status' => 200,
                'task' => $task,
            ]);
        } elseif ($status == 1 || $status == 0 || $status == 2) {
            $task = task::where('Priority', '=', $priority)->where('user', 'like', '%' . $assign . '%')->where('status', '=', $status)->where('agencyId', '=', (session('agency')))->orderBy($sort, 'DESC')->get();
            return response()->json([
                'status' => 200,
                'task' => $task,
            ]);
        }

    }
    public function cancel($id)
    {
        $task = task::find($id);
        try {
            $task->status = '2';
            $task->update();
            return back()->with('status', 'Task Cancelled Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Thier is a problem while cancelling Task. Try again later!');
        }
    }
    public function complete($id)
    {
        $task = task::find($id);
        try {
            $task->status = '1';
            $task->update();
            return back()->with('status', 'Task Completed Successfully.');
        } catch (\Exception $e) {
            return back()->with('status', 'Thier is a problem while Completing Task. Try again later!');
        }
    }
    public function view($id)
    {
        $task = task::find($id);
        return response()->json([
            'status' => 200,
            'task' => $task,
        ]);
    }
}
