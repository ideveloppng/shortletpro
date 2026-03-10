<div style="font-family: sans-serif; line-height: 1.5; color: #333;">
    <p>Hello {{ $booking->guest_name }},</p>
    <p>Your reservation for <strong>{{ $booking->apartment->name }}</strong> has been verified.</p>
    
    <div style="margin: 20px 0; padding: 15px; background-color: #f9f9f9; border-left: 4px solid #2ECC71;">
        <p>Arrival: {{ $booking->check_in }} (12:00 PM)</p>
        <p>Departure: {{ $booking->check_out }} (12:00 PM)</p>
        <p>Address: {{ $booking->apartment->address }}</p>
    </div>

    <p>You can find your full check-in instructions and receipt inside your user dashboard.</p>
    <p>We wish you a pleasant stay!</p>
</div>