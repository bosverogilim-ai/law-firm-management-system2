<?php

namespace App\Http\Controllers;

use App\Models\Attorney;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Career;
use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\OfficeLocation;
use App\Models\PracticeArea;
use App\Models\Resource;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'home'          => \App\Models\PageSection::forPage('home'),
            // Driven by the "Featured on homepage" toggle rather than a hard take(6),
            // which silently evicted an existing area whenever a new one was added.
            'practiceAreas' => PracticeArea::forHomepage()->get(),
            'attorneys'     => Attorney::where('is_active', true)->orderBy('sort_order')->take(4)->get(),
            'testimonials'  => Testimonial::where('is_active', true)->orderBy('sort_order')->get(),
            'posts'         => BlogPost::published()->latest('published_at')->take(4)->get(),
            'caseStudies'   => CaseStudy::where('is_active', true)->orderBy('sort_order')->take(6)->get(),
        ]);
    }

    public function about()
    {
        return view('pages.about', [
            'about'        => \App\Models\PageSection::forPage('about'),
            // Mirror the editable homepage sections so headings/copy edited in
            // Customization → Homepage stay in sync with the About page.
            'home'         => \App\Models\PageSection::forPage('home'),
            'attorneys'    => Attorney::where('is_active', true)->orderBy('sort_order')->take(4)->get(),
            'testimonials' => Testimonial::where('is_active', true)->get(),
            'posts'        => BlogPost::published()->latest('published_at')->take(4)->get(),
        ]);
    }

    public function practiceAreas()
    {
        return view('pages.practice-areas', [
            'sections'      => \App\Models\PageSection::forPage('practice-areas'),
            // No cap: this is the canonical listing, so every active area must appear.
            'practiceAreas' => PracticeArea::active()->get(),
        ]);
    }

    public function practiceAreaShow(PracticeArea $practiceArea)
    {
        abort_unless($practiceArea->is_active, 404);
        return view('pages.practice-area-show', [
            'area'      => $practiceArea,
            'attorneys' => $practiceArea->attorneys()->where('is_active', true)->get(),
            'others'    => PracticeArea::where('is_active', true)->where('id', '!=', $practiceArea->id)->orderBy('sort_order')->get(),
        ]);
    }

    public function attorneys()
    {
        return view('pages.attorneys', [
            'sections'  => \App\Models\PageSection::forPage('attorneys'),
            'attorneys' => Attorney::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function attorneyShow(Attorney $attorney)
    {
        abort_unless($attorney->is_active, 404);
        return view('pages.attorney-show', [
            'attorney' => $attorney->load('practiceAreas'),
        ]);
    }

    public function caseStudies()
    {
        return view('pages.case-studies', [
            'sections'    => \App\Models\PageSection::forPage('case-studies'),
            'caseStudies' => CaseStudy::where('is_active', true)->orderBy('sort_order')->paginate(9),
        ]);
    }

    public function caseStudyShow(CaseStudy $caseStudy)
    {
        abort_unless($caseStudy->is_active, 404);
        return view('pages.case-study-show', [
            'caseStudy' => $caseStudy->load('practiceArea'),
            'related'   => CaseStudy::where('is_active', true)->where('id', '!=', $caseStudy->id)->take(3)->get(),
        ]);
    }

    public function testimonials()
    {
        return view('pages.testimonials', [
            'sections'     => \App\Models\PageSection::forPage('testimonials'),
            'testimonials' => Testimonial::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function blog(Request $request)
    {
        $query = BlogPost::published()->latest('published_at');
        if ($q = $request->get('q')) {
            $query->where('title', 'like', "%{$q}%");
        }
        if ($cat = $request->get('category')) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $cat));
        }
        return view('pages.blog', [
            'sections'   => \App\Models\PageSection::forPage('blog'),
            'posts'      => $query->paginate(6)->withQueryString(),
            'categories' => BlogCategory::withCount('posts')->get(),
            'recent'     => BlogPost::published()->latest('published_at')->take(3)->get(),
        ]);
    }

    public function blogShow(BlogPost $post)
    {
        abort_unless($post->is_published, 404);
        $post->increment('views');
        return view('pages.blog-show', [
            'post'       => $post->load('category', 'author'),
            'categories' => BlogCategory::withCount('posts')->get(),
            'recent'     => BlogPost::published()->where('id', '!=', $post->id)->latest('published_at')->take(3)->get(),
        ]);
    }

    public function faqs()
    {
        return view('pages.faqs', [
            'sections' => \App\Models\PageSection::forPage('faqs'),
            'faqs'     => Faq::where('is_active', true)->orderBy('sort_order')->get()->groupBy('category'),
        ]);
    }

    public function contact()
    {
        return view('pages.contact', [
            'sections'  => \App\Models\PageSection::forPage('contact'),
            'locations' => OfficeLocation::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function consultation()
    {
        return view('pages.consultation', [
            'sections'      => \App\Models\PageSection::forPage('consultation'),
            'practiceAreas' => PracticeArea::where('is_active', true)->orderBy('sort_order')->get(),
            'attorneys'     => Attorney::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function careers()
    {
        return view('pages.careers', [
            'sections' => \App\Models\PageSection::forPage('careers'),
            'careers'  => Career::where('is_open', true)->latest()->get(),
        ]);
    }

    public function careerShow(Career $career)
    {
        return view('pages.career-show', ['career' => $career]);
    }

    public function resources()
    {
        return view('pages.resources', [
            'sections'  => \App\Models\PageSection::forPage('resources'),
            'resources' => Resource::where('is_active', true)->where('is_public', true)->latest()->get()->groupBy('category'),
        ]);
    }

    public function locations()
    {
        return view('pages.locations', [
            'sections'  => \App\Models\PageSection::forPage('locations'),
            'locations' => OfficeLocation::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }
}
