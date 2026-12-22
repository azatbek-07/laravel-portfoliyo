<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\TimelineItem;
use Barryvdh\DomPDF\Facade\Pdf;

class ResumeController extends Controller
{
    public function __invoke()
    {
        $locale = app()->getLocale();

        $pdf = Pdf::loadView('resume.pdf', [
            'timeline' => TimelineItem::visible()->get(),
            'projects' => Project::ordered()->get(),
            'stack' => config('portfolio.stack'),
        ])->setPaper('a4')->setOption(['defaultFont' => 'DejaVu Sans', 'isRemoteEnabled' => false, 'isFontSubsettingEnabled' => true]);

        return $pdf->stream("Azatbek-Ermalaev-CV-{$locale}.pdf");
    }
}
