@extends('layouts.app')

@section('content')
<div class="card">
    <h2>Contact the CCS Department</h2>

    <p>If you have questions or need more information, feel free to reach out to us using the contact details below or by filling out the form.</p>

    <h3>Contact Information</h3>
    <ul>
        <li><strong>Email:</strong> ccs@cspc.edu.ph</li>
        <li><strong>Phone:</strong> (63) 99993467829</li>
        <li><strong>Address:</strong> CSPC, CS, CCS Building</li>
        <li><strong>Office Hours:</strong> Monday - Friday, 8:00 AM - 5:00 PM</li>
    </ul>

    <h3>Send Us a Message</h3>
    <form action="#" method="POST">
        @csrf
        <label for="name">Your Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="email">Your Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="message">Your Message:</label><br>
        <textarea id="message" name="message" rows="5" required></textarea><br><br>

        <button type="submit">Send Message</button>
    </form>
</div>
@endsection
