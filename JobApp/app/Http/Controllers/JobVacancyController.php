<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplyJobRequest;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\Resume;
use App\Services\ResumeAnalysisService;
use Illuminate\Http\Request;

class JobVacancyController extends Controller
{
    protected $resumeAnalysisService;

    public function __construct(ResumeAnalysisService $resumeAnalysisService)
    {
        $this->resumeAnalysisService = $resumeAnalysisService;
    }


    public function show($id)
    {
        $jobVacancy = JobVacancy::findOrFail($id);
        return view('job-vacancy.show', compact('jobVacancy'));
    }

    public function apply($id)
    {
        $jobVacancy = JobVacancy::findOrFail($id);
        $resumes = auth()->user()->resumes;
        return view('job-vacancy.apply', compact('jobVacancy', 'resumes'));
    }

    public function processApply(ApplyJobRequest $request, $id)
    {
        $resumeId = null;
        $extractedData = null;

        if ($request->input('resume_option') === 'new_resume') {
            $file = $request->file('resume_file');
            $extension = $file->getClientOriginalExtension();
            $originalFileName = $file->getClientOriginalName();
            $fileName = 'resume_' . time() . '.' . $extension;

            //store in Local Storage
            $path = $file->storeAs('resumes', $fileName, 'public');

            //$fileUrl = config('filesystems.disks.public.url') . '/' . $path;
            //TODO: Integrate with Resume Parsing Service here to extract data from resume
            $extractedData = $this->resumeAnalysisService->extractResumeData($path);

            $resume = Resume::create([
                'filename' => $originalFileName,
                'fileUri' => $path,
                'userId' => auth()->id(),
                'contactDetails' => json_encode([
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email
                ]),

                'summary' => $extractedData['summary'],
                'skills' => $extractedData['skills'],
                'experience' => $extractedData['experience'],
                'education' => $extractedData['education']
            ]);

            $resumeId = $resume->id;
        } else {
            $resumeId = $request->input('resume_option');
            $resume = Resume::findOrFail($resumeId);

            $extractedData = [
                'summary' => $resume->summary,
                'skills' => $resume->skills,
                'experience' => $resume->experience,
                'education' => $resume->education
            ];
        }

        //TODO: Evaluate JobApplication
        JobApplication::create([
            'status' => 'pending',
            'jobVacancyId' => $id,
            'resumeId' => $resumeId,
            'userId' => auth()->id(),
            'aiGeneratedScore' => 0,
            'aiGeneratedFeedback' => ''
        ]);

        return redirect()->route('jobApplications.index', ['id' => $id])
            ->with('success', 'Your application has been submitted successfully.');
    }
}
