@extends('layouts.app')
@section('content')
<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <div class="d-sm-flex align-items-center mb-4">
                            <h4 class="card-title mb-sm-0">Companies</h4>
                            
                            <!-- Create Button -->
                            <a href="{{route('company.create')}}" class="btn btn-primary ms-auto mb-3 mb-sm-0">
                                <i class="fas fa-plus"></i> Add Company
                            </a>
                        </div>
                        
                        <div class="table-responsive border rounded p-1">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="font-weight-bold">ID</th>
                                        <th class="font-weight-bold">Owner</th>
                                        <th class="font-weight-bold">Name</th>
                                        <th class="font-weight-bold">Address</th>
                                        <th class="font-weight-bold">Industry</th>
                                        <th class="font-weight-bold">Created at</th>
                                        <th class="font-weight-bold">Status</th>
                                        <th class="font-weight-bold">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(auth()->user()->company as $company)
                                    <tr>
                                        <td>{{ $company->id }}</td>
                                        <td>
                                            {{ $company->user->name }}
                                        </td>
                                        <td>{{ $company->name }}</td>
                                        <td>{{ $company->address }}</td>
                                        <td>{{ $company->industry }}</td>
                                        <td>{{ $company->created_at->format('d M Y') }}</td>
                                        <td>
                                            @if($company->status)
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">Deactive</span>
                                            @endif
                                        </td>

                                        <td>
                                            <!-- Dropdown Menu -->
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light" type="button" id="actionMenu{{ $company->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="actionMenu{{ $company->id }}">
                                                    <li>
                                                        <a class="dropdown-item" href="{{route('company.create',['id' => $company->id])}}">
                                                            <i class="fas fa-edit text-warning me-2"></i> Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <form action="{{route('companies.delete')}}" method="POST" class="m-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure?')">
                                                                <i class="fas fa-trash me-2"></i> Delete
                                                            </button>
                                                        </form>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{route('companies.swith',$company->id)}}">
                                                            <i class="fas fa-sync text-info me-2"></i> {{$company->status ? 'Deactivate' : 'Activate'}}
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
