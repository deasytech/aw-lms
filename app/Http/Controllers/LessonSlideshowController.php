<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LessonSlideshowController extends Controller
{
    /**
     * Download the lesson's slideshow slides as a single PDF.
     */
    public function download(Lesson $lesson)
    {
        abort_if(empty($lesson->slideshow), 404);

        $disk = Storage::disk('public');

        $slides = collect($lesson->slideshow)->map(function (array $slide) use ($disk) {
            $path = $slide['content'] ?? null;

            if ($path && $disk->exists($path)) {
                $mimeType = $disk->mimeType($path);

                if (str_starts_with($mimeType, 'image/')) {
                    $imageData = $disk->get($path);

                    try {
                        $imagick = new \Imagick();
                        $imagick->readImageBlob($imageData);

                        if (method_exists($imagick, 'autoOrient')) {
                            $imagick->autoOrient();
                        } else {
                            $imagick->autoOrientImage();
                        }

                        $imageData = $imagick->getImageBlob();
                        $imagick->destroy();
                    } catch (\ImagickException) {
                        // Fall back to the original bytes if orientation correction fails.
                    }

                    $slide['content_image'] = 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
                }
            }

            return $slide;
        });

        $pdf = Pdf::loadView('pdfs.lesson-slideshow', [
            'lesson' => $lesson,
            'slides' => $slides,
        ])->setPaper('a4', 'landscape');

        return $pdf->download(Str::slug($lesson->title) . '-slideshow.pdf');
    }
}
