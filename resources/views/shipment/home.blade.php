@include('partials.header')

<style>
    body {
        /* Standard body is inherited from header.blade.php / global styles */
        background-color: #f4f4f5; 
    }

    .tracking-page-wrapper {
        padding: 60px 15px;
        min-height: calc(100vh - 400px); /* Fill space between header and footer */
        display: flex;
        justify-content: center;
    }

    .tracking-app-container {
        width: 100%;
        max-width: 1000px;
        margin: 0 auto;
    }

    .app-content {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }

    /* Desktop Grid System */
    @media (min-width: 800px) {
        .app-content {
            grid-template-columns: 1.2fr 1fr;
        }
    }

    .grid-col {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    /* Card 1: Package Details */
    .card {
        background: #ffffff;
        border: 1px solid #e4e4e7;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        position: relative;
        overflow: hidden;
    }
    
    .card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 3.5px;
        background-color: #ea580c; /* Orange tint border on the left matching brand */
    }

    .card-header {
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .card-title-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-title-group i {
        font-size: 1.3rem;
        color: #4b5563;
    }
    
    .card-title-text {
        font-size: 1.15rem;
        font-weight: 700;
        color: #111827;
        font-family: 'Inter', sans-serif;
    }

    .status-badge {
        background-color: #facc15; 
        color: #ffffff;
        padding: 6px 14px;
        border-radius: 6px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .tracking-code-text {
        padding: 0 20px 20px;
        font-size: 0.95rem;
        color: #6b7280;
    }

    .tracking-code-text strong {
        color: #111827;
        font-weight: 700;
    }

    .divider {
        height: 1px;
        background-color: #e5e7eb;
        margin: 0;
    }

    .details-list {
        padding: 24px 20px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .detail-label {
        font-size: 0.85rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-label i {
        color: #ea580c; /* Brand orange */
        font-size: 0.95rem;
        width: 14px;
        text-align: center;
    }

    .detail-value {
        font-size: 1.05rem;
        color: #111827;
        font-weight: 600;
        padding-left: 22px; /* Align text exactly under label text past the icon */
    }

    /* Card 2: Tracking History */
    .history-card::before {
        display: none; 
    }
    
    .history-header {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.15rem;
        font-weight: 700;
        color: #111827;
        border-bottom: 1px solid #e5e7eb;
    }

    .history-list {
        padding: 24px 20px;
    }

    .history-item {
        display: flex;
        gap: 16px;
        position: relative;
        padding-bottom: 30px;
    }
    
    .history-item:last-child {
        padding-bottom: 0;
    }

    .history-item:not(:last-child)::before {
        content: '';
        position: absolute;
        left: 7.5px;
        top: 20px;
        bottom: 0;
        width: 2px;
        background-color: #cbd5e1;
    }

    .history-dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background-color: #fff;
        border: 3px solid #ea580c;
        flex-shrink: 0;
        margin-top: 4px;
        position: relative;
        z-index: 2;
    }

    .history-content {
        margin-top: -2px;
    }

    .history-status {
        font-size: 1.05rem;
        font-weight: 600;
        color: #111827;
    }

    .history-date {
        font-size: 0.85rem;
        color: #6b7280;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Card 3: Support */
    .support-card::before { display: none; }
    .support-card {
        padding: 30px 20px;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .support-card h3 {
        font-size: 1.25rem;
        margin: 0 0 10px 0;
        color: #111827;
        font-weight: 700;
    }

    .support-card p {
        font-size: 0.95rem;
        color: #6b7280;
        margin: 0;
        line-height: 1.6;
        max-width: 250px;
    }
</style>

<div class="tracking-page-wrapper">
    <div class="tracking-app-container">
        
        <div class="app-content">
            <div class="grid-col">
                <!-- Card 1: Package Details -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title-group">
                            <i class="fas fa-box-open"></i>
                            <div class="card-title-text">Package Summary</div>
                        </div>
                        <div class="status-badge">{{ $shipment->status }}</div>
                    </div>
                    
                    <div class="tracking-code-text">
                        Tracking Code: <strong style="font-family: monospace; font-size: 1.1em; color: #ea580c;">{{ $shipment->tracking_number }}</strong>
                    </div>

                    <div class="divider"></div>

                    <div class="details-list">
                        <div class="detail-item">
                            <div class="detail-label"><i class="far fa-user"></i> Sender</div>
                            <div class="detail-value">{{ $shipment->shipper_name }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label"><i class="far fa-user"></i> Receiver</div>
                            <div class="detail-value">{{ $shipment->receiver_name }}</div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label"><i class="fas fa-map-marker-alt"></i> Destination Address</div>
                            <div class="detail-value">
                                {{ trim($shipment->receiver_address . ($shipment->receiver_city ? ', ' . $shipment->receiver_city : '') . ($shipment->receiver_country ? ', ' . $shipment->receiver_country : ''), ', ') }}
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label"><i class="fas fa-box"></i> Package Description</div>
                            <div class="detail-value">
                                {{ $shipment->product ?: 'Standard Package' }}
                                {{ $shipment->weight ? ' | ' . $shipment->weight : '' }}
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label"><i class="far fa-compass"></i> Current Location</div>
                            <div class="detail-value">
                                @if(isset($history) && $history->count() > 0)
                                    {{ $history->first()->location }}
                                @else
                                    {{ $shipment->origin }}
                                @endif
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label"><i class="far fa-calendar-alt"></i> Estimated Delivery</div>
                            <div class="detail-value">{{ $shipment->expected_delivery_date }}</div>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Support / QR Code -->
                <div class="card support-card">
                    <div style="margin-bottom: 20px; padding: 10px; background: white; border-radius: 12px; border: 1px solid #e5e7eb; display: inline-block;">
                        @php
                            $trackingUrl = url()->current() . '?tracking_number=' . $shipment->tracking_number;
                        @endphp
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($trackingUrl) }}" alt="QR Code" style="width: 120px; height: 120px; display: block;">
                    </div>
                    <h3>Need Assistance?</h3>
                    <p>Have your unique tracking code ready and contact our support desk.</p>
                </div>
            </div>

            <div class="grid-col">
                <!-- Card 2: Tracking History -->
                <div class="card history-card">
                    <div class="history-header">
                        <i class="far fa-clock" style="color: #4b5563;"></i> Tracking Log
                    </div>
                    <div class="history-list">
                        @if(isset($history) && $history->count() > 0)
                            @foreach($history as $item)
                            <div class="history-item">
                                <div class="history-dot"></div>
                                <div class="history-content">
                                    <div class="history-status">
                                        {{ $item->status ?: 'Status Update' }}
                                        @if($item->location)
                                        <br><span style="font-size:0.9rem; color: #ea580c;"><i class="fas fa-map-pin"></i> {{ $item->location }}</span>
                                        @endif
                                    </div>
                                    <div class="history-date"><i class="far fa-clock"></i> 
                                    @php
                                        try {
                                            $d = \Carbon\Carbon::parse($item->date . ' ' . $item->time);
                                            echo $d->format('F j, Y g:i A');
                                        } catch(\Exception $e) {
                                            echo $item->date . ' ' . $item->time;
                                        }
                                    @endphp
                                    </div>
                                    @if($item->remarks)
                                        <div style="font-size:0.85rem;color:#6b7280;margin-top:6px;background:#f9fafb;padding:8px 12px;border-radius:6px;border-left:3px solid #e5e7eb;">{{ $item->remarks }}</div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        @else
                            <div class="history-item">
                                <div class="history-dot"></div>
                                <div class="history-content">
                                    <div class="history-status">Shipment Booked<br><span style="font-size:0.9rem; color: #ea580c;"><i class="fas fa-map-pin"></i> {{ $shipment->origin }}</span></div>
                                    <div class="history-date"><i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($shipment->created_at)->format('F j, Y g:i A') }}</div>
                                    <div style="font-size:0.85rem;color:#6b7280;margin-top:6px;background:#f9fafb;padding:8px 12px;border-radius:6px;border-left:3px solid #e5e7eb;">We have received your order details and it is awaiting dispatch.</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.footer')
