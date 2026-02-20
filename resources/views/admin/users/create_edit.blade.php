@extends('layouts.master')

@section('title')
    {{ $user->exists ? 'Edit User' : 'Create User' }}
@endsection

@section('content')
    <div class="container-fluid">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0" id="formTitle">
                    {{ $user->exists ? 'Edit User' : 'Create User' }}
                </h4>
                <div>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
                        Back
                    </a>
                </div>
            </div>

            <div class="card-body">

                <form method="POST"
                    action="{{ $user->exists ? route('admin.users.update', $user->id) : route('admin.users.store') }}">

                    @csrf
                    @if ($user->exists)
                        @method('PUT')
                    @endif

                    {{-- ============================= --}}
                    {{-- ROLE FIRST --}}
                    {{-- ============================= --}}
                    @if (!isset($type) || $type !== 'publisher')

                        <div class="row mb-4">
                            <div class="col-md-6">

                                @if ($user->exists)
                                    <label class="form-label fw-bold">Role</label>

                                    <input type="text" class="form-control"
                                        value="{{ ucfirst($user->getRoleNames()->first()) }}" disabled>

                                    <input type="hidden" name="role" id="roleSelect"
                                        value="{{ $user->getRoleNames()->first() }}">
                                @else
                                    <label class="form-label fw-bold">Select Role</label>

                                    <select name="role" id="roleSelect"
                                        class="form-select @error('role') is-invalid @enderror" required>

                                        <option value="">Select Role</option>

                                        @foreach ($roles as $role)
                                            <option value="{{ $role->name }}">
                                                {{ ucfirst($role->name) }}
                                            </option>
                                        @endforeach

                                    </select>
                                @endif

                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                            </div>
                        </div>
                    @else
                        {{-- Hidden role for publisher --}}
                        <input type="hidden" name="role" id="roleSelect" value="publisher">

                    @endif

                    {{-- ============================= --}}
                    {{-- MAIN FORM SECTION --}}
                    {{-- ============================= --}}
                    <div id="mainFormSection" style="display:none;">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company Name</label>
                                <input type="text" name="company_name"
                                    value="{{ old('company_name', $user->company_name) }}" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                    class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile</label>
                                <input type="text" name="mobile" value="{{ old('mobile', $user->mobile) }}"
                                    class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    {{ $user->exists ? 'New Password (Optional)' : 'Password' }}
                                </label>
                                <input type="password" name="password" class="form-control"
                                    {{ $user->exists ? '' : 'required' }}>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Country</label>
                                <input type="text" name="country" value="{{ old('country', $user->country) }}"
                                    class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Timezone</label>
                                <select name="timezone" class="form-select">
                                    <option value="">Select Timezone</option>
                                    @foreach (timezone_identifiers_list() as $tz)
                                        <option value="{{ $tz }}"
                                            {{ old('timezone', $user->timezone) == $tz ? 'selected' : '' }}>
                                            {{ $tz }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        {{-- ============================= --}}
                        {{-- PUBLISHER SECTION --}}
                        {{-- ============================= --}}
                        <div id="publisherFields" style="display:none;">
                            <hr>
                            <h5>OTT Platform Details</h5>
                            <div class="row">

                                {{-- Platform Name --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Platform Name</label>
                                    <input type="text" name="platform_name"
                                        value="{{ old('platform_name', $platform->platform_name ?? '') }}"
                                        class="form-control">
                                </div>

                                {{-- Subdomain --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Subdomain</label>
                                    <input type="text" name="subdomain"
                                        value="{{ old('subdomain', $platform->subdomain ?? '') }}" class="form-control">
                                </div>

                                {{-- Custom Domain --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Custom Domain</label>
                                    <input type="text" name="custom_domain"
                                        value="{{ old('custom_domain', $platform->custom_domain ?? '') }}"
                                        class="form-control">
                                </div>

                                {{-- Default Language --}}
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Default Language</label>
                                    <input type="text" name="default_language"
                                        value="{{ old('default_language', $platform->default_language ?? '') }}"
                                        class="form-control">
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
                                            'Education' => '📚',
                                        ];

                                        $selectedCategories = old(
                                            'content_category',
                                            isset($platform->content_category)
                                                ? (is_array($platform->content_category)
                                                    ? $platform->content_category
                                                    : json_decode($platform->content_category, true))
                                                : [],
                                        );

                                        if (!is_array($selectedCategories)) {
                                            $selectedCategories = [];
                                        }
                                    @endphp

                                    <div class="row">
                                        @foreach ($categories as $category => $icon)
                                            <div class="col-md-4 col-sm-6 mb-3">
                                                <div class="form-check d-flex align-items-center gap-2">

                                                    <input type="checkbox" name="content_category[]"
                                                        value="{{ $category }}" id="cat_{{ $loop->index }}"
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
                                {{-- App Enable Options --}}
                                <div class="col-md-12">
                                    <label class="form-label d-block">App Enable Options</label>

                                    <div class="form-check form-check-inline">
                                        <input type="checkbox" name="web_enabled" class="form-check-input"
                                            {{ old('web_enabled', $platform->web_enabled ?? false) ? 'checked' : '' }}>
                                        <label class="form-check-label">Web</label>
                                    </div>

                                    <div class="form-check form-check-inline">
                                        <input type="checkbox" name="android_enabled" class="form-check-input"
                                            {{ old('android_enabled', $platform->android_enabled ?? false) ? 'checked' : '' }}>
                                        <label class="form-check-label">Android</label>
                                    </div>

                                    <div class="form-check form-check-inline">
                                        <input type="checkbox" name="ios_enabled" class="form-check-input"
                                            {{ old('ios_enabled', $platform->ios_enabled ?? false) ? 'checked' : '' }}>
                                        <label class="form-check-label">iOS</label>
                                    </div>

                                    <div class="form-check form-check-inline">
                                        <input type="checkbox" name="smart_tv_enabled" class="form-check-input"
                                            {{ old('smart_tv_enabled', $platform->smart_tv_enabled ?? false) ? 'checked' : '' }}>
                                        <label class="form-check-label">Smart TV</label>
                                    </div>
                                </div>

                            </div>

                            {{-- Submit --}}


                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                {{ $user->exists ? 'Update User' : 'Create User' }}
                            </button>
                        </div>

                </form>

            </div>
        </div>

    </div>
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const roleSelect = document.getElementById('roleSelect');
        const mainForm = document.getElementById('mainFormSection');
        const publisherSection = document.getElementById('publisherFields');
        const title = document.getElementById('formTitle');
        const submitBtn = document.getElementById('submitBtn');

        if (!roleSelect) return;

        const action = "{{ $user->exists ? 'Update' : 'Create' }}";

        function updateUI() {

            const role = roleSelect.value;

            // Show main form only if role selected
            mainForm.style.display = role ? 'block' : 'none';

            // Show publisher section only if publisher
            publisherSection.style.display = (role === 'publisher') ? 'block' : 'none';

            // Update title + button
            if (role) {
                const formatted = role.charAt(0).toUpperCase() + role.slice(1);
                title.innerText = action + " " + formatted;
                submitBtn.innerText = action + " " + formatted;
            } else {
                title.innerText = action + " User";
                submitBtn.innerText = action + " User";
            }
        }

        updateUI();

        roleSelect.addEventListener('change', updateUI);

    });
</script>



<script>
    document.addEventListener('DOMContentLoaded', function() {

        document.querySelectorAll('.category-card').forEach(card => {
            card.addEventListener('click', function() {

                const checkbox = this.querySelector('.category-checkbox');

                checkbox.checked = !checkbox.checked;

                if (checkbox.checked) {
                    this.classList.add('active');
                } else {
                    this.classList.remove('active');
                }
            });
        });

    });
</script>
