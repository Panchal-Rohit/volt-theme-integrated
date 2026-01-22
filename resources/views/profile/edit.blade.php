@extends('admin.layouts.app')

@section('title', 'My Profile')

@section('content')
<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PATCH')

    <div class="row">



        {{-- RIGHT: PROFILE FORM --}}
        <div class="col-12 col-xl-8 mt-3">
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4">General information</h2>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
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
                            <option value="male" @selected($user->gender=='male')>Male</option>
                            <option value="female" @selected($user->gender=='female')>Female</option>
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

                <div class="d-flex gap-2 mt-4">


                    <button class="btn btn-gray-800">
                        Save All Changes
                    </button>

                    <button type="button" class="btn btn-outline-gray-800" data-bs-toggle="modal"
                        data-bs-target="#updatePasswordModal">
                        Update Password
                    </button>

                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                        data-bs-target="#deleteAccountModal">
                        Delete Account
                    </button>
                </div>


            </div>
        </div>


        {{-- LEFT: PROFILE + IMAGES --}}
        <div class="col-12 col-xl-4 mt-3">

            {{-- PROFILE CARD --}}
            <div class="card shadow border-0 text-center p-0 mb-4">
                <div class="profile-cover rounded-top" style="background-image:url('{{ $user->cover_image
                        ? asset('storage/'.$user->cover_image)
                        : asset('admin/assets/img/profile-cover.jpg') }}')">
                </div>

                <div class="card-body p-0">
                    <img src="{{ $user->profile_image
                        ? asset('storage/'.$user->profile_image)
                        : asset('admin/assets/img/team/profile-picture-1.jpg') }}"
                        class="avatar-xl rounded-circle mx-auto mt-n6 mb-2 " alt="profile image">

                    <h4 class="h3">{{ $user->name }}</h4>
                    <p class="text-gray ">{{ $user->email }}</p>
                </div>
            </div>

            {{-- PROFILE IMAGE --}}
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-3">Profile Photo</h2>
                <input type="file" name="profile_image" class="form-control">
                <small class="text-gray">JPG, PNG, GIF • Max 1MB</small>
            </div>

            {{-- COVER IMAGE --}}
            <div class="card card-body border-0 shadow">
                <h2 class="h5 mb-3">Cover Photo</h2>
                <input type="file" name="cover_image" class="form-control">
                <small class="text-gray">JPG, PNG, GIF • Max 1MB</small>
            </div>

        </div>

    </div>
</form>

<div class="modal fade" id="updatePasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form method="POST" action="{{ route('profile.password.update') }}" class="w-100">
            @csrf
            @method('PUT')

            <div class="modal-content border-0 shadow-lg rounded-3">

                {{-- HEADER --}}
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title d-flex align-items-center">
                        <svg class="icon icon-sm text-gray-600 me-2" fill="currentColor" viewBox="0 0 20 20"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                        Update Password
                    </h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- BODY --}}
                <div class="modal-body pt-4 pb-2 px-4">

                    <div class="row">
                        {{-- CURRENT PASSWORD --}}
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Current Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg class="icon icon-xs text-gray-500" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </span>
                                <input type="password" name="current_password" class="form-control"
                                    placeholder="Enter current password" required>
                            </div>
                        </div>

                        {{-- NEW PASSWORD --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg class="icon icon-xs text-gray-500" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </span>
                                <input type="password" name="password" class="form-control" placeholder="New password"
                                    required>
                            </div>
                            <small class="text-gray">
                                Minimum 8 characters
                            </small>
                        </div>

                        {{-- CONFIRM PASSWORD --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <svg class="icon icon-xs text-gray-500" fill="currentColor" viewBox="0 0 20 20"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                            d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </span>
                                <input type="password" name="password_confirmation" class="form-control"
                                    placeholder="Confirm new password" required>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- FOOTER --}}
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-gray-200" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-gray-800 animate-up-2">
                        Update Password
                    </button>
                </div>

            </div>
        </form>
    </div>
</div>



<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('profile.destroy') }}">
            @csrf
            @method('DELETE')

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Delete Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <p class="text-danger">
                        This action is permanent. Please confirm your password.
                    </p>

                    <input type="password" name="password" class="form-control" placeholder="Enter your password"
                        required>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-gray-200" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <button class="btn btn-danger">
                        Delete Account
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>


@endsection