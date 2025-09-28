<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
   public function index()
   {
       $noti = auth()->user()->unreadNotifications;
       $count = $noti->count();
       return view('Notification.index',[
           "noti" => $noti,
       ]);
   }

   public function update(DatabaseNotification $notification)
   {
       $notification->markAsRead();
       $noti = auth()->user()->unreadNotifications;
       return view('Notification.index',[
           "noti" => $noti
       ]);
   }

   public function destroy()
   {
       auth()->user()->unreadNotifications->markAsRead();
       $noti = auth()->user()->unreadNotifications;
       return view('Notification.index',[
           "noti" => $noti
       ]);
   }
}
