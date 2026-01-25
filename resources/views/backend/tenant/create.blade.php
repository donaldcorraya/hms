@extends('layouts.admin')
@section('title', 'Dashboard | Tenant Add')
@section('content')


<div class="pagetitle mb-4">
    <h1>Tenant Add</h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active">Tenant Add</li>
        </ol>
    </nav>
</div>

<section class="section">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4">Add New Tenant</h5>
                    @if (Session::has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ Session::get('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <form class="needs-validation" novalidate action="{{ route('tenants.store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter tenant name" required data-bs-toggle="tooltip" data-bs-placement="top" title="Enter full name">
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Enter email address" required data-bs-toggle="tooltip" data-bs-placement="top" title="Enter a valid email">
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="number" name="phone" id="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Enter phone number" required data-bs-toggle="tooltip" data-bs-placement="top" title="Enter phone number">
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image/Photo</label>
                            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" data-bs-toggle="tooltip" data-bs-placement="top" title="Upload tenant photo" onchange="previewImage(event, 'imagePreview')">
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="mt-2">
                                <img id="imagePreview" src="#" alt="Image Preview" class="img-thumbnail d-none" style="max-width: 120px; max-height: 120px;" />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="nid" class="form-label">National ID Card</label>
                            <input type="file" name="nid" id="nid" class="form-control @error('nid') is-invalid @enderror" accept="image/*" data-bs-toggle="tooltip" data-bs-placement="top" title="Upload NID image" onchange="previewImage(event, 'nidPreview')">
                            @error('nid')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <div class="mt-2">
                                <img id="nidPreview" src="#" alt="NID Preview" class="img-thumbnail d-none" style="max-width: 120px; max-height: 120px;" />
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="house_id" class="form-label">House <span class="text-danger">*</span></label>
                            <select name="house_id" id="house_id" class="form-select @error('house_id') is-invalid @enderror" required data-bs-toggle="tooltip" data-bs-placement="top" title="Select house">
                                <option value="">Select...</option>
                                @foreach($houses as $house)
                                    <option value="{{ $house->id }}" {{ old('house_id') == $house->id ? 'selected' : '' }}>{{ $house->name }}</option>
                                @endforeach
                            </select>
                            @error('house_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="flat_id" class="form-label">Flat No. <span class="text-danger">*</span></label>
                            <select name="flat_id" id="flat_id" class="form-select @error('flat_id') is-invalid @enderror" required data-bs-toggle="tooltip" data-bs-placement="top" title="Select flat">
                                <option value="">Select house first</option>
                            </select>
                            @error('flat_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="move_in_date" class="form-label">Move in date <span class="text-danger">*</span></label>
                            <input type="date" name="move_in_date" id="move_in_date" value="{{ old('move_in_date') }}" class="form-control @error('move_in_date') is-invalid @enderror" required data-bs-toggle="tooltip" data-bs-placement="top" title="Select move in date">
                            @error('move_in_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="move_out_date" class="form-label">Move out date</label>
                            <input type="date" name="move_out_date" id="move_out_date" value="{{ old('move_out_date') }}" class="form-control @error('move_out_date') is-invalid @enderror" data-bs-toggle="tooltip" data-bs-placement="top" title="Select move out date">
                            @error('move_out_date')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary px-5">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
    // Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Image preview function
    function previewImage(event, previewId) {
        const input = event.target;
        const preview = document.getElementById(previewId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '#';
            preview.classList.add('d-none');
        }
    }

    // Expose previewImage to global scope
    window.previewImage = previewImage;

    // Flat dropdown AJAX
    $(document).ready(function() {
        $('#house_id').on('change', function() {
            var houseId = $(this).val();
            var flatSelect = $('#flat_id');
            flatSelect.html('<option value="">Loading...</option>');
            flatSelect.prop('disabled', true);
            if(houseId) {
                $.ajax({
                    url: '{{ url("/flats/available") }}/' + houseId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        flatSelect.html('<option value="">Select Flat</option>');
                        if(response.success && response.flats.length > 0) {
                            $.each(response.flats, function(index, flat) {
                                var description = flat.description ? ' - ' + flat.description : '';
                                flatSelect.append('<option value="' + flat.id + '">' + flat.name + description + '</option>');
                            });
                            flatSelect.prop('disabled', false);
                        } else {
                            flatSelect.html('<option value="">No available flats</option>');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching flats:', error);
                        flatSelect.html('<option value="">Error loading flats</option>');
                        alert('Failed to load flats. Please try again.');
                    }
                });
            } else {
                flatSelect.html('<option value="">Select house first</option>');
                flatSelect.prop('disabled', false);
            }
        });

        // Client-side validation feedback
        (function () {
            'use strict';
            var forms = document.querySelectorAll('.needs-validation');
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    });
</script>
@endsection