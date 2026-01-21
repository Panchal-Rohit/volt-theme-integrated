@extends('admin.layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="row">

        {{-- LEFT: PROFILE FORM --}}
        <div class="col-12 col-xl-8">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">General information</h2>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label> Name</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ old('name', $user->name) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Last Name</label>
                            <input type="text" name="last_name" class="form-control"
                                value="{{ old('last_name', $user->last_name) }}">
                        </div>
                    </div>

                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <label>Birthday</label>
                            <input type="date" name="birthday" class="form-control"
                                value="{{ old('birthday', $user->birthday) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select</option>
                                <option value="male" @selected($user->gender == 'male')>Male</option>
                                <option value="female" @selected($user->gender == 'female')>Female</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{ $user->phone }}">
                        </div>
                    </div>

                    <h2 class="h5 my-4">Location</h2>

                    <div class="row">
                        <div class="col-sm-9 mb-3">
                            <label>Address</label>
                            <input type="text" name="address" class="form-control" value="{{ $user->address }}">
                        </div>

                        <div class="col-sm-3 mb-3">
                            <label>ZIP</label>
                            <input type="text" name="zip" class="form-control" value="{{ $user->zip }}">
                        </div>
                    </div>

                    <div class="mt-3">
                        <button class="btn btn-gray-800">Save Profile</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- RIGHT: PROFILE CARD --}}
        <div class="col-12 col-xl-4">
            <div class="card shadow border-0 text-center p-0">
                <div class="card-body pb-5">
                    <img src="{{ asset('admin/assets/img/team/profile-picture-1.jpg') }}"
                        class="avatar-xl rounded-circle mx-auto mt-n7 mb-4">
                    <h4 class="h3">{{ $user->name }}</h4>
                    <p class="text-gray mb-4">{{ $user->email }}</p>
                </div>
            </div>
        </div>

    </div>
@endsection
