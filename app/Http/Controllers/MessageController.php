<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request, User $user)
    {
        abort_if($request->user()->id === $user->id, 422, 'Hãy chọn người dùng khác để gửi lời nhắn.');
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        Message::create($data + ['sender_id' => $request->user()->id, 'recipient_id' => $user->id]);

        return redirect()->route('users.show', $user)->with('status', 'Đã gửi lời nhắn.');
    }

    public function update(Request $request, Message $message)
    {
        abort_unless($message->sender_id === $request->user()->id, 403);
        $message->update($request->validate(['body' => ['required', 'string', 'max:2000']]));

        return redirect()->route('users.show', $message->recipient_id)->with('status', 'Đã sửa lời nhắn.');
    }

    public function destroy(Request $request, Message $message)
    {
        abort_unless($message->sender_id === $request->user()->id, 403);
        $recipient = $message->recipient_id;
        $message->delete();

        return redirect()->route('users.show', $recipient)->with('status', 'Đã xóa lời nhắn.');
    }
}
