<div class="footer bg-white py-4 d-flex flex-lg-column " id="kt_footer">
    <!--begin::Container-->
    <div
        class=" container-fluid  d-flex flex-column flex-md-row align-items-center justify-content-between">
        <!--begin::Copyright-->
        <div class="text-dark order-2 order-md-1">
            <span class="text-muted font-weight-bold mr-2">{{ date('Y') }}©</span>
            {{ $appSettings['app_name'] ?? 'DOPI Student Information Management System' }}
            <br/>Powered by <a href="https://apmexitsolutions.com/" target="_blank" class="text-dark-75 text-hover-primary">APMEX</a>
        </div>
        <!--end::Copyright-->

        <!--begin::Nav-->
        <div class="nav nav-dark">
            @if(!empty($appSettings['app_email']))
                <a href="mailto:{{ $appSettings['app_email'] }}" class="nav-link pl-0 pr-5">
                    <i class="fas fa-envelope"></i> {{ $appSettings['app_email'] }}
                </a>
            @endif
            @if(!empty($appSettings['app_phone']))
                <a href="tel:{{ $appSettings['app_phone'] }}" class="nav-link pl-0 pr-5">
                    <i class="fas fa-phone"></i> {{ $appSettings['app_phone'] }}
                </a>
            @endif
            @if(!empty($appSettings['app_address']))
                <span class="nav-link pl-0 pr-0 text-muted" title="{{ $appSettings['app_address'] }}">
                    <i class="fas fa-map-marker-alt"></i> {{ Str::limit($appSettings['app_address'], 30) }}
                </span>
            @endif
        </div>
        <!--end::Nav-->
    </div>
    <!--end::Container-->
</div>
