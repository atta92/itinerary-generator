<!DOCTYPE html>
<html>
<head>
    <title>Travel Itinerary - {{ $itinerary->client_name }}</title>
    <style>
        /* PDF General Settings */
        @page { margin: 100px 0px 80px 0px; }
        @page :first { margin: 0px; }

        body { font-family: sans-serif; color: #333; line-height: 1.4; margin: 0; padding: 0; }

        /* FIXED HEADER LOGO - Adjusted to prevent overflow */
      .fixed-header { 
    position: fixed; 
    top: -80px; 
    right: 40px; /* Increased margin from the edge */
    height: 60px; 
    z-index: 100; 
}

.fixed-top-branding { 
    position: fixed; 
    top: -100px; 
    left: 0; 
    width: 50%; /* Reduced width to give the logo more room on the right */
    background: #FFB300; 
    color: white; 
    padding: 10px 40px; 
    font-size: 11px; 
    font-weight: bold; 
}
        /* Cover Page Branding */
        .orange-bar { background-color: #FFB300; color: white; padding: 12px 40px; font-weight: bold; font-size: 14px; text-transform: uppercase; }
        .hero-logo { padding: 40px; height: 80px; }

        /* Components */
        .content { padding: 0 40px; }
        .section-title { background: #333; color: white; padding: 10px 20px; text-transform: uppercase; font-size: 16px; margin: 20px 0; }
        
        /* Tables */
        .transport-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .transport-table th { background: #f2f2f2; border-bottom: 2px solid #FFB300; padding: 12px; text-align: left; font-size: 13px; }
        .transport-table td { border-bottom: 1px solid #eee; padding: 12px; font-size: 12px; }

        .hotel-card { background: #FFF8F0; border-radius: 10px; margin-bottom: 20px; width: 100%; border-collapse: collapse; }
        .night-badge { background: #B71C1C; color: white; padding: 4px 10px; border-radius: 5px; font-size: 12px; }

        .footer { position: fixed; bottom: 0; width: 100%; background: white; border-top: 1px solid #FFB300; padding: 10px 40px; font-size: 10px; }
        
        .page-break { page-break-after: always; }
    </style>
</head>
<body>

    <div class="page-break">
        <div class="orange-bar">
            {{ $duration_nights }} NIGHTS & {{ $duration_days }} DAYS TRAVEL ITINERARY BY {{ $itinerary->brand_name }}
        </div>
        <div class="hero-logo">
            <div style="width: 120px; height: 80px; border: 2px dashed #FFB300; display: table; text-align: center; background: #fff;">
                <span style="display: table-cell; vertical-align: middle; font-weight: bold; color: #FFB300; font-size: 14px;">LOGO</span>
            </div>
        </div>
        <div class="details" style="text-align: center; margin-top: 100px;">
            <h1>{{ $duration_nights }} NIGHTS & {{ $duration_days }} DAYS</h1> 
            <p>TRAVEL ITINERARY BY {{ $itinerary->brand_name }}</p>
        </div>
        <div class="content">
            <h1 style="font-size: 28px;">Dear {{ $itinerary->client_name }},</h1>
            <p>Greetings from {{ $itinerary->brand_name }}. Our team has put up this Quote regarding your upcoming trip.</p>
            <table style="width: 100%; margin-top: 30px; border-collapse: collapse;">
                <tr>
                    <td style="width:33%; border: 1px solid #eee; padding: 15px;">
                        <small style="color: #777;">DESTINATION</small><br><strong>{{ $itinerary->days->first()->destination_title ?? 'N/A' }}</strong>
                    </td>
                    <td style="width:33%; border: 1px solid #eee; padding: 15px;">
                        <small style="color: #777;">START DATE</small><br><strong>{{ $itinerary->start_date }}</strong>
                    </td>
                    <td style="width:33%; border: 1px solid #eee; padding: 15px;">
                        <small style="color: #777;">PAX</small><br><strong>{{ $itinerary->pax }}</strong>
                    </td>
                </tr>
                <tr>
                    <td style="border: 1px solid #eee; padding: 15px;">
                        <small style="color: #777;">DURATION</small><br><strong>{{ $duration_nights }}N/{{ $duration_days }}D</strong>
                    </td>
                    <td style="border: 1px solid #eee; padding: 15px;">
                        <small style="color: #777;">TRIP ID</small><br><strong>{{ $itinerary->itinerary_number }}</strong>
                    </td>
                    <td style="background: #FFF8F0; padding: 15px;">
                        <small style="color: #777;">QUOTE PRICE ({{ $itinerary->currency }})</small><br>
                        <strong style="font-size: 18px;">{{ number_format($itinerary->pricing, 2) }}</strong>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="fixed-top-branding">
        {{ $duration_nights }} NIGHTS & {{ $duration_days }} DAYS TRAVEL ITINERARY BY {{ $itinerary->brand_name }}
    </div>
    <div class="fixed-header">
        <div style="width: 80px; height: 50px; border: 1px dashed #FFB300; display: table; text-align: center; background: #fff;">
            <span style="display: table-cell; vertical-align: middle; font-weight: bold; color: #FFB300; font-size: 10px;">LOGO</span>
        </div>
    </div>

    <div class="page-break">
        <div class="content">
            <div class="section-title">Accommodations</div>
            @foreach($itinerary->hotels as $hotel)
            <table class="hotel-card">
                <tr>
                    <td style="padding: 20px; vertical-align: top;">
                        <span class="night-badge">{{ $hotel->night_order }}</span>
                        <small>NIGHTS AT {{ $hotel->destination_name }}</small>
                        <h2 style="color: #B71C1C; margin: 10px 0;">{{ $hotel->hotel_name }}</h2>
                        <p style="font-size: 12px;">
                            <strong>ROOMS:</strong> {{ $hotel->rooms_count }}<br>
                            <strong>MEAL PLAN:</strong> {{ $hotel->meal_plan }}
                        </p>
                    </td>
                    <td style="width: 200px; padding: 10px; vertical-align: middle;">
                        @php
                            $hotelImgPath = public_path('storage/' . $hotel->image);
                            $hotelBase64 = '';
                            if ($hotel->image && file_exists($hotelImgPath)) {
                                $hotelData = base64_encode(file_get_contents($hotelImgPath));
                                $hotelBase64 = 'data:image/' . pathinfo($hotelImgPath, PATHINFO_EXTENSION) . ';base64,' . $hotelData;
                            }
                        @endphp
                        @if($hotelBase64)
                            <img src="{{ $hotelBase64 }}" style="width: 100%; height: 120px; border-radius: 5px; object-fit: cover;">
                        @else
                            <div style="width: 100%; height: 120px; background: #eee; border-radius: 5px; text-align: center; line-height: 120px; color: #999; font-size: 10px;">PHOTO NOT AVAILABLE</div>
                        @endif
                    </td>
                </tr>
            </table>
            @endforeach
        </div>
    </div>

    <div class="page-break">
        <div class="content">
            <div class="section-title">Transportations</div>
            <table class="transport-table">
                <thead>
                    <tr><th>Day</th><th>Service</th><th>Vehicle / Activity</th></tr>
                </thead>
                <tbody>
                    @foreach($itinerary->days as $day)
                    <tr>
                        <td>{{ $day->day_number }} Day</td>
                        <td>{{ $day->service_description }}</td>
                        <td>{{ $day->vehicle_type }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @foreach($itinerary->days as $day)
    <div class="page-break">
        <div class="content">
            <div class="section-title">Day Wise Itinerary</div>
            <table style="width: 100%;">
                <tr>
                    <td style="width: 70px; background: #FFB300; color: white; text-align: center; vertical-align: top; padding: 20px 0;">
                        <span style="font-size: 24px; font-weight: bold;">{{ $day->day_number }}</span><br>DAY
                    </td>
                    <td style="padding-left: 20px; vertical-align: top;">
                        <h3 style="margin: 0; color: #FFB300;">{{ strtoupper($day->date) }}</h3>
                        <p><strong>{{ $day->destination_title }}</strong></p>
                        <div style="font-size: 13px;">
                            <strong>ACTIVITIES:</strong><br>
                            {!! nl2br(e($day->description)) !!}
                        </div>
                    </td>
                </tr>
            </table>
            <div style="margin-top: 20px; text-align: center;">
                @foreach($day->photos as $photo)
                    @php
                        $img_path = public_path('storage/' . str_replace('public/', '', $photo->photo_path));
                        if(file_exists($img_path)) {
                            $img_data = base64_encode(file_get_contents($img_path));
                            $img_base64 = 'data:image/' . pathinfo($img_path, PATHINFO_EXTENSION) . ';base64,' . $img_data;
                        }
                    @endphp
                    @if(isset($img_base64))
                        <img src="{{ $img_base64 }}" style="width: 48%; margin: 1%; border-radius: 5px;">
                    @endif
                @endforeach
            </div>
        </div>
    </div>
    @endforeach

    <div class="page-break">
        <div class="content">
            <div class="section-title">Inclusions / Exclusions</div>
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="width: 50%; vertical-align: top; padding-right: 20px;">
                        <h3 style="color: #2E7D32; border-bottom: 2px solid #2E7D32; padding-bottom: 5px;">INCLUSIONS</h3>
                        <div style="font-size: 12px; line-height: 1.6;">
                            {!! nl2br(e($itinerary->inclusions)) !!}
                        </div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding-left: 20px; border-left: 1px solid #eee;">
                        <h3 style="color: #B71C1C; border-bottom: 2px solid #B71C1C; padding-bottom: 5px;">EXCLUSIONS</h3>
                        <div style="font-size: 12px; line-height: 1.6;">
                            {!! nl2br(e($itinerary->exclusions)) !!}
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="page-break">
        <div class="content">
            <div class="section-title">Terms and Conditions</div>
            <div style="font-size: 12px;">
                <h4 style="color: #B71C1C;">Cancellation Policy</h4>
                <p>{!! nl2br(e($itinerary->cancellation_policy)) !!}</p>
                <h4 style="margin-top: 20px;">Additional Expenses (Indicative)</h4>
                <p>{!! nl2br(e($itinerary->additional_expenses)) !!}</p>
            </div>
        </div>
    </div>

    <div style="background-color: #B71C1C; color: white; height: 100%; text-align: center; padding-top: 150px; page-break-before: always;">
        <h1 style="font-size: 60px; margin-bottom: 10px;">THANK YOU!</h1>
        <div style="margin: 40px auto; width: 150px; height: 150px; background: white; border-radius: 50%; display: table;">
            <div style="display: table-cell; vertical-align: middle; text-align: center;">
                <div style="width: 80px; height: 50px; border: 1px dashed #FFB300; display: inline-block; background: #fff; line-height: 50px;">
                    <span style="font-weight: bold; color: #FFB300; font-size: 10px; vertical-align: middle;">LOGO</span>
                </div>
            </div>
        </div>
        <p style="font-size: 18px;">Your Travel Partner: {{ $itinerary->brand_name }}</p>
    </div>

    <div class="footer">
        <table style="width: 100%;">
            <tr>
                <td>WhatsApp: {{ $itinerary->phone }}</td>
                <td style="text-align: center;">Email: {{ $itinerary->email }}</td>
                <td style="text-align: right;">{{ $itinerary->website }}</td>
            </tr>
        </table>
    </div>
</body>
</html>