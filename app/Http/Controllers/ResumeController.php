<?php

namespace App\Http\Controllers;

use App\DataObjects\Resume;
use App\Services\ResumeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;


class ResumeController extends Controller
{
    public  function __construct(private readonly ResumeService $resumeService)
    {

    }
    public function index(Factory $view) : View
    {

//            $resume = Cache::remember('resume_data', now()->addDay(), function () {
//
//                $resume = Storage::disk('resumes')->get('resume.json');
//
//                $resumeData = json_decode($resume, true);
//
//                return Resume::fromArray($resumeData);
//            });

        return $view->make('resume', ['resume' => $this->resumeService->getResume()]);
        //return $view->make('resume', ['resume' => $resumeData]);
    }

    public function download() : Response
    {
        $resume = Cache::remember('resume_data', now()->addDay(), function () {

            $resume = Storage::disk('resumes')->get('resume.json');

            $resumeData = json_decode($resume, true);

            return Resume::fromArray($resumeData);
        });

        $pdf = Pdf::loadView('resume', ['resume' =>$this->resumeService->getResume()]);

        return $pdf->download($resume->basics->name . ' Resume.pdf');
    }
}
