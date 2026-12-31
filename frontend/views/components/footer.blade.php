<footer class="bg-brand-navy-dark text-slate-300 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Brand & About -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ $hospital->logo_url }}"
                         alt="{{ $hospital->hospital_name }}"
                         class="w-14 h-14 rounded-full object-cover bg-white p-0.5 shrink-0">
                    <div>
                        <h3 class="text-white font-bold text-base leading-snug">{{ $hospital->hospital_name }}</h3>
                        <p class="text-xs text-emerald-400 font-medium">{{ $hospital->trust_name }}</p>
                    </div>
                </div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    {{ $hospital->footer_description ?: 'Dedicated to ethical, compassionate, and affordable multi-speciality & 24x7 emergency healthcare for the community.' }}
                </p>
                <div class="flex items-center gap-2.5 pt-1">
                    @if($hospital->whatsapp_url)
                        <a href="{{ $hospital->whatsapp_url }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
                           class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-brand-green text-white inline-flex items-center justify-center transition-colors">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                        </a>
                    @endif
                    @if($hospital->facebook_url)
                        <a href="{{ $hospital->facebook_url }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                           class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-brand-navy-light text-white inline-flex items-center justify-center transition-colors">
                            <i data-lucide="facebook" class="w-4 h-4"></i>
                        </a>
                    @endif
                    @if($hospital->instagram_url)
                        <a href="{{ $hospital->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                           class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-pink-600 text-white inline-flex items-center justify-center transition-colors">
                            <i data-lucide="instagram" class="w-4 h-4"></i>
                        </a>
                    @endif
                    @if($hospital->youtube_url)
                        <a href="{{ $hospital->youtube_url }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                           class="w-9 h-9 rounded-lg bg-slate-800 hover:bg-red-600 text-white inline-flex items-center justify-center transition-colors">
                            <i data-lucide="youtube" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Quick Navigation -->
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Quick Links</h4>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">About Hospital</a></li>
                    <li><a href="{{ route('doctors.index') }}" class="hover:text-white transition-colors">Our Doctors</a></li>
                    <li><a href="{{ route('services.index') }}" class="hover:text-white transition-colors">Medical Services</a></li>
                    <li><a href="{{ route('opd-charges') }}" class="hover:text-white transition-colors">OPD Consultation Fees</a></li>
                    <li><a href="{{ route('facilities') }}" class="hover:text-white transition-colors">Hospital Facilities</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-white transition-colors">Photo Gallery</a></li>
                    <li><a href="{{ route('appointment.create') }}" class="text-emerald-400 hover:text-emerald-300 font-medium transition-colors">Appointment Enquiry</a></li>
                </ul>
            </div>

            <!-- Specialities -->
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Medical Specialities</h4>
                <ul class="space-y-2.5 text-sm">
                    @foreach($navSpecialities as $spec)
                        <li>
                            <a href="{{ route('specialities.show', $spec->slug) }}" class="hover:text-white transition-colors">
                                {{ $spec->name }}
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ route('specialities.index') }}" class="text-emerald-400 hover:text-emerald-300 font-medium inline-flex items-center gap-1">
                            <span>View All Specialities</span>
                            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="text-white font-semibold text-sm uppercase tracking-wider mb-4">Reach Us</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-2.5">
                        <i data-lucide="map-pin" class="w-4 h-4 text-emerald-400 shrink-0 mt-1"></i>
                        <span>{{ $hospital->address }}@if($hospital->city), {{ $hospital->city }}@endif @if($hospital->pincode)- {{ $hospital->pincode }}@endif</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="siren" class="w-4 h-4 text-red-400 shrink-0"></i>
                        <span>24x7 Emergency: <a href="tel:{{ preg_replace('/\s+/', '', $hospital->emergency_phone) }}" class="text-white font-semibold hover:underline">{{ $hospital->emergency_phone }}</a></span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i data-lucide="phone" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                        <span>OPD Desk: <a href="tel:{{ preg_replace('/\s+/', '', $hospital->primary_phone) }}" class="text-white hover:underline">{{ $hospital->primary_phone }}</a></span>
                    </li>
                    @if($hospital->email)
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-4 h-4 text-emerald-400 shrink-0"></i>
                            <a href="mailto:{{ $hospital->email }}" class="hover:text-white transition-colors">{{ $hospital->email }}</a>
                        </li>
                    @endif
                    @if($hospital->working_hours)
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="clock" class="w-4 h-4 text-emerald-400 shrink-0 mt-0.5"></i>
                            <span>{{ $hospital->working_hours }}</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="mt-12 pt-6 border-t border-slate-800/90 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} {{ $hospital->hospital_name }} ({{ $hospital->trust_name }}). All rights reserved.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact Helpdesk</a>
                <a href="{{ route('sitemap') }}" class="hover:text-white transition-colors">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
