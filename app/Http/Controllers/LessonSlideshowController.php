<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class LessonSlideshowController extends Controller
{
    /**
     * Download the lesson's slideshow slides as a single PDF.
     */
    public function download(Lesson $lesson)
    {
        abort_if(empty($lesson->slideshow), 404);

        $pdf = Pdf::loadView('pdfs.lesson-slideshow', [
            'lesson' => $lesson,
            'slides' => $lesson->slideshow,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(Str::slug($lesson->title) . '-slideshow.pdf');
    }
}
