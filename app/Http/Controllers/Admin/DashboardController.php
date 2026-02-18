<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Blog;
use App\Models\Branch;
use App\Models\Career;
use App\Models\Comment;
use App\Models\Project;
use App\Models\Review;
use App\Models\SendUsAMessage;
use App\Models\Service;
use App\Models\ServiceItem;
use App\Models\Subscriber;
use App\Models\Team;
use App\Models\User;
use App\Models\Visitor;

class DashboardController extends Controller
{
    public function adminDashboard()
    {
        return $this->dashboardView();
    }

    public function editorDashboard()
    {
        return $this->dashboardView();
    }

    public function userDashboard()
    {
        return $this->dashboardView();
    }

    public function dashboardView()
    {
        $totalBranch = Branch::where('is_active', 1)->count();
        $totalTeam = Team::count();
        $totalReviews = Review::count();
        $totalMessages = SendUsAMessage::count();
        $totalSubscribers = Subscriber::count();
        $totalServices = ServiceItem::where('is_active', 1)->count();
        $allBlogs = Blog::where('is_active', 1)->count();
        $totalComments = Comment::count();
        $totalJob = Career::where('is_active', 1)->count();

        return view('admin.dashboard', compact([
            'totalBranch',
            'totalTeam',
            'totalReviews',
            'totalMessages',
            'totalSubscribers',
            'totalServices',
            'allBlogs',
            'totalComments',
            'totalJob'
        ]));
    }
}
