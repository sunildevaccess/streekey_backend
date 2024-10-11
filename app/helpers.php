<?php

use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;

function sendPushNotification($deviceToken, $type, $data = array())
{
    try {
        // dd($deviceToken);

        if ($deviceToken instanceof Illuminate\Support\Collection) {
            $deviceToken = $deviceToken->toArray(); // Convert Collection to array
        }

        if (is_array($deviceToken)) {
            // echo 1; die;

            // $deviceToken = "cF-7KL2fSq2z0e4_vKkkJa:APA91bHLBfOwT5bmVHhqy_u6JNg63oO0Uk80FlKG5IV0U1nrpP9nm-I7IQCWV-htq0DcUyiyZ1B_0ea9jIYPazqFX7R2SgMSVSrhmmI1JwKpuyCIfgGQUmubnrVbqFDscIECdkIZLeyT";
            $firebase = (new Factory)
                ->withServiceAccount(config('services.firebase_new.credentials.file'));

            $messaging = $firebase->createMessaging();

            $message = CloudMessage::new()
            ->withNotification([
                'title' => $data['title'],  // Notification title
                'body' => $data['body'],    // Notification body
            ]);
            // dd($message);
            // Send the notification
            // Send a multicast notification to all device tokens
            $response = $messaging->sendMulticast($message, $deviceToken);
            // dd($response);
            return [
                'status' => 1,
                'message' => 'Push notification sent successfully',
                'response' => $response,
            ];
        }
    } catch (MessagingException $e) {
        return [
            'status' => 0,
            'error' => 'Failed to send push notification: ' . $e->getMessage(),
        ];
    } catch (\Throwable $e) {
        // \Log::error('')
        return [
            'status' => 0,
            'error' => 'Something went wrong: ' . $e->getMessage(),
        ];
    }
}
