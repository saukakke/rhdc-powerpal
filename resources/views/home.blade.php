@extends('layouts.app')

@section('content')
    <h1 class="display-4 mb-3">PowerPal</h1>
    <p class="lead mb-5">Community tracker for power outages in Abuja</p>

    @if(session('success'))
        <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif

    @if(session('success') && str_contains(session('success'), 'Subscribed'))
        <div class="alert alert-success mb-4">{{ session('success') }} You'll receive emails for new outages in your areas.</div>
    @endif
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <h2 class="h4 mb-3">Report an Outage</h2>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reportModal">
                Open Report Form
            </button>

            <!-- Report Modal -->
            <div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="reportModalLabel">Report Power Outage</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="{{ route('report.store') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Area / Ward</label>
                                    <select name="area" class="form-select" required>
                                        <option value="">Select area</option>
                                        @foreach(['Garki', 'Maitama', 'Wuse', 'Kubwa', 'Asokoro', 'Gwarinpa', 'Jabi', 'Other'] as $area)
                                            <option value="{{ $area }}">{{ $area }}</option>
                                        @endforeach
                                    </select>
                                    @error('area') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Estimated Duration (optional)</label>
                                    <input name="duration_estimate" class="form-control" placeholder="e.g. 4 hours">
                                    @error('duration_estimate') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Note / Cause (optional)</label>
                                    <textarea name="note" class="form-control" rows="3" placeholder="e.g. Transformer fault"></textarea>
                                    @error('note') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                                <button type="submit" class="btn btn-primary">Submit Report</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <h2 class="h4 mb-3">Get Alerts for Your Area</h2>
            <form method="POST" action="{{ route('subscribe.store') }}" class="p-4 bg-light border rounded">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Your Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Your email" required>
                    @error('email') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Areas</label>
                    <div class="row">
                        @foreach(['Garki', 'Maitama', 'Wuse', 'Kubwa', 'Asokoro', 'Gwarinpa', 'Jabi'] as $area)
                            <div class="col-6">
                                <div class="form-check">
                                    <input type="checkbox" name="areas[]" value="{{ $area }}" class="form-check-input" id="area-{{ $area }}">
                                    <label class="form-check-label" for="area-{{ $area }}">{{ $area }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('areas') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-success">Subscribe</button>
            </form>
        </div>
    </div>

    <div class="mt-5">
        <a href="{{ route('dashboard') }}" class="btn btn-link">View Live Dashboard →</a>
    </div>
@endsection