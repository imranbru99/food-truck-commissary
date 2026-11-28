@extends('layouts.app')
@section('title', 'Contact Bayprep')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (510) 555-0216, WhatsApp, or send a note — Oakland, CA crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (510) 555-0216</p>
                <p><strong>Email:</strong> hello@bayprep.example</p>
                <p><strong>Address:</strong> 980 Mandela Parkway, Suite 100, Oakland, CA 94607</p>
                <p><strong>Hours:</strong> Kitchen access 5am–11pm · truck bays 24/7 with badge</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
