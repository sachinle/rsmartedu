<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * The three R-Smart Intellect programme pages, at the same addresses as the
 * original site (/rsmart-intellect-arts-science, ...).
 */
class ProgrammeController extends Controller
{
    /**
     * Address slug => view folder under resources/views/programmes.
     *
     * @var array<string, string>
     */
    public const PROGRAMMES = [
        'rsmart-intellect-arts-science' => 'arts-science',
        'rsmart-intellect-engineering' => 'engineering',
        'rsmart-intellect-management' => 'management',
    ];

    public function __invoke(string $programme): View
    {
        return view('programmes.'.self::PROGRAMMES[$programme].'.index');
    }
}
