<?php

namespace App\Notifications;

use App\Models\AssistanceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AssistanceRequestStatusUpdated extends Notification
{
    use Queueable;

    protected AssistanceRequest $assistanceRequest;

    protected string $newStatus;

    public function __construct(
        AssistanceRequest $assistanceRequest,
        string $newStatus
    ) {
        $this->assistanceRequest = $assistanceRequest;
        $this->newStatus = $newStatus;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $messages = [
            'approved' => 'Your assistance request has been approved.',
            'rejected' => 'Your assistance request has been rejected.',
            'partially_fulfilled' => 'A partial distribution has been recorded for your assistance request.',
            'fulfilled' => 'Your assistance request has been fully fulfilled.',
        ];

        return [
            'type' => 'assistance_request_status_updated',
            'assistance_request_id' => $this->assistanceRequest->id,
            'request_code' => $this->assistanceRequest->request_code,
            'status' => $this->newStatus,
            'message' => $messages[$this->newStatus]
                ?? 'Your assistance request status has been updated.',
            'url' => route(
                'farmer.assistance-requests.show',
                $this->assistanceRequest
            ),
        ];
    }
}
