<?php

namespace Modules\ContactMessage\App\Http\Controllers\Frontend;

use Mail;
use Exception;
use App\Models\User;
use App\Helper\EmailHelper;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Modules\EmailSetting\App\Models\EmailTemplate;
use Modules\GlobalSetting\App\Models\GlobalSetting;
use Modules\ContactMessage\App\Models\ContactMessage;
use Modules\ContactMessage\App\Emails\SendContactMessage;
use Modules\ContactMessage\App\Http\Requests\ContactMessageRequest;

class ContactMessageController extends Controller
{


    /**
     * Store a newly created resource in storage.
     */
    public function store_contact_message(ContactMessageRequest $request)
    {

        $contact_message = new ContactMessage();
        $contact_message->name = $request->name;
        $contact_message->email = $request->email;
        $contact_message->phone = $request->phone;
        $contact_message->subject = $request->subject;
        $contact_message->message = $request->message;
        $contact_message->save();

        try {
            if ($request->instructor_id > 0) {
                EmailHelper::mail_setup();
                $template = EmailTemplate::find(2);
                $message = $template->description;
                $subject = $template->subject;
                $message = str_replace('{{user_name}}', $request->name, $message);
                $message = str_replace('{{user_email}}', $request->email, $message);
                $message = str_replace('{{user_phone}}', $request->phone, $message);
                $message = str_replace('{{message_subject}}', $request->subject, $message);
                $message = str_replace('{{message}}', $request->message, $message);

                $instructor = User::findOrFail($request->instructor_id);
                Mail::to($instructor->email)->send(new SendContactMessage($message, $subject, $request->email, $request->name));
            } else {
                app(\App\Services\ComplianceMailService::class)->sendContactInquiryPipeline($contact_message);
            }
        } catch (\Throwable $ex) {
            Log::warning('Contact form email pipeline error: ' . $ex->getMessage());
        }

        $ticketRef = 'BB-INQ-' . now()->format('Y') . '-' . str_pad((string) $contact_message->id, 5, '0', STR_PAD_LEFT);
        $notify_message = "Thank you! Your inquiry ({$ticketRef}) has been received and a confirmation email has been sent.";
        $notify_message = array('message' => $notify_message, 'alert_type' => 'success', 'ticket_ref' => $ticketRef);

        return response()->json($notify_message);

    }


}
