@extends('layouts.app')

@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">

                        {{-- Page Header --}}
                        <div class="d-sm-flex align-items-center mb-4">
                            <h4 class="card-title mb-sm-0">Add Company</h4>
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary ms-auto mb-3 mb-sm-0">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>

                        {{-- Add Company Form --}}
                        <form action="{{ route('companies.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{$data ? $data->id : ''}}">
                            {{-- Company Name --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">Company Name</label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name',($data ? $data->name : '')) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Address --}}
                            <div class="mb-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea name="address" id="address" rows="3"
                                          class="form-control @error('address') is-invalid @enderror"
                                          required>{{ old('address',($data ? $data->address : '')) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Industry --}}
                            <div class="mb-3">
                                <label for="industry" class="form-label">Industry</label>
                                <input type="text" name="industry" id="industry"
                                       class="form-control @error('industry') is-invalid @enderror"
                                       value="{{ old('industry',($data ? $data->address : '')) }}" required>
                                @error('industry')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Actions --}}
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">Save Company</button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
