<x-app-layout>
    <div class="d-flex flex-column-fluid">
        <div class="container">
            <div class="card card-custom">
                <div class="card-header">
                    <div class="card-title">
                        <h3 class="card-label">
                            <i class="fas fa-cog icon-lg text-primary mr-2"></i>
                            Application Settings
                        </h3>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Settings Form -->
                    <form id="settings-form" method="POST" action="{{ route('admin.settings.update') }}">
                        @csrf

                        <!-- App Name -->
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label text-lg-right">
                                Application Name:
                            </label>
                            <div class="col-lg-6">
                                <input type="text" class="form-control" name="settings[app_name]"
                                       value="{{ $settings->where('key', 'app_name')->first()->value ?? '' }}"
                                       placeholder="Enter application name">
                                <span class="form-text text-muted">The name of your application</span>
                            </div>
                        </div>

                        <!-- Logo Upload -->
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label text-lg-right">
                                Application Logo:
                            </label>
                            <div class="col-lg-6">
                                <div class="image-input image-input-outline" id="kt_logo_upload">
                                    <div class="image-input-wrapper" style="background-image: url({{ $settings->where('key', 'app_logo')->first()->value ? 'data:image/png;base64,' . $settings->where('key', 'app_logo')->first()->value : asset('assets/media/users/blank.png') }})"></div>
                                    <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Change logo">
                                        <i class="fa fa-pen icon-sm text-muted"></i>
                                        <input type="file" name="logo_upload" accept=".png, .jpg, .jpeg" id="logo_upload">
                                        <input type="hidden" name="settings[app_logo]" id="app_logo_base64">
                                    </label>
                                    <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel logo">
                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                    </span>
                                    <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="remove" data-toggle="tooltip" title="Remove logo">
                                        <i class="ki ki-bold-close icon-xs text-muted"></i>
                                    </span>
                                </div>
                                <span class="form-text text-muted">Allowed file types: png, jpg, jpeg. Max size: 1MB (recommended: 200KB or less for better performance)</span>
                            </div>
                        </div>

                        <!-- Contact Email -->
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label text-lg-right">
                                Contact Email:
                            </label>
                            <div class="col-lg-6">
                                <input type="email" class="form-control" name="settings[app_email]"
                                       value="{{ $settings->where('key', 'app_email')->first()->value ?? '' }}"
                                       placeholder="admin@tesda.edu.ph">
                                <span class="form-text text-muted">Primary contact email address</span>
                            </div>
                        </div>

                        <!-- Contact Phone -->
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label text-lg-right">
                                Contact Phone:
                            </label>
                            <div class="col-lg-6">
                                <input type="text" class="form-control" name="settings[app_phone]"
                                       value="{{ $settings->where('key', 'app_phone')->first()->value ?? '' }}"
                                       placeholder="(02) 8888-8888">
                                <span class="form-text text-muted">Primary contact phone number</span>
                            </div>
                        </div>

                        <!-- Office Address -->
                        <div class="form-group row">
                            <label class="col-lg-3 col-form-label text-lg-right">
                                Office Address:
                            </label>
                            <div class="col-lg-6">
                                <textarea class="form-control" name="settings[app_address]"
                                          rows="3" placeholder="Enter office address">{{ $settings->where('key', 'app_address')->first()->value ?? '' }}</textarea>
                                <span class="form-text text-muted">Complete office address</span>
                            </div>
                        </div>

                        <!-- Save Button -->
                        <div class="form-group row">
                            <div class="col-lg-9 ml-lg-auto">
                                <button type="submit" class="btn btn-primary font-weight-bold" id="save-settings-btn">
                                    <i class="fas fa-save"></i> Save Settings
                                </button>
                                <button type="reset" class="btn btn-light-primary font-weight-bold">
                                    <i class="fas fa-undo"></i> Reset
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Debug Info (remove in production) -->
                    <div class="alert alert-light-info mt-5" id="debug-info" style="display: none;">
                        <strong>Debug Info:</strong>
                        <ul class="mb-0">
                            <li>jQuery Loaded: <span id="jquery-status">Checking...</span></li>
                            <li>Form Found: <span id="form-status">Checking...</span></li>
                            <li>Script Loaded: <span id="script-status">Checking...</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        console.log('Loading settings page data...');
        window.settingsData = {
            updateUrl: '{{ route('admin.settings.update') }}',
            csrfToken: '{{ csrf_token() }}',
            currentLogo: '{{ $settings->where('key', 'app_logo')->first()->value ?? '' }}'
        };
        console.log('Settings data:', window.settingsData);
    </script>
    <script src="{{ asset('assets/js/pages/settings.js') }}?v=1.6"></script>
    @endpush
</x-app-layout>
