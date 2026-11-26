<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation {{ $booking->reference() }}</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .paper { box-shadow: none !important; border: none !important; margin: 0 !important; max-width: 100% !important; }
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen py-10 px-4">

    <div class="no-print max-w-3xl mx-auto mb-6 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="text-gray-400 hover:text-white text-sm font-bold">← Back to my bookings</a>
        <button onclick="window.print()" class="bg-orange-500 hover:bg-orange-400 text-black font-bold px-6 py-2.5 rounded-xl transition">Print / Save as PDF</button>
    </div>

    <div class="paper max-w-3xl mx-auto bg-white text-gray-900 rounded-2xl shadow-2xl overflow-hidden" style="background:#fff;color:#111">
        <div style="background:#111;color:#fff;padding:28px 36px;display:flex;justify-content:space-between;align-items:center">
            <div>
                <p style="font-size:24px;font-weight:900;color:#f97316;letter-spacing:-0.5px">{{ $support['name'] }}</p>
                <p style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:#9ca3af;margin-top:2px">Booking Confirmation</p>
            </div>
            <div style="text-align:right">
                <p style="font-size:11px;color:#9ca3af;text-transform:uppercase;letter-spacing:2px">Reference</p>
                <p style="font-size:22px;font-weight:900">{{ $booking->reference() }}</p>
            </div>
        </div>

        <div style="padding:32px 36px">
            <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:24px;margin-bottom:28px">
                <div>
                    <p style="font-size:11px;color:#6b7280;text-transform:uppercase;letter-spacing:2px;font-weight:700">Customer</p>
                    <p style="font-weight:800;font-size:17px;margin-top:4px">{{ $booking->user->name }}</p>
                    <p style="color:#6b7280;font-size:14px">{{ $booking->user->email }}</p>
                </div>
                <div style="text-align:right">
                    <p style="font-size:11px;color:#6b7280;text-transform:uppercase;letter-spacing:2px;font-weight:700">Confirmed on</p>
                    <p style="font-weight:800;font-size:17px;margin-top:4px">{{ ($booking->confirmed_at ?? $booking->updated_at)->format('M d, Y') }}</p>
                    <p style="color:#16a34a;font-size:14px;font-weight:700">Approved</p>
                </div>
            </div>

            <table style="width:100%;border-collapse:collapse;font-size:15px">
                <tr style="border-top:1px solid #e5e7eb"><td style="padding:12px 0;color:#6b7280">{{ $booking->isCar() ? 'Vehicle' : 'Property' }}</td><td style="padding:12px 0;text-align:right;font-weight:800">{{ $booking->itemTitle() }}</td></tr>
                @if($booking->itemSubtitle())
                    <tr style="border-top:1px solid #e5e7eb"><td style="padding:12px 0;color:#6b7280">Details</td><td style="padding:12px 0;text-align:right">{{ $booking->itemSubtitle() }}</td></tr>
                @endif
                <tr style="border-top:1px solid #e5e7eb"><td style="padding:12px 0;color:#6b7280">{{ $booking->isCar() ? 'Pick-up' : 'Move-in' }}</td><td style="padding:12px 0;text-align:right;font-weight:700">{{ $booking->start_date->format('l, M d, Y') }}</td></tr>
                <tr style="border-top:1px solid #e5e7eb"><td style="padding:12px 0;color:#6b7280">{{ $booking->isCar() ? 'Return' : 'Move-out' }}</td><td style="padding:12px 0;text-align:right;font-weight:700">{{ $booking->end_date->format('l, M d, Y') }}</td></tr>
                <tr style="border-top:1px solid #e5e7eb"><td style="padding:12px 0;color:#6b7280">Duration</td><td style="padding:12px 0;text-align:right;font-weight:700">{{ $booking->durationLabel() }}</td></tr>
                <tr style="border-top:2px solid #111"><td style="padding:16px 0;font-weight:800;font-size:17px">Total</td><td style="padding:16px 0;text-align:right;font-weight:900;font-size:26px;color:#ea580c">₱{{ number_format($booking->total_price, 2) }}</td></tr>
            </table>

            <div style="margin-top:28px;background:#f9fafb;border:1px solid #e5e7eb;border-radius:12px;padding:16px 20px;font-size:13px;color:#4b5563;line-height:1.6">
                Please bring a valid government ID when you collect your {{ $booking->isCar() ? 'vehicle' : 'keys' }}. This document confirms your booking and is not a proof of payment.
            </div>

            <div style="margin-top:28px;padding-top:20px;border-top:1px solid #e5e7eb;font-size:13px;color:#6b7280">
                <p style="font-weight:800;color:#111">Need help?</p>
                <p>{{ $support['email'] }}@if($support['phone']) · {{ $support['phone'] }}@endif</p>
                @if($support['address'])<p>{{ $support['address'] }}</p>@endif
            </div>
        </div>
    </div>
</body>
</html>
