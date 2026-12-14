<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * A lead from the "Enquire Now!" pop-up (source "enquiry") or the
 * Contact Us form (source "contact").
 */
#[Fillable(['source', 'name', 'email', 'phone', 'programme', 'city', 'message', 'page_url'])]
class Enquiry extends Model
{
    public const SOURCE_ENQUIRY = 'enquiry';

    public const SOURCE_CONTACT = 'contact';
}
