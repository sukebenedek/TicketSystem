<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;

class TicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        if ($user->role === "Customer") {
            $t = Ticket::where('user_id', $user->id)->get();
        } else {
            $t = Ticket::all();
        }
        return response()->json($t);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'description' => 'required',
            'status' => 'required|in:open,in_progress,closed',
        ]);
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $user = Auth::user(); // bejelentkezett user

        $t = Ticket::create([
            'title' => $request->title,
            'description' => $request->description,
            "status" => $request->status,
            'user_id' => $user->id
        ]);

        return response()->json([
            'ticket' => $t
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $ticket = Ticket::findOrFail($id);
        // $user = $request->user();
        Gate::authorize("view", $ticket);
        return response()->json($ticket);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $ticket = Ticket::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:open,in_progress,closed'
        ]);
        if ($validator->fails()) {
            dd($request->all());
            return response()->json($validator->errors(), 422);
        }

        Gate::authorize("update", [$ticket ,$request->status]);

        $ticket->update([
            'status' => $request->status
        ]);

        return response()->json([$ticket], 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Ticket::destroy($id);
        return response()->json("sikeres törlés", 204);
    }
}
