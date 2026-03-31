@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">My Profile</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    @if(auth()->user()->photo)
                        <img src="{{ asset('storage/' . auth()->user()->photo) }}"
                             class="rounded-circle" width="120" height="120"
                             style="object-fit:cover;">
                    @else
                        <div class="rounded-circle bg-secondary d-inline-flex align-items-center
                                    justify-content-center text-white"
                             style="width:120px;height:120px;font-size:40px;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ auth()->user()->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control"
                               value="{{ auth()->user()->email }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ auth()->user()->phone }}">
                    </div>
                    <div class="mb-3">
                        <label>Profile Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                    <button class="btn btn-dark w-100">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection