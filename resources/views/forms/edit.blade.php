@extends('admin.master')

@section('content')
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
    <div class="breadcrumb-title pe-3">Manage Forms</div>
</div>

<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Edit form</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.forms.update', $downloadableForm) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="formTitle" class="form-label">Form name</label>
                        <input id="formTitle" name="title" type="text" class="form-control"
                            value="{{ old('title', $downloadableForm->title) }}" maxlength="255" required>
                        @error('title')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="formCategory" class="form-label">Category</label>
                        <select id="formCategory" name="category" class="form-select" required>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected(old('category', $downloadableForm->category) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="formFile" class="form-label">Replace file (optional)</label>
                        <input id="formFile" name="file" type="file" class="form-control"
                            accept=".pdf,.doc,.docx,.odt,.xls,.xlsx,.ods,.html">
                        <div class="form-text">
                            Current file:
                            <a href="{{ asset('forms/'.rawurlencode($downloadableForm->file_path)) }}" download>
                                {{ $downloadableForm->file_path }}
                            </a>
                            <br>Leave empty to keep the current file. Maximum file size is 10 MB.
                        </div>
                        @error('file')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save changes</button>
                        <a href="{{ route('admin.forms.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
