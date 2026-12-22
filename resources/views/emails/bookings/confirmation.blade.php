
@php
    $totalAmount = $booking->total_amount_paise !== null
        ? $booking->total_amount_paise / 100
        : (float) $booking->total_amount;
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed</title>
</head>

<body style="margin:0; padding:30px 10px; background:#f1f5f9; font-family:Arial,sans-serif;">

    <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:16px; overflow:hidden;">

        <div style="background:#4f46e5; padding:30px; text-align:center; color:#ffffff;">

            <h1 style="margin:0; font-size:28px;">
                Eventify.
            </h1>

            <p style="margin-top:15px; font-size:22px;">
                Booking Confirmed!
            </p>

            <p style="margin-bottom:0;">
                Your payment was successful.
            </p>

        </div>

        <div style="padding:30px; color:#1e293b;">

            <h2>Hello {{ $booking->user->name ?? 'Customer' }},</h2>

            <p>
                Thank you for booking with Eventify.
                Your event tickets are confirmed.
            </p>

            <div style="background:#f8fafc; padding:20px; border-radius:10px; margin-top:25px;">

                <h3 style="margin-top:0;">Booking Details</h3>

                <p>
                    <strong>Event:</strong>
                    {{ $booking->event->title }}
                </p>

                <p>
                    <strong>Event Date:</strong>
                    {{ $booking->event->event_date->format('d M Y, h:i A') }}
                </p>

                <p>
                    <strong>Venue:</strong>
                    {{ $booking->event->venue }},
                    {{ $booking->event->city }}
                </p>

                <p>
                    <strong>Ticket Type:</strong>
                    {{ $booking->ticketType->name ?? 'Legacy Ticket' }}
                </p>

                <p>
                    <strong>Quantity:</strong>
                    {{ $booking->quantity }}
                </p>

                <p>
                    <strong>Booking Reference:</strong>
                    {{ $booking->booking_reference }}
                </p>

                <p style="font-size:20px; color:#4f46e5;">
                    <strong>Total Paid:</strong>
                    ₹{{ number_format($totalAmount, 2) }}
                </p>

            </div>

            <h3 style="margin-top:30px;">Your Ticket Codes</h3>

            <p>
                Please save these codes for your event entry.
            </p>

            @foreach($booking->tickets as $ticket)

                <div style="border:1px solid #c7d2fe; background:#eef2ff; padding:15px; margin-bottom:12px; border-radius:8px;">

                    <p style="margin:0; font-size:13px; color:#64748b;">
                        Ticket {{ $loop->iteration }}
                    </p>

                    <h3 style="margin:8px 0 0; color:#4338ca; letter-spacing:1px;">
                        {{ $ticket->ticket_code }}
                    </h3>

                </div>

            @endforeach

            <p style="margin-top:30px;">
                We look forward to seeing you at the event!
            </p>

            <p>
                Regards,<br>
                <strong>Eventify Team</strong>
            </p>

        </div>

        <div style="background:#f8fafc; padding:20px; text-align:center; color:#64748b; font-size:12px;">

            © {{ date('Y') }} Eventify. All rights reserved.

        </div>

    </div>

</body>
</html>
