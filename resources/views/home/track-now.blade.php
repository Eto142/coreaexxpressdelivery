@include('partials.header')

<style>
/* Tracking Page Styles */
body {
    background-color: #f9fafb;
}

.track-page-section {
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 6rem 2rem;
    font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, sans-serif;
}

.track-center-box {
    width: 100%;
    max-width: 700px;
    text-align: center;
}

.track-icon-wrap {
    width: 56px;
    height: 56px;
    background-color: #fff3e0;
    color: #ea580c;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    margin: 0 auto 1.5rem auto;
}

.track-heading {
    font-size: 2.5rem;
    font-weight: 800;
    color: #1a202c;
    margin-bottom: 0.5rem;
    letter-spacing: -0.02em;
}

.track-subtitle {
    font-size: 1.125rem;
    color: #4b5563;
    margin-bottom: 3rem;
}

.track-form-wrap {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

@media (min-width: 600px) {
    .track-form-wrap {
        flex-direction: row;
        align-items: stretch;
    }
}

.track-input {
    flex: 1;
    padding: 1.25rem 1.75rem;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    font-size: 1.125rem;
    outline: none;
    background-color: white;
    color: #1a202c;
    font-family: inherit;
    box-shadow: 0 4px 6px rgba(0,0,0,0.02);
}

.track-input:focus {
    border-color: #ea580c;
}

.track-btn {
    background-color: #ea580c;
    color: white;
    padding: 1.25rem 3rem;
    border: none;
    border-radius: 8px;
    font-size: 1.125rem;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.2s, transform 0.2s;
    font-family: inherit;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.track-btn:hover {
    background-color: #c2410c;
    transform: translateY(-2px);
}

.error-msg {
    color: #dc2626;
    background: #fef2f2;
    padding: 1rem;
    border-radius: 8px;
    margin-bottom: 2rem;
    border: 1px solid #fecaca;
    font-weight: 500;
}
</style>

<div class="track-page-section">
    <div class="track-center-box">
        <div class="track-icon-wrap">
            <i class="fas fa-cube"></i>
        </div>
        
        <h2 class="track-heading">Track Your Package</h2>
        <p class="track-subtitle">Enter your tracking code to see delivery status</p>
        
        @if($errors->any())
            <div class="error-msg">
                <i class="fas fa-exclamation-circle"></i> {{ $errors->first('tracking_number') }}
            </div>
        @endif

        <form method="POST" action="{{ route('track.submit') }}">
            @csrf
            <div class="track-form-wrap">
                <input type="text" name="tracking_number" class="track-input" placeholder="e.g. TRK-AB12CD" value="{{ old('tracking_number') ?? request('tracking_code') }}" required autocomplete="off">
                <button type="submit" class="track-btn">
                    <i class="fas fa-search"></i> Track
                </button>
            </div>
        </form>
    </div>
</div>

@include('partials.footer')
