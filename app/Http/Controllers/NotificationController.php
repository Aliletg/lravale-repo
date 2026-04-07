<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class NotificationController extends Controller
{
    public function __construct(protected Messaging $messaging) {}

    // Vue llama esto después del login para guardar su token
    public function saveToken(Request $request)
    {
        $request->validate(['fcm_token' => 'required|string']);

        $request->user()->update(['fcm_token' => $request->fcm_token]);

        return response()->json(['success' => true]);
    }

    // Panel admin llama esto para enviar notificación push
    public function sendNotification(Request $request)
    {
        $request->validate([
            'fcm_token' => 'required|string',
            'title'     => 'required|string',
            'body'      => 'required|string',
        ]);

        $message = CloudMessage::withTarget('token', $request->fcm_token)
            ->withNotification(
                Notification::create($request->title, $request->body)
            );

        $this->messaging->send($message);

        return response()->json(['sent' => true]);
    }

    // Para listar usuarios con su fcm_token desde el panel admin
    public function getUsers()
    {
        $users = \App\Models\User::select('id', 'name', 'email', 'fcm_token')
            ->whereNotNull('fcm_token')
            ->get();

        return response()->json($users);
    }
}

