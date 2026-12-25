<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\TourPackage;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BookingController extends Controller
{
    public function create($slug)
    {
        $package = TourPackage::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $setting = Setting::first();
        return view('booking.create', compact('package', 'setting'));
    }

    private function syncTouristProfile(Request $request): void
    {
        if (Auth::check() && Auth::user()->role !== 'admin') {
            $user = Auth::user();
            $updates = [];
            if ($request->filled('name')) $updates['name'] = $request->name;
            if ($request->filled('phone')) $updates['phone'] = $request->phone;
            if ($request->filled('country')) $updates['country'] = $request->country;
            if (!empty($updates)) {
                $user->update($updates);
            }
        }
    }

    private function sendAdminEmailNotification(?Setting $setting, string $subject, string $bodyText): void
    {
        $recipients = array_filter(array_unique([
            $setting->email ?? null,
            config('mail.username'),
            config('mail.from.address') !== 'hello@example.com' ? config('mail.from.address') : null,
        ]));

        if (empty($recipients)) {
            return;
        }

        try {
            Mail::raw($bodyText, function ($message) use ($recipients, $subject) {
                $message->to($recipients)->subject($subject);
            });
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email notifikasi booking: ' . $e->getMessage());
        }
    }

    public function store(Request $request, $slug)
    {
        $package = TourPackage::where('slug', $slug)->where('is_active', true)->firstOrFail();

        $minPax           = max(1, (int) ($package->min_pax ?? 1));
        $allowUnderMinPax = (bool) ($package->allow_under_min_pax ?? false);
        $surchargePercent = $allowUnderMinPax
            ? max(0, (int) ($package->under_min_pax_surcharge_percent ?? 50))
            : 0;

        $adultPrice = (int) $package->price;
        $childPrice = !is_null($package->child_price) ? (int) $package->child_price : $adultPrice;

        $request->validate([
            'name'            => 'required|string|max:255',
            'phone'           => 'required|string|max:25',
            'email'           => 'nullable|email',
            'country'         => 'nullable|string|max:100',
            'tour_date'       => 'required|date',
            'adults'          => 'nullable|integer|min:0',
            'children'        => 'nullable|integer|min:0',
            'participants'    => 'nullable|integer|min:1',
            'special_request' => 'nullable|string',
        ]);

        $adults   = $request->filled('adults') ? (int) $request->adults : (int) ($request->participants ?? 1);
        $children = (int) ($request->children ?? 0);
        $totalPax = $adults + $children;

        if ($totalPax < 1) {
            return back()
                ->withErrors(['adults' => 'Please select at least 1 participant.'])
                ->withInput();
        }

        if ($totalPax < $minPax && !$allowUnderMinPax) {
            return back()
                ->withErrors(['adults' => "Minimum booking for this package is {$minPax} pax (total Adult + Child)."])
                ->withInput();
        }

        $this->syncTouristProfile($request);

        $basePrice       = ($adults * $adultPrice) + ($children * $childPrice);
        $needsSurcharge  = $allowUnderMinPax && $totalPax < $minPax;
        $surchargeAmount = $needsSurcharge ? (int) round($adultPrice * ($surchargePercent / 100)) : 0;
        $totalPrice      = $basePrice + $surchargeAmount;

        $specialRequestNote = trim((string) ($request->special_request ?? ''));
        if ($needsSurcharge) {
            $surchargeNote = "[Under Min. Pax Surcharge +{$surchargePercent}%: IDR " . number_format($surchargeAmount, 0, ',', '.') . "]";
            $specialRequestNote = $specialRequestNote !== '' ? "{$specialRequestNote} | {$surchargeNote}" : $surchargeNote;
        }

        $booking = Booking::create([
            'tour_package_id' => $package->id,
            'name'            => $request->name,
            'phone'           => $request->phone,
            'email'           => $request->email,
            'country'         => $request->country,
            'tour_date'       => $request->tour_date,
            'participants'    => $totalPax,
            'adults'          => $adults,
            'children'        => $children,
            'special_request' => $specialRequestNote !== '' ? $specialRequestNote : null,
            'total_price'     => $totalPrice,
            'status'          => 'Pending',
        ]);

        $setting  = Setting::first();
        $siteName = $setting->site_name ?? 'Bali Bali Go Trip';

        $paxDetail = "{$adults} Adult(s)" . ($children > 0 ? ", {$children} Child(ren)" : "") . " (Total: {$totalPax} pax)";
        $surchargeLine = $needsSurcharge
            ? "Under Min. Pax Surcharge (+{$surchargePercent}%): IDR " . number_format($surchargeAmount, 0, ',', '.') . "\n"
            : "";

        $emailBody = "New Tour Package Booking (#{$booking->id}) on {$siteName}\n\n"
                   . "Package: {$package->title}\n"
                   . "Guest Name: {$request->name}\n"
                   . "WhatsApp: {$request->phone}\n"
                   . "Country: " . ($request->country ?? '-') . "\n"
                   . "Tour Date: {$request->tour_date}\n"
                   . "Participants: {$paxDetail}\n"
                   . $surchargeLine
                   . "Total Price: IDR " . number_format($totalPrice, 0, ',', '.') . "\n"
                   . "Special Request: " . ($specialRequestNote !== '' ? $specialRequestNote : '-');

        $this->sendAdminEmailNotification($setting, "[New Booking #{$booking->id}] {$package->title}", $emailBody);

        $waNumber = preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }

        $message = "Hello *{$siteName}*! I just booked a tour package on your website:\n\n"
                 . "• *Booking ID:* #{$booking->id}\n"
                 . "• *Package:* {$package->title}\n"
                 . "• *Name:* {$request->name}\n"
                 . "• *Tour Date:* {$request->tour_date}\n"
                 . "• *Participants:* {$paxDetail}\n"
                 . ($needsSurcharge ? "• *Under Min. Pax Surcharge (+{$surchargePercent}%):* IDR " . number_format($surchargeAmount, 0, ',', '.') . "\n" : "")
                 . "• *Total Price:* IDR " . number_format($totalPrice, 0, ',', '.') . "\n"
                 . ($specialRequestNote !== '' ? "• *Special Request:* {$specialRequestNote}\n" : "")
                 . "\nPlease confirm my reservation. Thank you!";

        return redirect()->away("https://wa.me/{$waNumber}?text=" . urlencode($message));
    }

    public function storeTransfer(Request $request, $id)
    {
        $transfer = \App\Models\AirportTransfer::findOrFail($id);

        $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:25',
            'tour_date'    => 'required|date',
            'participants' => 'required|integer|min:1|max:' . $transfer->max_passengers,
        ]);

        $this->syncTouristProfile($request);

        $booking = Booking::create([
            'airport_transfer_id' => $transfer->id,
            'name'                => $request->name,
            'phone'               => $request->phone,
            'tour_date'           => $request->tour_date,
            'participants'        => $request->participants,
            'total_price'         => $transfer->price,
            'status'              => 'Pending',
        ]);

        $setting  = Setting::first();
        $siteName = $setting->site_name ?? 'Bali Bali Go Trip';

        $emailBody = "New Airport Transfer Booking (#{$booking->id}) on {$siteName}\n\n"
                   . "Route: {$transfer->origin_area} -> {$transfer->area}\n"
                   . "Guest Name: {$request->name}\n"
                   . "WhatsApp: {$request->phone}\n"
                   . "Pickup Date: {$request->tour_date}\n"
                   . "Passengers: {$request->participants} / Max {$transfer->max_passengers} person(s)\n"
                   . "Fixed Rate (One-Way Vehicle): IDR " . number_format($transfer->price, 0, ',', '.');

        $this->sendAdminEmailNotification($setting, "[New Transfer #{$booking->id}] {$transfer->origin_area} to {$transfer->area}", $emailBody);

        $waNumber = preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }

        $message = "Hello *{$siteName}*! I just booked an Airport Transfer:\n\n"
                 . "• *Booking ID:* #{$booking->id}\n"
                 . "• *Route:* {$transfer->origin_area} → {$transfer->area}\n"
                 . "• *Name:* {$request->name}\n"
                 . "• *Pickup Date:* {$request->tour_date}\n"
                 . "• *Passengers:* {$request->participants} person(s) (Max {$transfer->max_passengers})\n"
                 . "• *Total Fixed Rate (1x Trip):* IDR " . number_format($transfer->price, 0, ',', '.') . "\n\n"
                 . "Please confirm my pickup. Thank you!";

        return redirect()->away("https://wa.me/{$waNumber}?text=" . urlencode($message));
    }

    public function storeCustomTransfer(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:25',
            'pickup_point' => 'required|string|max:255',
            'pickup_lat'   => 'nullable|string|max:50',
            'pickup_lng'   => 'nullable|string|max:50',
            'dropoff_area' => 'required|string|max:255',
            'dropoff_lat'  => 'nullable|string|max:50',
            'dropoff_lng'  => 'nullable|string|max:50',
            'tour_date'    => 'required|date',
            'participants' => 'required|integer|min:1',
            'notes'        => 'nullable|string|max:1000',
        ]);

        $this->syncTouristProfile($request);

        $pickupMapUrl  = ($request->filled('pickup_lat') && $request->filled('pickup_lng'))
            ? "https://www.google.com/maps?q={$request->pickup_lat},{$request->pickup_lng}"
            : null;
        $dropoffMapUrl = ($request->filled('dropoff_lat') && $request->filled('dropoff_lng'))
            ? "https://www.google.com/maps?q={$request->dropoff_lat},{$request->dropoff_lng}"
            : null;

        $customNote = "Custom Transfer: {$request->pickup_point}"
                    . ($pickupMapUrl ? " ({$pickupMapUrl})" : "")
                    . " -> {$request->dropoff_area}"
                    . ($dropoffMapUrl ? " ({$dropoffMapUrl})" : "")
                    . ($request->filled('notes') ? " | Notes: {$request->notes}" : "");

        $booking = Booking::create([
            'name'            => $request->name,
            'phone'           => $request->phone,
            'tour_date'       => $request->tour_date,
            'participants'    => $request->participants,
            'special_request' => $customNote,
            'total_price'     => 0,
            'status'          => 'Pending',
        ]);

        $setting  = Setting::first();
        $siteName = $setting->site_name ?? 'Bali Bali Go Trip';

        $emailBody = "New Custom Airport/Area Transfer Request (#{$booking->id}) on {$siteName}\n\n"
                   . "Pickup Point: {$request->pickup_point}\n"
                   . ($pickupMapUrl ? "Pickup Map: {$pickupMapUrl}\n" : "")
                   . "Drop-off Area: {$request->dropoff_area}\n"
                   . ($dropoffMapUrl ? "Drop-off Map: {$dropoffMapUrl}\n" : "")
                   . "Guest Name: {$request->name}\n"
                   . "WhatsApp: {$request->phone}\n"
                   . "Pickup Date: {$request->tour_date}\n"
                   . "Passengers: {$request->participants} person(s)\n"
                   . "Notes / Flight Info: " . ($request->notes ?? '-');

        $this->sendAdminEmailNotification($setting, "[Custom Transfer Request #{$booking->id}] {$request->pickup_point} to {$request->dropoff_area}", $emailBody);

        $waNumber = preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }

        $message = "Hello *{$siteName}*! I would like to request a custom Airport / Area Transfer quote:\n\n"
                 . "• *Request ID:* #{$booking->id}\n"
                 . "• *Pickup Location:* {$request->pickup_point}\n"
                 . ($pickupMapUrl ? "• *Pickup Pin:* {$pickupMapUrl}\n" : "")
                 . "• *Drop-off Destination:* {$request->dropoff_area}\n"
                 . ($dropoffMapUrl ? "• *Drop-off Pin:* {$dropoffMapUrl}\n" : "")
                 . "• *Name:* {$request->name}\n"
                 . "• *Pickup Date:* {$request->tour_date}\n"
                 . "• *Passengers:* {$request->participants} person(s)\n"
                 . ($request->filled('notes') ? "• *Notes / Flight No.:* {$request->notes}\n" : "")
                 . "\nPlease let me know the rate and vehicle availability. Thank you!";

        return redirect()->away("https://wa.me/{$waNumber}?text=" . urlencode($message));
    }

    public function storeDestination(Request $request, $id)
    {
        $destination = \App\Models\Destination::findOrFail($id);

        $request->validate([
            'name'      => 'required|string|max:255',
            'phone'     => 'required|string|max:25',
            'tour_date' => 'required|date',
        ]);

        $this->syncTouristProfile($request);

        $booking = Booking::create([
            'destination_id' => $destination->id,
            'name'           => $request->name,
            'phone'          => $request->phone,
            'tour_date'      => $request->tour_date,
            'participants'   => 1,
            'total_price'    => 0,
            'status'         => 'Pending',
        ]);

        $setting  = Setting::first();
        $siteName = $setting->site_name ?? 'Bali Bali Go Trip';

        $emailBody = "New Custom Destination Inquiry (#{$booking->id}) on {$siteName}\n\n"
                   . "Destination: {$destination->name}\n"
                   . "Guest Name: {$request->name}\n"
                   . "WhatsApp: {$request->phone}\n"
                   . "Preferred Date: {$request->tour_date}";

        $this->sendAdminEmailNotification($setting, "[New Destination Inquiry #{$booking->id}] {$destination->name}", $emailBody);

        $waNumber = preg_replace('/[^0-9]/', '', $setting->whatsapp ?? '6281234567890');
        if (str_starts_with($waNumber, '0')) {
            $waNumber = '62' . substr($waNumber, 1);
        }

        $message = "Hello *{$siteName}*! I would like to book a custom trip to a destination:\n\n"
                 . "• *Booking ID:* #{$booking->id}\n"
                 . "• *Destination:* {$destination->name}\n"
                 . "• *Name:* {$request->name}\n"
                 . "• *Preferred Date:* {$request->tour_date}\n\n"
                 . "Let's discuss the number of guests, pickup location, and price details. Thank you!";

        return redirect()->away("https://wa.me/{$waNumber}?text=" . urlencode($message));
    }
}