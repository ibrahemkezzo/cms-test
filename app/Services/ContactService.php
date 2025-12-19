<?php

// app/Services/ContactService.php
namespace App\Services;

use App\Models\Contact;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactService
{
    /**
     * Store a new contact message from public form
     */
    public function store(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return ['success' => false, 'errors' => $validator->errors()];
        }

        Contact::create([
            'name'    => $request->name,
            'email'   => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'is_read' => false,
        ]);

        return ['success' => true, 'message' => __('Your message has been sent successfully. We will contact you soon.')];
    }

    /**
     * Get paginated contacts for dashboard with filters
     */
    public function getPaginatedForDashboard(Request $request): LengthAwarePaginator
    {
        $query = Contact::query()->orderByDesc('created_at');

        if ($request->filled('read_status')) {
            $query->where('is_read', $request->read_status === 'read');
        }

        return $query->paginate($request->get('per_page', 25));
    }

    /**
     * Mark contact as read
     */
    public function markAsRead(Contact $contact): void
    {
        $contact->update(['is_read' => true]);
    }

    /**
     * Delete contact message
     */
    public function delete(Contact $contact): void
    {
        $contact->delete();
    }
}
