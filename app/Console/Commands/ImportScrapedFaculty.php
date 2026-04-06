<?php

namespace App\Console\Commands;

use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Console\Command;

class ImportScrapedFaculty extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:import-scraped-faculty';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import detailed scraped faculty json into DB';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = database_path('seeders/scraped_full_faculty.json');
        if (! file_exists($path)) {
            $this->error("No JSON found at $path");

            return;
        }

        $raw = file_get_contents($path);
        $data = json_decode($raw, true);
        $count = 0;

        $map = [
            'Computer Engineering' => 'Computer Engineering',
            'Computer Science and Engineering (Data Science)' => 'Computer Science & Data Science',
            'Information Technology' => 'Information Technology',
            'Artificial Intelligence and Data Science' => 'Artificial Intelligence & Data Science',
            'Mechanical Engineering' => 'Mechanical Engineering',
            'Electronics and Telecommunication Engineering' => 'Electronics & Telecommunication Engineering',
            'Civil Engineering' => 'Civil Engineering',
            'First Year Engineering' => 'First Year Engineering',
        ];

        foreach ($data as $item) {
            if (! isset($item['basicInfo'])) {
                continue;
            }

            $dname = $item['basicInfo']['department'] ?? 'General';
            $normDept = $map[$dname] ?? $dname;
            $item['basicInfo']['department'] = $normDept;
            $item['profile_image'] = $item['profileImage'] ?? null;
            unset($item['profileImage']);

            $faculty = null;
            if (! empty($item['basicInfo']['email'])) {
                $faculty = Faculty::where('basicInfo->email', $item['basicInfo']['email'])->first();
            }
            if (! $faculty && ! empty($item['basicInfo']['fullName'])) {
                $faculty = Faculty::where('basicInfo->fullName', $item['basicInfo']['fullName'])->first();
            }

            if ($faculty) {
                $faculty->update($item);
            } else {
                $faculty = Faculty::create($item);
            }
            $count++;

            $deptRow = Department::where('name', $normDept)->first();
            if ($deptRow) {
                $content = is_array($deptRow->content) ? $deptRow->content : [];
                if (! isset($content['faculty']) || ! is_array($content['faculty'])) {
                    $content['faculty'] = [];
                }

                $facultyArr = $content['faculty'];
                $exists = false;
                foreach ($facultyArr as &$existing) {
                    if ($existing['id'] == $faculty->id) {
                        $existing['name'] = $item['basicInfo']['fullName'];
                        $existing['designation'] = $item['basicInfo']['designation'];
                        $existing['email'] = $item['basicInfo']['email'];
                        $existing['profile_image'] = $item['profile_image'];
                        $exists = true;
                        break;
                    }
                }
                if (! $exists) {
                    $facultyArr[] = [
                        'id' => $faculty->id,
                        'name' => $item['basicInfo']['fullName'],
                        'designation' => $item['basicInfo']['designation'],
                        'email' => $item['basicInfo']['email'],
                        'profile_image' => $item['profile_image'],
                        'is_active' => true,
                    ];
                }
                $content['faculty'] = $facultyArr;
                $deptRow->update(['content' => $content]);
            }
        }

        $this->info("Imported $count faculty members successfully with completely detailed data!");
    }
}
