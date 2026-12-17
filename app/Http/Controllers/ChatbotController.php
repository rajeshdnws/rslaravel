<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Services\LeadNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChatbotController extends Controller
{
    public function __construct(private readonly LeadNotificationService $leadNotifications)
    {
    }

    public function submit(Request $request)
    {
        if ($this->leadNotifications->isSpam($request)) {
            return response()->json([
                'success' => true,
                'message' => 'Message received successfully.',
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $lead = Lead::create([
                'type' => 'chatbot',
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'subject_or_service' => $request->input('subject', 'Chatbot Inquiry'),
                'message' => $request->input('message'),
                'status' => 'new',
                'reference_page' => $request->headers->get('referer') ?? url()->previous(),
            ]);

            $this->leadNotifications->notify($lead, false);

            return response()->json([
                'success' => true,
                'message' => 'Message received successfully.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while saving your message.',
            ], 500);
        }
    }
}
