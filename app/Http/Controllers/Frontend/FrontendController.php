<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Blog;
use App\Models\Branch;
use App\Models\Brand;
use App\Models\Career;
use App\Models\ChairMessage;
use App\Models\Comment;
use App\Models\Feature;
use App\Models\ImageGallery;
use App\Models\IndustryProduction;
use App\Models\Location;
use App\Models\MdMessage;
use App\Models\PaymentMethod;
use App\Models\PricePlan;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Review;
use App\Models\Service;
use App\Models\ServiceItem;
use App\Models\Slider;
use App\Models\Team;
use App\Models\TopDestination;
use App\Models\VideoGallery;
use App\Models\WebsiteSetting;
use App\Models\WebsiteSocialIcon;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        $sliders = Slider::where('is_active', 1)
            ->orderBy('id', 'desc')
            ->get(['id', 'slider_title', 'slider_sub_title', 'slider_description', 'contact_us_btn', 'image']);


        $about    = About::first();
        $features = Feature::where('is_active', 1)->latest()->limit(5)->get();
        $websiteIcons = WebsiteSocialIcon::first();
        $websiteSettings = WebsiteSetting::first();
        $reviews  = Review::latest()->get();
        $chunks   = $reviews->chunk(3);
        //        $faqs = Faq::latest()->get(['id', 'question', 'answer']);
        $mdMessage           = MdMessage::where('is_active', 1)->get();
        $chairMessage           = ChairMessage::where('is_active', 1)->get();
        $teams               = Team::latest()->take(3)->get();
        $imageGalleries      = ImageGallery::latest()->take(6)->get();
        $videoGallery        = VideoGallery::first();
        $projects            = Project::latest()->get();
        $projectCategory     = ProjectCategory::find($request->id);
        $projectCategories   = ProjectCategory::latest()->limit(5);
        $brands              = Brand::latest()->get();
        $industryProductions = IndustryProduction::all();
        $blogs               = Blog::with(['category', 'author'])->latest()->take(3)->get();
        $serviceItems        = ServiceItem::where('is_active', 1)->get();
        $pricePlans          = PricePlan::where('is_active', 1)->get();
        $serviceCategoryies = Service::where('is_active', 1)->latest()->limit(5)->get();
        $top_destination      = TopDestination::latest()->take(6)->get();
        $location = Location::where('is_active', 1)->first();


        return view('frontend.home-body', compact([
            'sliders',
            'about',
            'features',
            'reviews',
            //            'faqs',
            'mdMessage',
            'teams',
            'chunks',
            'imageGalleries',
            'projects',
            'projectCategory',
            'videoGallery',
            'projectCategories',
            'brands',
            'industryProductions',
            'blogs',
            'serviceItems',
            'pricePlans',
            'chairMessage',
            'websiteSettings',
            'websiteIcons',
            'serviceCategoryies',
            'top_destination',
            'location'
        ]));
    }

    public function about()
    {
        $about        = About::first();
        $mdMessage    = MdMessage::first();
        $reviews      = Review::latest()->get();
        $features     = Feature::where('is_active', 1)->get();
        $brands       = Brand::latest()->get();
        $teams        = Team::latest()->limit(3)->get();
        $videoGallery = VideoGallery::first();
        $pricePlans   = PricePlan::where('is_active', 1)->get();
        $websiteSettings = WebsiteSetting::first();
        $websiteIcons = WebsiteSocialIcon::first();
        $services = Service::all();

        return view('frontend.layouts.pages.about.index', compact([
            'about',
            'mdMessage',
            'reviews',
            'features',
            'brands',
            'teams',
            'videoGallery',
            'pricePlans',
            'websiteSettings',
            'websiteIcons',
            'services',
        ]));
    }

    public function team()
    {
        $teams = Team::all();
        return view('frontend.layouts.pages.team.full-team', compact([
            'teams',
        ]));
    }

    public function project()
    {
        $projects = Project::latest()->get();

        return view('frontend.project', compact([
            'projects',
        ]));
    }

    public function projectDetail($id)
    {
        $project = Project::findOrFail($id);

        $relatedProjects = Project::where('category_id', $project->category_id)
            ->where('id', '!=', $project->id)
            ->latest()
            ->take(3)
            ->get();

        return view('frontend.project-detail', compact('project', 'relatedProjects'));
    }

    public function review()
    {
        $reviews = Review::latest()->get();

        return view('frontend.review', compact([
            'reviews',
        ]));
    }

    public function blog()
    {
        $blogs = Blog::latest()->get();
        return view('frontend.layouts.pages.blog.index', compact('blogs'));
    }

    public function blogDetail($id)
    {
        $blog         = Blog::with(['category', 'author', 'comments'])->findOrFail($id);
        $categories   = ProjectCategory::withCount('blogs')->get();
        $blogs        = Blog::where('id', '!=', $id)->get();
        $comments     = Comment::where('blog_id', $id)->latest()->get();
        $commentCount = $comments->count();

        return view('frontend.layouts.pages.blog.detail', compact([
            'blog',
            'blogs',
            'categories',
            'comments',
            'commentCount',
        ]));
    }

    public function contact()
    {
        $brands   = Brand::latest()->get();
        $teams = Team::all();
        $location = Location::where('is_active', 1)->first();
        $branches = Branch::where('is_active', 1)->latest()->get();
        $websiteSettings = WebsiteSetting::first();
        $locations = Location::first();


        return view('frontend.layouts.pages.contact.index', compact([
            'location',
            'brands',
            'branches',
            'teams',
            'websiteSettings',
            'locations',
        ]));
    }

    public function service()
    {
        $services = Service::all();
        $service  = $services->first();

        return view('frontend.layouts.pages.service.index', compact('services', 'service'));
    }

    public function message()
    {
        $md_messages = MdMessage::all();
        $md_messages  = $md_messages->first();

        $chair_messages = ChairMessage::all();
        $chair_messages = $chair_messages->first();

        return view('frontend.messages', compact('md_messages', 'chair_messages'));
    }

    public function serviceDetail($id)
    {
        $service  = Service::findOrFail($id);
        $services = Service::where('id', '!=', $id)->get();

        return view('frontend.layouts.pages.service.detail', compact('services', 'service'));
    }
    public function serviceItemDetail($id)
    {
        $service  = ServiceItem::findOrFail($id);
        $services = ServiceItem::where('id', '!=', $id)->get();

        return view('frontend.layouts.pages.service.itemDetail', compact('services', 'service'));
    }

    public function imageGallery()
    {
        $imageGalleries = ImageGallery::latest()->get();
        return view('frontend.layouts.pages.image-gallery.index', compact('imageGalleries'));
    }



    public function videoGallery()
    {
        $videoGalleries = VideoGallery::latest()->get();
        return view('frontend.layouts.pages.video-gallery.video', compact('videoGalleries'));
    }

    public function shop()
    {
        $serviceItems = ServiceItem::all();
        return view('frontend.shop', compact('serviceItems'));
    }

    public function shopDetail($id)
    {
        $shop = ServiceItem::findOrFail($id);
        return view('frontend.shop-details', compact('shop'));
    }

    public function career(Career $career)
    {
        $careers = Career::where('is_active', 1)->latest()->get();
        return view('frontend.career', compact('careers', 'career'));
    }

    public function careerDetail(Career $career)
    {
        $services = Service::latest()->get();
        return view('frontend.career-detail', compact('career', 'services'));
    }

    public function paymentMethod(){
        $methods = PaymentMethod::all();
        return view('frontend.layouts.pages.payment.index', compact('methods'));
    }


}
