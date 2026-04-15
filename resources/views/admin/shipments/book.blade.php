@include('admin.header')

<div class="main-content">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>Create Tracking Order</h1>
            <p class="text-muted mb-0">Book a new shipment with simplified details</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('shipment.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- Clean single-card form to match the Track Details view -->
        <div class="stat-card mb-4" style="max-width: 800px;">
            <h5 class="section-title">Booking Details</h5>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Tracking Number</label>
                    <!-- Default random tracking number, can be manually changed -->
                    <input type="text" name="tracking_number" class="form-control" value="DLV-{{ strtoupper(Str::random(6)) }}" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Initial Status</label>
                    <select name="status" class="form-select" required>
                        <option value="Shipment Created">Shipment Created</option>
                        <option value="Order Received">Order Received</option>
                        <option value="Processed">Processed</option>
                        <option value="In Transit">In Transit</option>
                        <option value="Out for Delivery">Out for Delivery</option>
                        <option value="Delivered">Delivered</option>
                        <option value="On Hold">On Hold</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sender Name</label>
                    <input name="shipper_name" class="form-control" placeholder="e.g. Hershey Hal Scott" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Receiver Name</label>
                    <input name="receiver_name" class="form-control" placeholder="e.g. Veronice Palmer" required>
                </div>

                <!-- Hidden Shipper Address (Required by backend database validation, but not needed in UI) -->
                <input type="hidden" name="shipper_address" value="N/A">

                <div class="col-12">
                    <label class="form-label">Destination Address</label>
                    <input name="receiver_address" class="form-control" placeholder="e.g. 456 Oak Ave, Los Angeles, CA 90001" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Current Location (Origin)</label>
                    <input name="origin" class="form-control" placeholder="e.g. Los Angeles Hub" required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Destination City</label>
                    <input name="destination" class="form-control" placeholder="e.g. Los Angeles" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Package Description</label>
                    <input name="product" class="form-control" placeholder="e.g. Electronics Package">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Package Weight</label>
                    <input name="weight" class="form-control" placeholder="e.g. 5KG">
                </div>

                <div class="col-md-6">
                    <label class="form-label">Estimated Delivery Date</label>
                    <!-- Formatted as text or date, going with text based on the image format "December 26, 2025" -->
                    <input type="text" name="expected_delivery_date" class="form-control" placeholder="e.g. December 26, 2025">
                </div>
            </div>

            <div class="mt-4 text-end">
                <button class="btn btn-primary px-5 py-2">
                    <i class="fas fa-save me-2"></i> Create Shipment
                </button>
            </div>
        </div>
    </form>
</div>

@include('admin.footer')

<!-- AWB Success Modal -->
@if(session('tracking_number'))
<div class="modal fade show awb-success-modal" id="awbModal" tabindex="-1" aria-modal="true" role="dialog" style="display:block;">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <span class="success-icon" style="display:inline-flex;align-items:center;justify-content:center;width:60px;height:60px;background:#e0f2fe;color:#0369a1;font-size:28px;font-weight:bold;border-radius:50%;">✓</span>
                </div>
                <h5 class="fw-semibold mb-2">Shipment Booked</h5>
                <p class="text-muted small mb-3">Your shipment has been registered successfully.</p>
                <div class="awb-box mb-4" style="background:#f8f9fa;border-radius:12px;padding:12px;">
                    <span class="label" style="display:block;font-size:12px;color:#6c757d;margin-bottom:2px;">Tracking Number</span>
                    <strong>{{ session('tracking_number') }}</strong>
                </div>
                <a href="{{ session('pdf_path') }}" class="btn btn-primary w-100" download>Download Receipt (PDF)</a>
                <p class="text-muted small mt-3">This window will close automatically.</p>
            </div>
        </div>
    </div>
</div>
<div class="modal-backdrop fade show"></div>
<script>
    setTimeout(() => {
        const modal = document.getElementById('awbModal');
        if(modal) {
            modal.classList.remove('show');
            modal.style.display = 'none';
        }
        document.querySelector('.modal-backdrop')?.remove();
    }, 10000);

    // Trigger PDF download automatically
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('pdf_path'))
        const link = document.createElement('a');
        link.href = "{{ session('pdf_path') }}";
        link.download = "receipt_{{ session('tracking_number') }}.pdf";
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        @endif
    });
</script>
@endif
