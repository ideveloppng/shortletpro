<div style="font-family: sans-serif; max-width: 600px; margin: auto; padding: 20px; border: 1px solid #eee; border-radius: 20px;">
    <div style="background: #1A2B3C; padding: 20px; border-radius: 15px; text-align: center;">
        <h2 style="color: #fff; margin: 0;">StaySync</h2>
    </div>
    
    <h3 style="color: #1A2B3C; margin-top: 30px;">New Host Registration</h3>
    <p>A new user has requested a Host account and is waiting for your approval.</p>
    
    <div style="background: #f8f9fb; padding: 15px; border-radius: 10px; margin: 20px 0;">
        <p style="margin: 5px 0;"><strong>Name:</strong> {{ $user->name }}</p>
        <p style="margin: 5px 0;"><strong>Email:</strong> {{ $user->email }}</p>
    </div>

    <p>Please log in to the Admin Panel to verify this account.</p>
</div>