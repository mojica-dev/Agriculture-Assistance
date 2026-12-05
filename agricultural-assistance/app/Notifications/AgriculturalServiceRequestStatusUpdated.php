<?php

namespace App\Notifications;

use App\Models\AgriculturalServiceRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AgriculturalServiceRequestStatusUpdated extends Notification
{
    use Queueable;

    protected AgriculturalServiceRequest $serviceRequest;

    protected string $newStatus;

    public function __construct(
        AgriculturalServiceRequest $serviceRequest,
        string $newStatus
    ) {
        $this->serviceRequest = $serviceRequest;
        $this->newStatus = $newStatus;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $messages = [
            'approved' => 'Your agricultural service request has been approved.',
            'rejected' => 'Your agricultural service request has been rejected.',
        ];

        return [
            'type' => 'agricultural_service_request_status_updated',
            'agricultural_service_request_id' => $this->serviceRequest->id,
            'request_code' => $this->serviceRequest->request_code,
            'status' => $this->newStatus,
            'message' => $messages[$this->newStatus]
                ?? 'Your agricultural service request status has been updated.',
            'url' => route(
                'farmer.service-requests.show',
                $this->serviceRequest
            ),
        ];
    }
}
