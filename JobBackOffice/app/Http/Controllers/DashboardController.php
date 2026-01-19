<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\User;
use Illuminate\Http\Request;
use PHPUnit\Util\PHP\Job;

class DashboardController extends Controller
{
    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $analytics = $this->adminDashboard();
        } else {
            $analytics = $this->companyOwnerDashboard();
        }
        return view('dashboard.index', compact('analytics'));
    }

    private function adminDashboard()
    {
        //active users
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))
            ->where('role', 'jobSeeker')->count();

        //total Jobs (not deleted)
        $totalJobs = JobVacancy::whereNull('deleted_at')->count();

        //total job Applications(not deleted)
        $totalApplications = JobApplication::whereNull('deleted_at')->count();


        //Most Applied Jobs
        $mostAppliedJobs = JobVacancy::withCount('jobApplications as TotalCount')
            ->whereNull('deleted_at')
            ->orderBy('TotalCount', 'desc')
            ->limit(5)
            ->get();

        //Conversion Rate
        $conversionRates = JobVacancy::withCount('jobApplications as TotalCount')
            ->having('TotalCount', '>', 0)
            ->orderBy('TotalCount', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($job) {
                if ($job->viewCount > 0) {
                    $job->conversionRate = round($job->TotalCount / $job->viewCount * 100, 2);
                } else {
                    $job->conversionRate = 0;
                }

                return $job;
            });

        $analytics = [
            'activeUsers' => $activeUsers,
            'totalJobs' => $totalJobs,
            'totalApplications' => $totalApplications,
            'mostAppliedJobs' => $mostAppliedJobs,
            'conversionRates' => $conversionRates,
        ];
        return $analytics;
    }

    private function companyOwnerDashboard()
    {
        $company = auth()->user()->company;

        $activeUsers = User::where('last_login_at', '>=', now()->subDays(30))
            ->where('role', 'jobSeeker')
            ->whereHas('jobApplications', function ($query) use ($company) {
                $query->whereIn('jobVacancyId', $company->jobVacancies->pluck('id'));
            })
            ->count();

        //total Jobs of the company
        $totalJobs = $company->jobVacancies->count();

        //total job Applications of the company
        $totalApplications = JobApplication::whereIn('jobVacancyId', $company->jobVacancies->pluck('id'))->count();

        //most applied Jobs
        $mostAppliedJobs = JobVacancy::withCount('jobApplications as TotalCount')
            ->whereIn('id', $company->jobVacancies->pluck('id'))
            ->orderBy('TotalCount', 'desc')
            ->limit(5)
            ->get();


        //Conversion Rate - Leaving empty for company owners for now
        $conversionRates = JobVacancy::withCount('jobApplications as TotalCount')
            ->whereIn('id', $company->jobVacancies->pluck('id'))
            ->having('TotalCount', '>', 0)
            ->orderBy('TotalCount', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($job) {
                if ($job->viewCount > 0) {
                    $job->conversionRate = round($job->TotalCount / $job->viewCount * 100, 2);
                } else {
                    $job->conversionRate = 0;
                }

                return $job;
            });


        $analytics = [
            'activeUsers' => $activeUsers,
            'totalJobs' => $totalJobs,
            'totalApplications' => $totalApplications,
            'mostAppliedJobs' => $mostAppliedJobs,
            'conversionRates' => $conversionRates,
        ];
        return $analytics;
    }
}
