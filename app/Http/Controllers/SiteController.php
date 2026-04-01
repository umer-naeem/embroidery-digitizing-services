<?php

namespace App\Http\Controllers;

use App\Models\PortfolioItem;
use Illuminate\Contracts\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $services = collect(config('embroidery.services'));
        $featuredPortfolio = PortfolioItem::query()
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->take(4)
            ->get();

        return view('site.home', [
            'services' => $services,
            'testimonials' => config('embroidery.testimonials'),
            'featuredPortfolio' => $featuredPortfolio,
        ]);
    }

    public function services(): View
    {
        return view('site.services', [
            'services' => config('embroidery.services'),
        ]);
    }

    public function service(string $service): View
    {
        $serviceData = config("embroidery.services.{$service}");

        abort_unless($serviceData, 404);

        return view('site.service', [
            'service' => $serviceData,
            'serviceSlug' => $service,
        ]);
    }

    public function portfolio(): View
    {
        return view('site.portfolio', [
            'portfolioItems' => PortfolioItem::query()->orderBy('sort_order')->get(),
            'categories' => ['All', 'Logos', 'Caps', 'Patches', '3D Puff'],
        ]);
    }

    public function contact(): View
    {
        return view('site.contact');
    }

    public function about(): View
    {
        return view('site.page', [
            'title' => 'About Us',
            'lead' => 'We help embroidery shops, apparel brands, and promotional product businesses get production-ready digitizing with reliable support and fast turnaround.',
            'sections' => [
                [
                    'title' => 'What We Do',
                    'content' => 'We provide embroidery digitizing and vector conversion services built around machine-friendly files, clean sew-outs, and responsive communication.',
                ],
                [
                    'title' => 'Who We Serve',
                    'content' => 'Our services are designed for embroidery shops, contractors, garment decorators, uniform suppliers, and apparel businesses that need consistent quality.',
                ],
                [
                    'title' => 'How We Work',
                    'content' => 'Every job is reviewed, manually digitized, and refined for the intended garment type so your production process stays efficient and predictable.',
                ],
            ],
        ]);
    }

    public function faq(): View
    {
        return view('site.faq', [
            'faqs' => config('embroidery.faqs'),
        ]);
    }

    public function privacy(): View
    {
        return view('site.page', [
            'title' => 'Privacy Policy',
            'lead' => 'We respect the privacy of our clients and only collect the information necessary to deliver embroidery digitizing services and support.',
            'sections' => [
                [
                    'title' => 'Information We Collect',
                    'content' => 'We may collect your name, email address, uploaded artwork, and project details when you contact us or place an order.',
                ],
                [
                    'title' => 'How We Use Information',
                    'content' => 'We use your information to process requests, communicate project updates, send order confirmations, and improve service quality.',
                ],
                [
                    'title' => 'Data Handling',
                    'content' => 'Uploaded files and order details are handled for business purposes only and are not sold to third parties.',
                ],
            ],
        ]);
    }

    public function terms(): View
    {
        return view('site.page', [
            'title' => 'Terms & Conditions',
            'lead' => 'By using our website and services, you agree to the service, revision, and delivery terms outlined below.',
            'sections' => [
                [
                    'title' => 'Service Scope',
                    'content' => 'We provide digital embroidery files and related artwork services based on the design information submitted by the client.',
                ],
                [
                    'title' => 'Revisions',
                    'content' => 'Unlimited workable revisions apply to issues reasonably connected to the submitted design or production adjustments.',
                ],
                [
                    'title' => 'Delivery',
                    'content' => 'Turnaround times are estimates and may vary depending on design complexity, artwork quality, and revision requirements.',
                ],
            ],
        ]);
    }
}
