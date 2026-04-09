<?php

namespace App\Http\Controllers;

use App\Http\Traits\InteractsWithPublicApiCache;
use App\Models\Academic;
use App\Models\Event;
use App\Models\ExploreUsItem;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\HomepageBanner;
use App\Models\NaacScoreUpload;
use App\Models\NewsTicker;
use App\Models\Notice;
use App\Models\PageData;
use App\Models\Placement;
use App\Models\PlacementYearStat;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    use InteractsWithPublicApiCache;

    public function index(Request $request): JsonResponse
    {
        return $this->publicCachedJson('homepage.index', function (): array {
            $heroSlides = HeroSlide::query()
                ->where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('created_at', 'desc')
                ->get();

            $homepageBanners = HomepageBanner::query()
                ->where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('created_at', 'desc')
                ->get();

            $today = now()->toDateString();
            $currentTime = now()->format('H:i');
            $academic = Academic::singleton();

            return [
                'success' => true,
                'data' => [
                    'newsTicker' => NewsTicker::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order', 'asc')
                        ->orderBy('created_at', 'desc')
                        ->get(),
                    'heroSlides' => $heroSlides,
                    'homepageBanners' => $homepageBanners,
                    'notices' => Notice::query()
                        ->where('is_active', true)
                        ->where(function ($query): void {
                            $query->whereNull('deactivates_at')
                                ->orWhere('deactivates_at', '>', now());
                        })
                        ->latest()
                        ->get(),
                    'events' => Event::query()
                        ->where('is_active', true)
                        ->where(function ($query): void {
                            $query->where('status', '!=', 'Cancelled')
                                ->orWhereNull('status');
                        })
                        ->where(function ($query) use ($today, $currentTime): void {
                            // Either the explicit expiry has not passed
                            $query->where('expiry_date', '>', $today)
                                ->orWhere(function ($nested) use ($today, $currentTime): void {
                                    $nested->where('expiry_date', $today)
                                        ->where(function ($timeQuery) use ($currentTime): void {
                                            $timeQuery->whereNull('expiry_time')
                                                ->orWhere('expiry_time', '>=', $currentTime);
                                        });
                                })
                                // OR there is no expiry date, so we only show it if the event date is today or future
                                ->orWhere(function ($nested) use ($today): void {
                                    $nested->whereNull('expiry_date')
                                        ->where('date', '>=', $today);
                                });
                        })
                        ->orderByDesc('is_featured')
                        ->orderBy('date', 'asc')
                        ->orderBy('id')
                        ->get(),
                    'placements' => Placement::query()
                        ->where('is_active', true)
                        ->orderBy('year', 'desc')
                        ->orderBy('package_lpa', 'desc')
                        ->get(),
                    'placementYearStats' => PlacementYearStat::query()
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get(),
                    'exploreUs' => ExploreUsItem::query()
                        ->orderBy('id')
                        ->get(),
                    'galleries' => Gallery::query()
                        ->where('is_active', true)
                        ->orderBy('sort_order', 'asc')
                        ->orderBy('created_at', 'desc')
                        ->get(),
                    'testimonials' => Testimonial::query()
                        ->where('is_active', true)
                        ->orderBy('created_at', 'desc')
                        ->get(),
                    'academics' => [
                        'programBooklets' => $academic->program_booklets,
                        'academicCalendars' => $academic->academic_calendars,
                        'dean' => $academic->dean,
                        'obe' => $academic->obe,
                        'updatedAt' => $academic->updated_at?->toIso8601String(),
                    ],
                    'naacScoreUploads' => NaacScoreUpload::query()
                        ->latest()
                        ->get(),
                    'research' => [
                        'conventions' => PageData::query()
                            ->where('slug', 'research/research-conventions')
                            ->value('data') ?? [],
                        'policy' => PageData::query()
                            ->where('slug', 'research/research-policy')
                            ->value('data') ?? [],
                    ],
                ],
            ];
        }, $request);
    }
}
