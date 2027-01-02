<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Support\JobExpiryNotifications;
use Illuminate\Http\Request;

class EmployerNotificationController extends Controller
{
    public function open(Request $request, string $id)
    {
        $user = $request->user();
        $notification = $user->notifications()->where('type', JobExpiryNotifications::TYPE)->findOrFail($id);
        $job = ServiceRequest::where('user_id', $user->id)->findOrFail($notification->data['service_request_id']);
        $notification->markAsRead();

        return redirect()->route('employers.jobs.show', [$user->id, $job]);
    }
}
