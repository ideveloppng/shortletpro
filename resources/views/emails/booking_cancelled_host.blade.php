<div style="font-family: sans-serif; line-height: 1.6; color: #333;">
    <h3 style="color: #E74C3C;">Booking Cancelled</h3>
    <p>The reservation for <strong>{{ $booking->apartment->name }}</strong> by <strong>{{ $booking->guest_name }}</strong> has been cancelled.</p>
    <p>The dates ({{ $booking->check_in }} to {{ $booking->check_out }}) have been released and are now available for other guests.</p>
</div>