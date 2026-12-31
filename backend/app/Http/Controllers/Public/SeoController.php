<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Speciality;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $doctors = Doctor::published()->get(['slug', 'updated_at']);
        $specialities = Speciality::published()->get(['slug', 'updated_at']);
        $services = Service::published()->get(['slug', 'updated_at']);

        $xml = view('seo.sitemap', compact('doctors', 'specialities', 'services'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $content = view('seo.robots')->render();

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
