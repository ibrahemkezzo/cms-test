<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function __construct(protected ContactService $contactService)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Contact::class);

        $contacts = $this->contactService->getPaginatedForDashboard($request);

        return view('admin.contacts.index', compact('contacts'));
    }

    public function markAsRead(Contact $contact)
    {
        $this->authorize('markAsRead', $contact);

        $this->contactService->markAsRead($contact);

        return back()->with('message', [
            'type'    => 'success',
            'content' => __('Message marked as read.'),
        ]);
    }

    public function show(Contact $contact)
    {
        $this->authorize('view', $contact);

        // Mark as read if not already (best practice: auto-mark on view)
        if (!$contact->is_read) {
            $this->contactService->markAsRead($contact);
        }

        return view('admin.contacts.show', compact('contact'));
    }

    public function destroy(Contact $contact)
    {
        $this->authorize('delete', $contact);

        $this->contactService->delete($contact);

        return back()->with('message', [
            'type'    => 'success',
            'content' => __('Message deleted successfully.'),
        ]);
    }
}
