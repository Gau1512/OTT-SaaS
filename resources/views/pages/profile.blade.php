@extends('layouts.master')

@section('title') Profile @endsection

@section('content')

@php
    $user = auth()->user();
@endphp

<div class="container-fluid">

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">

        {{-- LEFT PROFILE CARD --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">

                    <img
                        src="{{ $user->avatar
                            ? asset('storage/avatars/'.$user->avatar)
                            : asset('assets/images/users/user-4.jpg') }}"
                        class="rounded-circle mb-3"
                        width="120"
                        height="120"
                        style="object-fit:cover;"
                    >

                    <h5 class="mb-1">{{ $user->name }}</h5>
                    <p class="text-muted">{{ $user->email }}</p>

                    {{-- Spatie Role --}}
                    @if($user->getRoleNames()->count())
                        @foreach($user->getRoleNames() as $role)
                            <span class="badge bg-primary">
                                {{ ucfirst($role) }}
                            </span>
                        @endforeach
                    @endif

                </div>
            </div>
        </div>


        {{-- RIGHT SIDE --}}
        <div class="col-lg-8">

            {{-- UPDATE PROFILE --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="card-title mb-0">Update Profile</h4>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="{{ route('profile.update') }}"
                          enctype="multipart/form-data">
                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text"
                                       name="name"
                                       value="{{ old('name',$user->name) }}"
                                       class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email"
                                       name="email"
                                       value="{{ old('email',$user->email) }}"
                                       class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company Name</label>
                                <input type="text"
                                       name="company_name"
                                       value="{{ old('company_name',$user->company_name) }}"
                                       class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile</label>
                                <input type="text"
                                       name="mobile"
                                       value="{{ old('mobile',$user->mobile) }}"
                                       class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text"
                                       name="country"
                                       value="{{ old('country',$user->country) }}"
                                       class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Timezone</label>
                                <select name="timezone" class="form-select">
                                    <option value="">Select Timezone</option>
                                    @foreach(timezone_identifiers_list() as $tz)
                                        <option value="{{ $tz }}"
                                            {{ $user->timezone == $tz ? 'selected' : '' }}>
                                            {{ $tz }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label class="form-label">Profile Picture</label>
                                <input type="file" name="avatar" class="form-control">
                            </div>

                        </div>

                        <button type="submit" class="btn btn-primary">
                            Update Profile
                        </button>

                    </form>

                </div>
            </div>

            {{-- OTT PLATFORM DETAILS --}}
<div class="card mb-4">
    <div class="card-header">
        <h4 class="card-title mb-0">OTT Platform Details</h4>
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('profile.platform') }}">
            @csrf

            <div class="row">

                {{-- Platform Name --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">OTT Platform Name</label>
                    <input type="text"
                           name="platform_name"
                           value="{{ old('platform_name', $platform->platform_name ?? '') }}"
                           class="form-control"
                           required>
                </div>

                {{-- Subdomain --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Subdomain</label>
                    <input type="text"
                           name="subdomain"
                           value="{{ old('subdomain', $platform->subdomain ?? '') }}"
                           class="form-control"
                           placeholder="publisher.yourott.com"
                           required>
                </div>

                {{-- Custom Domain --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Custom Domain (Optional)</label>
                    <input type="text"
                           name="custom_domain"
                           value="{{ old('custom_domain', $platform->custom_domain ?? '') }}"
                           class="form-control">
                </div>

                {{-- Default Language --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label">Default Language</label>
                    <input type="text"
                           name="default_language"
                           value="{{ old('default_language', $platform->default_language ?? '') }}"
                           class="form-control"
                           required>
                </div>

                {{-- Content Category --}}
<div class="col-md-12 mb-4">
    <label class="form-label fw-bold mb-3 d-block">Content Category</label>

    @php
        $categories = [
            'Movies' => '🎬',
            'News' => '📰',
            'Devotional' => '🙏',
            'Music' => '🎵',
            'Kids' => '🧒',
            'Education' => '📚'
        ];

        $selectedCategories = old(
            'content_category',
            isset($platform->content_category)
                ? (is_array($platform->content_category)
                    ? $platform->content_category
                    : json_decode($platform->content_category, true))
                : []
        );

        if (!is_array($selectedCategories)) {
            $selectedCategories = [];
        }
    @endphp

    <div class="row">
        @foreach($categories as $category => $icon)
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="form-check d-flex align-items-center gap-2">

                    <input type="checkbox"
                           name="content_category[]"
                           value="{{ $category }}"
                           id="cat_{{ $loop->index }}"
                           class="form-check-input"
                           {{ in_array($category, $selectedCategories) ? 'checked' : '' }}>

                    <label for="cat_{{ $loop->index }}"
                           class="form-check-label d-flex align-items-center gap-2 mb-0">

                        <span style="font-size:18px;">{{ $icon }}</span>
                        <span>{{ $category }}</span>

                    </label>
                </div>
            </div>
        @endforeach
    </div>
</div>

            </div>

            <hr>

            {{-- Platform Required --}}
            <h6 class="mb-3">Platform Required</h6>

            <div class="row">

                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="web_enabled"
                               {{ isset($platform) && $platform->web_enabled ? 'checked' : '' }}>
                        <label class="form-check-label">Web OTT</label>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="android_enabled"
                               {{ isset($platform) && $platform->android_enabled ? 'checked' : '' }}>
                        <label class="form-check-label">Android App</label>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="ios_enabled"
                               {{ isset($platform) && $platform->ios_enabled ? 'checked' : '' }}>
                        <label class="form-check-label">iOS App</label>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="smart_tv_enabled"
                               {{ isset($platform) && $platform->smart_tv_enabled ? 'checked' : '' }}>
                        <label class="form-check-label">Smart TV</label>
                    </div>
                </div>

            </div>

            <div class="text-start mt-3">
                <button type="submit" class="btn btn-success">
                    Save Platform Details
                </button>
            </div>

        </form>

    </div>
</div>



            {{-- CHANGE PASSWORD --}}
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">Change Password</h4>
                </div>

                <div class="card-body">

                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf

                        <div class="mb-3">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-control">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>New Password</label>
                                <input type="password" name="new_password" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Confirm Password</label>
                                <input type="password" name="new_password_confirmation" class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning">
                            Change Password
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
