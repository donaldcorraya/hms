@extends('layouts.admin')
@section('title', 'Dashboard | Tenant Edit')
@section('content')

<style>
    /* Style the image */
    .thumbnail {
      width: 200px;
      cursor: pointer;
      transition: 0.3s;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    /* The lightbox background */
    .lightbox {
      display: none;
      position: fixed;
      z-index: 999;
      top: 0; left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.8);
    }

    /* The full-size image */
    .lightbox img {
      display: block;
      max-width: 90%;
      max-height: 90%;
      margin: 5% auto;
    }

    /* Close button */
    .lightbox:after {
      content: "×";
      position: absolute;
      top: 20px;
      right: 40px;
      color: white;
      font-size: 40px;
      font-weight: bold;
      cursor: pointer;
    }
</style>

<section class="section">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title">Edit Tenant</h5>
                        <a href="{{ route('tenants.show', $tenant->id) }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Tenant
                        </a>
                    </div>

                    <!-- Tenant Information -->
                    <div class="alert alert-info">
                        <h6 class="mb-2"><i class="bi bi-person-circle"></i> Current Tenant Information</h6>
                        <p class="mb-1"><strong>Name:</strong> {{ $tenant->name }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ $tenant->email }}</p>
                        <p class="mb-1"><strong>Phone:</strong> {{ $tenant->phone }}</p>
                        <p class="mb-1"><strong>House:</strong> {{ $tenant->house->name ?? 'N/A' }}</p>
                        <p class="mb-0"><strong>Move In Date:</strong> {{ $tenant->move_in_date ? date('F d, Y', strtotime($tenant->move_in_date)) : 'N/A' }}</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('tenants.update', $tenant->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <!-- Name -->
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $tenant->name) }}" 
                                       placeholder="Enter tenant name" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $tenant->email) }}" 
                                       placeholder="Enter email address" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone', $tenant->phone) }}" 
                                       placeholder="Enter phone number" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- House -->
                            <div class="col-md-6">
                                <label for="house_id" class="form-label">House <span class="text-danger">*</span></label>
                                <select class="form-select @error('house_id') is-invalid @enderror" 
                                        id="house_id" name="house_id" required>
                                    <option value="">Select House</option>
                                    @foreach($houses as $house)
                                        <option value="{{ $house->id }}" {{ old('house_id', $tenant->house_id) == $house->id ? 'selected' : '' }}>
                                            {{ $house->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('house_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Flat -->
                            <div class="col-md-6">
                                <label for="flat_id" class="form-label">Flat</label>
                                <select class="form-select @error('flat_id') is-invalid @enderror" 
                                        id="flat_id" name="flat_id">
                                    <option value="">Select Flat</option>
                                    @foreach($flats as $flat)
                                        <option value="{{ $flat->id }}" {{ old('flat_id', $tenant->flat_id) == $flat->id ? 'selected' : '' }}>
                                            {{ $flat->name }} - {{ $flat->description }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('flat_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Move In Date -->
                            <div class="col-md-6">
                                <label for="move_in_date" class="form-label">Move In Date</label>
                                <input type="date" class="form-control @error('move_in_date') is-invalid @enderror" 
                                       id="move_in_date" name="move_in_date" value="{{ old('move_in_date', $tenant->move_in_date) }}">
                                @error('move_in_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Move Out Date -->
                            <div class="col-md-6">
                                <label for="move_out_date" class="form-label">Move Out Date</label>
                                <input type="date" class="form-control @error('move_out_date') is-invalid @enderror" 
                                       id="move_out_date" name="move_out_date" value="{{ old('move_out_date', $tenant->move_out_date) }}">
                                @error('move_out_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Photo -->
                            <div class="col-md-6">
                                <label for="image" class="form-label">
                                    <i class="bi bi-image"></i> Photo
                                </label>
                                @if($tenant->image)
                                    <div class="mb-2">
                                        <img src="{{ asset($tenant->image) }}" class="thumbnail" alt="Tenant Photo">
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                                       id="image" name="image" accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- National ID Card -->
                            <div class="col-md-6">
                                <label for="nid" class="form-label">
                                    <i class="bi bi-card-text"></i> National ID Card
                                </label>
                                @if($tenant->nid)
                                    <div class="mb-2">
                                        <img src="{{ asset($tenant->nid) }}" class="thumbnail" onclick="openLightbox()" alt="National ID">
                                        <div class="lightbox" id="lightbox" onclick="closeLightbox()">
                                            <img src="{{ asset($tenant->nid) }}" alt="Full Image">
                                        </div>
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('nid') is-invalid @enderror" 
                                       id="nid" name="nid" accept="image/*">
                                @error('nid')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Buttons -->
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Update Tenant
                                </button>
                                <a href="{{ route('tenants.show', $tenant->id) }}" class="btn btn-secondary">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

<script>
  function openLightbox() {
    document.getElementById("lightbox").style.display = "block";
  }

  function closeLightbox() {
    document.getElementById("lightbox").style.display = "none";
  }
</script>
@endsection