<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnquiryRequest;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;

/**
 * Stores a lead from the "Enquire Now!" pop-up shown on every page.
 */
class EnquiryController extends Controller
{
    public function store(StoreEnquiryRequest $request): RedirectResponse
    {
        Enquiry::create([
            ...$request->safe()->only(['name', 'email', 'phone', 'programme', 'city', 'page_url']),
            'source' => Enquiry::SOURCE_ENQUIRY,
        ]);

        return back()->with('enquiry.status', 'Thank you! Our admissions team will contact you shortly.');
    }
}
