<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Store a new comment for a ticket.
     */
    public function store(Request $request, $ticketId)
    {
        // placeholder implementation; adjust as needed in the lab
        // In the original project this controller may have handled
        // validation and creation of comment records.
        return redirect()->back()->with('info', 'Comment logic not implemented.');
    }

    /**
     * Update an existing comment.
     */
    public function update(Request $request, $commentId)
    {
        return redirect()->back()->with('info', 'Update comment not implemented.');
    }

    /**
     * Delete a comment.
     */
    public function destroy($commentId)
    {
        return redirect()->back()->with('info', 'Delete comment not implemented.');
    }
}
