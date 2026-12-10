<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\HomeSettingController;
use App\Models\Faq;
use App\Models\HealthPlan;
use App\Models\Leader;
use App\Models\NewsArticle;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\SuccessStory;
use App\Support\DigitalServices;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'hero' => SiteSetting::get('home', 'hero', HomeSettingController::defaultHero()),
            'stats' => SiteSetting::get('home', 'stats', []),
            'chartData' => SiteSetting::get('home', 'enrollment_chart', []),
            'whyPlaschema' => SiteSetting::get('home', 'why_plaschema', []),
            'services' => DigitalServices::all(),
            'plans' => HealthPlan::query()->orderBy('sort_order')->take(3)->get(),
            'stories' => SuccessStory::published()->take(3)->get(),
            'latestNews' => NewsArticle::published()->latest('published_at')->take(3)->get(),
            'faqs' => Faq::query()
                ->where('is_published', true)
                ->with('category')
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
        ]);
    }

    public function services(): View
    {
        return view('pages.services', ['services' => DigitalServices::all()]);
    }

    public function about(): View
    {
        $page = Page::query()->where('slug', 'about')->with('sections')->first();

        if (! $page) {
            $page = new Page([
                'slug' => 'about',
                'title' => 'About PLASCHEMA',
                'meta_description' => 'Learn about the Plateau State Contributory Healthcare Management Agency — our mission, vision, leadership, and history.',
            ]);
            $page->setRelation('sections', collect());
        }

        $leaders = Leader::query()->active()->ordered()->get();

        return view('pages.about', compact('page', 'leaders'));
    }

    public function healthPlans(): View
    {
        $plans = HealthPlan::query()->with('benefits')->orderBy('sort_order')->get();
        $benefitRows = $plans->first()?->benefits ?? collect();

        $faqs = Faq::query()
            ->whereHas('category', fn ($q) => $q->where('name', 'Health Plans'))
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('pages.health-plans', compact('plans', 'benefitRows', 'faqs'));
    }
}
