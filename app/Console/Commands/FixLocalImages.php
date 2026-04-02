<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Faculty;
use App\Models\Department;
use Illuminate\Support\Facades\File;

class FixLocalImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-local-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Re-link scraped profiles to the local backend images extracted from the old seeder mapping.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = database_path('seeders/extracted_faculty.json');
        if (!file_exists($path)) {
            $this->error('extracted_faculty.json not found!');
            return;
        }
        
        $data = json_decode(file_get_contents($path), true);
        $count = 0;
        
        foreach ($data as $row) {
            if (empty($row['fullName'])) continue;
            
            $photo = trim((string)($row['photo'] ?? ''));
            if ($photo === '') continue;
            
            $normalized = ltrim(str_replace('\\', '/', $photo), '/');

            // Find the faculty by email or full name inside JSON
            $faculty = null;
            if (!empty($row['email'])) {
                $email = strtolower(trim($row['email']));
                $faculty = Faculty::where('basicInfo->email', $email)->first();
            }
            if (!$faculty && !empty($row['fullName'])) {
                $faculty = Faculty::where('basicInfo->fullName', trim($row['fullName']))->first();
            }

            if ($faculty) {
                // Attempt to preserve the exact file path pattern the seeder expected
                $finalPhoto = $normalized;

                if (!str_starts_with($finalPhoto, 'images/')) {
                    $finalPhoto = 'images/' . $finalPhoto;
                }

                $faculty->update(['profile_image' => $finalPhoto]);
                
                // Update Department JSON to keep Admin Panel in sync
                $dname = $faculty->basicInfo['department'] ?? null;
                if ($dname) {
                    $deptRow = Department::where('name', $dname)->first();
                    if ($deptRow) {
                        $content = is_array($deptRow->content) ? $deptRow->content : [];
                        if (isset($content['faculty']) && is_array($content['faculty'])) {
                            $facultyArr = $content['faculty'];
                            foreach($facultyArr as &$existing) {
                                if ($existing['id'] == $faculty->id) {
                                    $existing['profile_image'] = $finalPhoto;
                                    break;
                                }
                            }
                            $content['faculty'] = $facultyArr;
                            $deptRow->update(['content' => $content]);
                        }
                    }
                }
                $count++;
            }
        }
        
        // Final fallback for anyone that extracted_faculty.json didn't handle, revert to "images/default-avatar" if scraping URL leftover.
        $leftovers = Faculty::where('profile_image', 'LIKE', 'http%')->get();
        foreach ($leftovers as $l) {
            $l->update(['profile_image' => null]);
             // Update Department JSON as well
             $dname = $l->basicInfo['department'] ?? null;
             if ($dname) {
                 $deptRow = Department::where('name', $dname)->first();
                 if ($deptRow) {
                     $content = is_array($deptRow->content) ? $deptRow->content : [];
                     if (isset($content['faculty']) && is_array($content['faculty'])) {
                         $facultyArr = $content['faculty'];
                         foreach($facultyArr as &$existing) {
                             if ($existing['id'] == $l->id) {
                                 $existing['profile_image'] = null;
                                 break;
                             }
                         }
                         $content['faculty'] = $facultyArr;
                         $deptRow->update(['content' => $content]);
                     }
                 }
             }
        }

        $this->info("Successfully linked $count local images from the backend storage!");
    }
}

