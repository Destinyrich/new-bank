<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\ContactMessage;
use App\Models\DpsPlan;
use App\Models\Faq;
use App\Models\FdrPlan;
use App\Models\LoanPlan;
use App\Models\Page;
use App\Models\Subscriber;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('front.home', [
            'dpsPlans' => DpsPlan::where('status', true)->orderBy('per_installment')->take(3)->get(),
            'fdrPlans' => FdrPlan::where('status', true)->orderBy('min_amount')->take(3)->get(),
            'loanPlans' => LoanPlan::where('status', true)->orderBy('min_amount')->take(3)->get(),
            'faqs' => Faq::where('status', true)->orderBy('sort')->take(6)->get(),
            'testimonials' => Testimonial::where('status', true)->take(3)->get(),
        ]);
    }

    public function about()
    {
        return view('front.about');
    }

    public function branches()
    {
        return view('front.branches', ['branches' => Branch::where('status', true)->orderBy('name')->get()]);
    }

    public function contact()
    {
        return view('front.contact');
    }

    public function contactSend(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100', 'email' => 'required|email|max:150',
            'subject' => 'required|string|max:150', 'message' => 'required|string|max:5000',
        ]);
        ContactMessage::create($data);

        return back()->with('success', __('Thanks, your message has been sent. We will reply by email.'));
    }

    public function faq()
    {
        return view('front.faq', ['faqs' => Faq::where('status', true)->orderBy('sort')->get()]);
    }

    public function page(string $slug)
    {
        return view('front.page', ['page' => Page::where('slug', $slug)->firstOrFail()]);
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:150']);
        Subscriber::firstOrCreate(['email' => strtolower($data['email'])]);

        return back()->with('success', __('You are subscribed. Thank you!'));
    }

    public function locale(Request $request, string $code)
    {
        if (array_key_exists($code, config('bank.locales'))) {
            $request->session()->put('locale', $code);
        }

        return back();
    }

    public function cookie()
    {
        return back()->withCookie(cookie('cookie_ok', '1', 60 * 24 * 365));
    }
}
