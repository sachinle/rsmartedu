<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Contact Us page and its form.
 */
class ContactController extends Controller
{
    public function show(): View
    {
        return view('contact.index');
    }

    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        $fields = $request->validated('wpforms.fields');

        Enquiry::create([
            'source' => Enquiry::SOURCE_CONTACT,
            'name' => trim($fields[1]['first'].' '.$fields[1]['last']),
            'email' => $fields[2],
            'phone' => $fields[5],
            'message' => $fields[3] ?? null,
            'page_url' => route('contact'),
        ]);

        return redirect()->to(route('contact').'#wpforms-4178')
            ->with('contact.status', 'Thanks for contacting us! We will be in touch with you shortly.');
    }
}
