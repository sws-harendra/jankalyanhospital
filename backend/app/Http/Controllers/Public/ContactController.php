<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactEnquiryRequest;
use App\Models\ContactEnquiry;
use App\Services\HospitalCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(private readonly HospitalCacheService $cacheService) {}

    public function index(): View
    {
        return view('public.contact', [
            'seo' => $this->cacheService->seo('contact'),
        ]);
    }

    public function store(StoreContactEnquiryRequest $request): RedirectResponse
    {
        ContactEnquiry::create([
            ...$request->validated(),
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('contact')
            ->with('contact_success', 'Thank you for contacting Jan Kalyan Charitable Emergency Hospital. Our helpdesk team has received your enquiry and will respond shortly.');
    }
}
