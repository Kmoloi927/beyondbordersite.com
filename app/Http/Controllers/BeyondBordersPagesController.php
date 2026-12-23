<?php

namespace App\Http\Controllers;

use Illuminate\Support\Collection;
use Modules\TourBooking\App\Models\Destination;
use Modules\TourBooking\App\Models\Service;

class BeyondBordersPagesController extends Controller
{
    public static function destinationCatalog(): array
    {
        return [
            'dubai' => [
                'name' => 'Dubai',
                'tagline' => 'Luxury Stays, Trade Exhibitions & Global Investment',
                'accent' => 'blue',
                'icon' => 'fa-city',
                'search_term' => 'Dubai',
                'placeholder_image' => 'uploads/home/dubai.jpeg',
                'overview' => 'Experience Dubai through Beyond Borders Travel Agency — combining five-star hospitality, corporate executive stays, international trade exhibitions, and curated investment discovery tours protected by your permanent digital profile.',
                'highlights' => [
                    'Verified 4- & 5-Star Hotels, Serviced Residences & Airport Transfers',
                    'Trade Exhibitions, Retail Developments & Supplier Discovery Trips',
                    'Desert Safaris, Marina Cruises & Family Leisure Excursions',
                    'Escrow-Protected Wallet Checkout & Instant QR Check-In',
                ],
                'ideal_for' => ['Leisure Travel', 'Investment Travel', 'Corporate Travel'],
            ],
            'zanzibar' => [
                'name' => 'Zanzibar',
                'tagline' => 'Turquoise Coastlines, Beach Resorts & Island Heritage',
                'accent' => 'sky',
                'icon' => 'fa-umbrella-beach',
                'search_term' => 'Zanzibar',
                'placeholder_image' => 'uploads/custom-images/blog--2025-06-27-08-11-29-5527.webp',
                'overview' => 'Unwind across Nungwi, Kendwa, Paje, and historic Stone Town with vetted beachfront resorts, spice farm tours, dhow sunset cruises, and coordinated flights from Gaborone and Johannesburg.',
                'highlights' => [
                    'Curated Beachfront Resorts & Boutique Eco-Lodges',
                    'Stone Town Heritage Walks, Spice Tours & Ocean Excursions',
                    'Seamless Airport Transfers & Regional Flight Coordination',
                    'Earn Loyalty Rewards on Every Qualifying Island Stay',
                ],
                'ideal_for' => ['Leisure Travel', 'Group Getaways', 'Honeymoons'],
            ],
            'south-africa' => [
                'name' => 'South Africa (SA)',
                'tagline' => 'Medical Travel, Top Universities, Corporate & Leisure',
                'accent' => 'purple',
                'icon' => 'fa-earth-africa',
                'search_term' => 'South Africa',
                'placeholder_image' => 'uploads/custom-images/blog--2025-06-27-08-26-37-7830.webp',
                'overview' => 'From Johannesburg, Pretoria, and Sandton corporate & medical corridors to Cape Town and Durban leisure escapes, Beyond Borders coordinates accommodation, hospital proximity stays, university tours, and executive transfers.',
                'highlights' => [
                    'Medical Travel Stays Near Leading Specialist Hospitals',
                    'University Placement Visits, Student Accommodation & Academic Tours',
                    'Corporate Conferences, Executive Transfers & Consolidated VAT Invoices',
                    'Cape Town Winelands, Coastal Resorts & Sports Tournament Logistics',
                ],
                'ideal_for' => ['Medical Travel', 'Education Travel', 'Corporate Travel', 'Sports Travel'],
            ],
            'botswana-lodges' => [
                'name' => 'Botswana Lodges',
                'tagline' => 'Okavango Delta, Chobe, Maun & Gaborone Hospitality',
                'accent' => 'orange',
                'icon' => 'fa-binoculars',
                'search_term' => 'Botswana',
                'placeholder_image' => 'uploads/home/botswana-lodges.jpg',
                'overview' => 'Discover Botswana’s iconic wilderness and premier urban hospitality — from Okavango Delta mokoro expeditions and Chobe River lodges to Gaborone business hotels and verified local safari operators.',
                'highlights' => [
                    'Okavango Delta, Chobe National Park & Moremi Luxury Safari Lodges',
                    'Gaborone CBD Business Hotels & Executive Car Rentals',
                    'Verified Local Safari Guides, Game Drives & Boat Cruises',
                    'Transparent Partner Settlement & Digital Check-In Verification',
                ],
                'ideal_for' => ['Safari & Tours', 'Leisure Travel', 'Corporate Travel'],
            ],
        ];
    }

    public static function serviceCatalog(): array
    {
        return [
            'hotels' => [
                'name' => 'Hotels & Lodges',
                'tagline' => 'Verified Hotels, Boutique Guesthouses & Luxury Safari Lodges',
                'accent' => 'blue',
                'icon' => 'fa-hotel',
                'search_term' => 'Hotel',
                'placeholder_image' => 'uploads/home/hotels-lodge-suite.jpg',
                'overview' => 'Book vetted accommodation across Botswana, South Africa, Zanzibar, Dubai, and global corridors with auto-filled guest details from your permanent profile and transparent check-in verification.',
                'features' => [
                    'Pre-vetted hotels, executive suites, guesthouses & wilderness lodges',
                    'Auto-filled permanent profile details for faster repeat bookings',
                    'Member Check-In QR issued automatically upon payment verification',
                    'Eligible accommodation bookings earn Loyalty Rewards & Referral credits',
                ],
            ],
            'car-rentals' => [
                'name' => 'Car Rentals & Transfers',
                'tagline' => 'Airport Transfers, Executive Chauffeurs & Self-Drive Fleets',
                'accent' => 'sky',
                'icon' => 'fa-car',
                'search_term' => 'Car',
                'placeholder_image' => 'uploads/home/car-rental.jpeg',
                'overview' => 'Move smoothly from airport arrival to boardrooms, hospitals, or safari gates with verified car rental fleets, 4x4 safari vehicles, group coaches, and chauffeured executive transfers.',
                'features' => [
                    'Airport meet-and-greet transfers in Gaborone, Johannesburg, Cape Town & Dubai',
                    'Executive sedans, SUVs, 4x4 safari vehicles & team coaches',
                    'Consolidated billing directly into your Corporate or Member Wallet',
                    'Clear partner rental policies and upfront fee transparency',
                ],
            ],
            'flights' => [
                'name' => 'Flights & Air Travel',
                'tagline' => 'Regional & International Itineraries Coordinated in One Portal',
                'accent' => 'purple',
                'icon' => 'fa-plane-departure',
                'search_term' => 'Flight',
                'placeholder_image' => 'uploads/home/flights.jpg',
                'overview' => 'Coordinate regional SADC connections and international long-haul itineraries alongside your accommodation and ground transport — backed by one itinerary and one support desk.',
                'features' => [
                    'Regional & international flight coordination for individuals, families & teams',
                    'Multi-passenger (Pax) and group itinerary management',
                    'Date-change & cancellation support via Member Dashboard & support@beyondbordersite.com',
                    'Single consolidated VAT-compliant invoice for corporate finance teams',
                ],
            ],
            'medical-travel' => [
                'name' => 'Medical Travel',
                'tagline' => 'Coordinated Specialist Hospital Visits, Recovery Stays & Transfers',
                'accent' => 'orange',
                'icon' => 'fa-heart-pulse',
                'search_term' => 'Medical',
                'placeholder_image' => 'uploads/home/medical-travel.jpg',
                'overview' => 'Travel for specialist medical consultations, procedures, and post-treatment recovery with compassionate end-to-end logistics across South Africa and international medical hubs.',
                'features' => [
                    'Accommodation positioned close to accredited specialist hospitals',
                    'Dedicated airport-to-clinic and hotel-to-hospital transfers',
                    'Companion traveler booking & flexible date-change assistance',
                    'Escrow-protected payments with full receipt papertrail for medical aid claims',
                ],
            ],
            'education' => [
                'name' => 'Education Travel',
                'tagline' => 'University Visits, Student Placements & Academic Exchanges',
                'accent' => 'blue',
                'icon' => 'fa-graduation-cap',
                'search_term' => 'Education',
                'placeholder_image' => 'uploads/home/student.jpg',
                'overview' => 'Supporting students, parents, and academic institutions with structured university campus visits, orientation travel, student flights, and safe transitional accommodation.',
                'features' => [
                    'Campus tour itineraries across South Africa, UK, Dubai & regional hubs',
                    'Parent & student combined accommodation and airport transfer packages',
                    'Academic delegation, conference & institutional group travel management',
                    'Verified partner receipts and budget-controlled wallet funding',
                ],
            ],
            'investment-trips' => [
                'name' => 'Investment Trips',
                'tagline' => 'Travel to Discover. Travel to Learn. Travel to Build.',
                'accent' => 'purple',
                'icon' => 'fa-chart-line',
                'search_term' => 'Investment',
                'placeholder_image' => 'uploads/custom-images/blog--2025-06-28-04-13-25-7772.webp',
                'overview' => 'Curated international business and industry exploration packages for entrepreneurs, investors, and founders seeking direct exposure to factories, trade exhibitions, and commercial hubs.',
                'features' => [
                    'Factory, manufacturing facility & production site visits (subject to host approval)',
                    'International trade exhibitions, technology hubs & commercial developments',
                    'Structured supplier discovery, market research & business networking',
                    'Turnkey flights, executive hotels, local transport & corporate billing',
                ],
            ],
            'safari-tours' => [
                'name' => 'Safari & Tours',
                'tagline' => 'Guided Wildlife Expeditions, Cultural Tours & Sports Travel',
                'accent' => 'orange',
                'icon' => 'fa-compass',
                'search_term' => 'Safari',
                'placeholder_image' => 'uploads/home/safari-tour.jpg',
                'overview' => 'Explore Botswana’s iconic safaris, regional cultural excursions, and organized sports team tours — all managed through verified partners with transparent digital check-in.',
                'features' => [
                    'Okavango Delta, Chobe, Kasane & Maun guided wildlife expeditions',
                    'Cultural excursions, city tours & curated leisure experiences',
                    'Sports Travel coordination for clubs, academies & tournament rosters',
                    'Instant QR verification & escrow-backed booking peace of mind',
                ],
            ],
        ];
    }

    public function destinations()
    {
        $catalog = self::destinationCatalog();
        $dbDestinations = $this->safeQueryDestinations();

        // Bind any live Super Admin uploaded destination image by matching name/slug
        foreach ($catalog as $slug => &$item) {
            $match = $dbDestinations->first(function ($d) use ($slug, $item) {
                $name = strtolower((string) ($d->name ?? ''));
                return str_contains($name, strtolower($item['search_term'])) || strtolower((string) ($d->slug ?? '')) === $slug;
            });
            $item['image'] = str_starts_with($item['placeholder_image'], 'uploads/home/')
                ? $item['placeholder_image']
                : (($match && !empty($match->image)) ? $match->image : $item['placeholder_image']);
            $item['db_id'] = $match->id ?? null;
        }
        unset($item);

        return view('beyondborders.pages.destinations_index', compact('catalog', 'dbDestinations'));
    }

    public function destinationShow(string $slug)
    {
        $catalog = self::destinationCatalog();
        if (!isset($catalog[$slug])) {
            abort(404);
        }

        $destination = $catalog[$slug];
        $dbDestinations = $this->safeQueryDestinations();
        $match = $dbDestinations->first(function ($d) use ($slug, $destination) {
            $name = strtolower((string) ($d->name ?? ''));
            return str_contains($name, strtolower($destination['search_term'])) || strtolower((string) ($d->slug ?? '')) === $slug;
        });

        $destination['image'] = str_starts_with($destination['placeholder_image'], 'uploads/home/')
            ? $destination['placeholder_image']
            : (($match && !empty($match->image)) ? $match->image : $destination['placeholder_image']);
        $liveServices = $this->safeQueryServices($destination['search_term']);

        return view('beyondborders.pages.destination_show', compact('destination', 'slug', 'catalog', 'liveServices'));
    }

    public function services()
    {
        $catalog = self::serviceCatalog();
        return view('beyondborders.pages.services_index', compact('catalog'));
    }

    public function serviceShow(string $slug)
    {
        $catalog = self::serviceCatalog();
        if (!isset($catalog[$slug])) {
            abort(404);
        }

        $service = $catalog[$slug];
        $liveServices = $this->safeQueryServices($service['search_term']);

        return view('beyondborders.pages.service_show', compact('service', 'slug', 'catalog', 'liveServices'));
    }

    public function walletsGuide()
    {
        return view('beyondborders.pages.wallets_guide');
    }

    public function rewardsReferralsGuide()
    {
        return view('beyondborders.pages.rewards_referrals_guide');
    }

    private function safeQueryDestinations(): Collection
    {
        try {
            return Destination::where('status', 1)->latest()->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    private function safeQueryServices(string $keyword): Collection
    {
        try {
            $results = Service::with(['thumbnail', 'translation'])
                ->where('status', 1)
                ->where(function ($q) use ($keyword) {
                    $q->where('location', 'like', "%{$keyword}%")
                        ->orWhereHas('translation', function ($tq) use ($keyword) {
                            $tq->where('title', 'like', "%{$keyword}%")
                                ->orWhere('short_description', 'like', "%{$keyword}%");
                        });
                })
                ->latest()
                ->limit(8)
                ->get();

            if ($results->isEmpty()) {
                return Service::with(['thumbnail', 'translation'])->where('status', 1)->latest()->limit(4)->get();
            }

            return $results;
        } catch (\Throwable $e) {
            return collect();
        }
    }
}
