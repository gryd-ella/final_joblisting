<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;

class ListJobsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jobs = [
          [
                'id' => 1,
                'title' => 'Cybersecurity Specialist',
                'salary' => '$2500',
                'job_description' => 'Protects computer networks, systems and data from cyberattacks and unauthorized access.'
            ],
            [
                'id' => 2,
                'title' => 'Data Analyst',
                'salary' => '$3100',
                'job_description' => 'Collects, clean and studies raw data sets to solve business problems and identify actionable insights.'
            ],
            [
                'id' => 3,
                'title' => 'Software Developer',
                'salary' => '$3700',
                'job_description' => 'Designs, builds, and maintains applications and software systems.'
            ],
            [
                'id' => 4,
                'title' => 'Game Developer',
                'salary' => '$3800',
                'job_description' => 'Develops and builds video games and interactive experiences.'
            ],
            [
                'id' => 5,
                'title' => 'IT Support Specialist',
                'salary' => '$2000',
                'job_description' => 'Provides baseline technical assistance, troubleshooting, and network maintenance.'
            ]
        ];

        foreach ($jobs as $job) {
            Job::create($job);
        }
    }
}


