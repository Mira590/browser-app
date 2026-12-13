@extends('admin.master')

@section('content')
<div class="page-content">

    <!-- Breadcrumb -->
    <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-4">
        <div class="breadcrumb-title pe-3">User Profile</div>
        <div class="ps-3">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item">
                        <a href="#"><i class="bx bx-home-alt"></i></a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Profile
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- End Breadcrumb -->

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-5">
                        <div class="row align-items-center">

                            <!-- Profile Photo -->
                            <div class="col-md-4 text-center text-md-start mb-4 mb-md-0">
                                <img src="{{ asset(Auth::user()->photo) }}" 
                                     class=""
                                     width="180" height="180" alt="Profile Photo">
                            </div>

                            <!-- Profile Information -->
                            <div class="col-md-8">
                                <h3 class="fw-bold mb-2">{{ auth()->user()->first_name }}</h3>
                                <p class="text-muted mb-1"><i class="bx bx-envelope"></i> {{ auth()->user()->email }}</p>
                                <p class="text-muted mb-3"><i class="bx bx-calendar"></i> Joined: {{ auth()->user()->created_at->format('d M, Y') }}</p>

                                <div class="row">
                                    <div class="col-sm-6 mb-2">
                                        <h6 class="fw-semibold text-dark">Job Title</h6>
                                        <p class="text-secondary">{{ auth()->user()->job_title ?? '-' }}</p>
                                    </div>
                                    <div class="col-sm-6 mb-2">
                                        <h6 class="fw-semibold text-dark">Username</h6>
                                        <p class="text-secondary">{{ auth()->user()->username ?? 'User' }}</p>
                                    </div>
                                    
                                    <div class="col-12 mb-2">
                                        <h6 class="fw-semibold text-dark">Azb Number</h6>
                                        <p class="text-secondary">{{ auth()->user()->azbid ?? '-' }}</p>
                                    </div>
                                    
                                </div>

                            </div>

                        </div> <!-- row -->
                    </div> <!-- card-body -->
                </div> <!-- card -->

                <div class="card shadow-sm border-0 rounded-4 mt-4">
                    <div class="card-header bg-white border-0 pt-4">
                        <h4 class="fw-bold mb-0">Profile Settings</h4>
                        <p class="text-muted small mb-0">Update your personal information.</p>
                    </div>
                    <div class="card-body p-4">
                        @if (session('success'))
                            <div class="alert alert-success" role="status">{{ session('success') }}</div>
                        @endif

                        <form method="POST" action="{{ route('admin.updateProfile') }}">
                            @csrf
                            @method('PATCH')

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="profileFirstName" class="form-label">First name</label>
                                    <input id="profileFirstName" name="first_name" type="text" class="form-control"
                                        value="{{ old('first_name', $user->first_name) }}" maxlength="255" required>
                                    @error('first_name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="profileLastName" class="form-label">Last name</label>
                                    <input id="profileLastName" name="last_name" type="text" class="form-control"
                                        value="{{ old('last_name', $user->last_name) }}" maxlength="255">
                                    @error('last_name')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="profileUsername" class="form-label">Username</label>
                                    <input id="profileUsername" name="username" type="text" class="form-control"
                                        value="{{ old('username', $user->username) }}" maxlength="255" required>
                                    @error('username')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="profileJobTitle" class="form-label">Position</label>
                                    <input id="profileJobTitle" name="job_title" type="text" class="form-control"
                                        value="{{ old('job_title', $user->job_title) }}" maxlength="255" required>
                                    @error('job_title')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="profilePhone" class="form-label">Phone</label>
                                    <input id="profilePhone" name="phone" type="text" class="form-control"
                                        value="{{ old('phone', $user->phone) }}" maxlength="20">
                                    @error('phone')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="profileAzbid" class="form-label">AZB Number</label>
                                    <input id="profileAzbid" name="azbid" type="text" class="form-control"
                                        value="{{ old('azbid', $user->azbid) }}" maxlength="255">
                                    @error('azbid')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="profileBio" class="form-label">Bio</label>
                                    <textarea id="profileBio" name="bio" class="form-control" rows="3">{{ old('bio', $user->bio) }}</textarea>
                                    @error('bio')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-primary">Save profile</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
