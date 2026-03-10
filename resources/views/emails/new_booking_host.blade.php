<div style="font-family: sans-serif; line-height: 1.5; color: #333;">
    <p>Hello,</p>
    <p>This is an automated update regarding your listing on ShortletPro.</p>
    <p>A guest has requested a reservation for <strong>{{ $booking->apartment->name }}</strong>.</p>
    
    <div style="margin: 20px 0; padding: 15px; background-color: #f9f9f9; border-left: 4px solid #1A2B3C;">
        <p>Guest: {{ $booking->guest_name }}</p>
        <p>Check-in: {{ $booking->check_in }}</p>
        <p>Check-out: {{ $booking->check_out }}</p>
    </div>

    <p>Please log in to your account dashboard to review the details and complete the verification process.</p>
    <p>Thank you,<br>ShortletPro Team</p>
</div>