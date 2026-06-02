<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Chat;
use App\Models\Message;
use App\Models\Role;
use App\Models\Border;
use App\Models\Country;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

use Illuminate\Http\Request;

class ChatController extends Controller
{
    //chat
    public function index() {
        return view('chat');
    }
    public function getChats() {
        $user = Auth::user();
        $role = $user->roles()->first();
        $messages = [];
        if ($role->name == "hamyar_admin" || $role->name == "admin") {
            $chats = Chat::with("user")->orderBy("id", "DESC")->get();
            foreach ($chats as $chat)
                $chat->append(["last_message","count_of_new_messages"])->toArray();
            $first_chat = $chats->first();
            if ($first_chat)
                $messages = Message::where('chat_id', $first_chat->id)->orderBy('id', "ASC")->get();
        } else {
            $chats = Chat::where('user_id', $user->id)->first();
            if ($chats)
                $messages = Message::where('chat_id', $chats->id)->orderBy('id', "ASC")->get();
        }
        return redirect()->back([
            'status' => 'successful',
            'chats' => $chats,
            'messages' => $messages,
            'role' => $role,
            'me' => $user,
        ],
            200,
            array('Content-Type' => 'application/json;charset:utf-8;'),
            JSON_UNESCAPED_UNICODE
        );
    }
//    message
    public function sendMessage(Request $request) {
        $data = $request->all();
        $rule = [
            'chat_id' => 'required|exists:chats,id',
            'message' => 'required',
        ];
        $valid = Validator::make($data,$rule);
        if ($valid->fails())
            return response()->json([
                'status' => 'failed',
                'errors' => $valid->errors()->all(),
            ],
                402,
                array('Content-Type' => 'application/json;charset:utf-8;'),
                JSON_UNESCAPED_UNICODE
            );
        $user = Auth::user();
        $role = $user->roles()->first();
        $chat = Chat::find($request->chat_id);
        $message = new Message;
        $message->chat_id = $request->chat_id;
        $message->user_id = $user->id;
        $message->message = $request->message;
        $message->save();
        if ($role->name == "hamyar_admin" || $role->name == "admin"){
            $tokens = FCM::where('user_id',$chat->user_id)->pluck('token');
            $sender = User::find($chat->user_id);
            $sender_name = $sender->name . " " . $sender->family;
        }else{
            $users = User::whereRoleIs('hamyar_admin')->pluck("id");
            $admins = User::whereRoleIs('admin')->pluck("id");
            $users = array_merge($users->toArray(),$admins->toArray());
            $tokens = FCM::whereIn('user_id',$users)->pluck('token');
            $sender_name = "همیار ترخیص";
        }
        $data = [
            'message' => $message,
        ];
        foreach ($tokens as $fcm) {
            if ($fcm != null) {
                $this->push_Data($fcm,$data,$sender_name);
            }
        }
        return redirect()->back([
            'status' => 'successful',
            'message' => $message,
        ],
            200,
            array('Content-Type' => 'application/json;charset:utf-8;'),
            JSON_UNESCAPED_UNICODE
        );
    }
    public  function getMessages()
    {
        $user = Auth::user();
        $role = $user->roles()->first();
        if ($role->name == "hamyar_admin" || $role->name == "admin") {
            $chat = Chat::findOrFail($chat_id);
            $messages = Message::where('chat_id', $chat->id)->orderBy('id', "ASC")->get();
        } else {
            $chat = Chat::where('user_id', $user->id)->first();
            if ($chat)
                $messages = Message::where('chat_id', $chat->id)->orderBy('id', "ASC")->get();
        }
        Message::where('chat_id', $chat->id)->where('seen',0)->where("user_id",'<>',$user->id)->update(["seen" => 1]);
        return redirect()->back([
            'status' => 'successful',
            'messages' => $messages,
        ],
            200,
            array('Content-Type' => 'application/json;charset:utf-8;'),
            JSON_UNESCAPED_UNICODE
        );
    }
    public function getContacts() {
        $chats = Chat::all()->pluck('user_id');
        $contacts = User::whereNotIn('id',$chats)->get();
        return redirect()->back([
            'status' => 'successful',
            'contacts' => $contacts,
        ],
            200,
            array('Content-Type' => 'application/json;charset:utf-8;'),
            JSON_UNESCAPED_UNICODE
        );
    }

    public function startChat(Request $request) {
        if (Auth::user()->roles()->first()->name == "hamyar_admin" || Auth::user()->roles()->first()->name == "admin") {
            if ($request->user_id == null)
                return;
            $user = User::findOrFail($request->user_id);
            $chat = new Chat;
            $chat->user_id = $user->id;
            $chat->save();
            $chat = Chat::where("id", $chat->id)->with("user")->first();
            return redirect()->back([
                'status' => 'successful',
                'chat' => $chat,
            ],
                200,
                array('Content-Type' => 'application/json;charset:utf-8;'),
                JSON_UNESCAPED_UNICODE
            );
        }else{
            if ($request->chat_id == null){
                $data = $request->all();
                $rule = [
                    'message' => 'required',
                ];
                $valid = Validator::make($data,$rule);
                if ($valid->fails())
                    return redirect()->back([
                        'status' => 'failed',
                        'errors' => $valid->errors()->all(),
                    ],
                        402,
                        array('Content-Type' => 'application/json;charset:utf-8;'),
                        JSON_UNESCAPED_UNICODE
                    );
                $chat = new Chat;
                $chat->user_id = Auth::user()->id;
                $message = new Message;
                $message->user_id = Auth::user()->id;
                $message->message = $request->message;
                DB::beginTransaction();
                try {
                    $chat->save();
                    $message->chat_id = $chat->id;
                    $message->save();
                    DB::commit();
                    $users = User::whereRoleIs('hamyar_admin')->pluck("id");
                    $admins = User::whereRoleIs('admin')->pluck("id");
                    $users = array_merge($users->toArray(),$admins->toArray());
                    $tokens = FCM::whereIn('user_id',$users)->pluck('token');
                    $sender = Auth::user();
                    $sender_name = $sender->name . " " . $sender->family;
                    $chat = Chat::where('id',$chat->id)->with("user")->first();
                    $chat->append(["last_message","count_of_new_messages"])->toArray();
                    $data = [
                        'chat' => $chat,
                        'message' => $message,
                    ];
                    foreach ($tokens as $fcm) {
                        if ($fcm != null) {
                            $this->push_Data($fcm,$data,$sender_name);
                        }
                    }
                    return redirect()->back([
                        'status' => 'successful',
                        'chat' => $chat,
                        'message' => $message
                    ],
                        200,
                        array('Content-Type' => 'application/json;charset:utf-8;'),
                        JSON_UNESCAPED_UNICODE
                    );
                } catch (\Exception $e) {
                    DB::rollback();
                    return redirect()->back([
                        'status' => 'failed',
                        'error' => $e->getMessage()
                    ],
                        402,
                        array('Content-Type' => 'application/json;charset:utf-8;'),
                        JSON_UNESCAPED_UNICODE
                    );
                }
            }
        }
    }

    public function removeMessage(Request $request) {
        $message = Message::findOrFail($request->message_id);
        $chat = Chat::findOrFail($message->chat_id);
        if ($message->user_id != Auth::user()->id)
            return;
        $message->delete();
        $user = Auth::user();
        $role = $user->roles()->first();
        if ($role->name == "hamyar_admin" || $role->name == "admin"){
            $tokens = FCM::where('user_id',$chat->user_id)->pluck('token');
//            $sender = User::find($chat->user_id);
//            $sender_name = $sender->name . " " . $sender->family;
        }else{
            $users = User::whereRoleIs('hamyar_admin')->pluck("id");
            $admins = User::whereRoleIs('admin')->pluck("id");
            $users = array_merge($users->toArray(),$admins->toArray());
            $tokens = FCM::whereIn('user_id',$users)->pluck('token');
//            $sender_name = "همیار ترخیص";
        }
        $data = [
            'remove_message' => $message->id,
        ];
        foreach ($tokens as $fcm) {
            if ($fcm != null) {
                $this->push_Data($fcm,$data,null);
            }
        }
        return redirect()->back([
            'status' => 'successful',
            'message' => "پیام با موفقیت حذف شد",
        ],
            200,
            array('Content-Type' => 'application/json;charset:utf-8;'),
            JSON_UNESCAPED_UNICODE
        );
    }






}
