<div class="card card-custom gutter-b">
    <!--begin::Body-->
    <div class="card-body">
        <!--begin::Top-->
        <div class="d-flex align-items-center">
            <!--begin::Symbol-->
            <div class="symbol symbol-40 symbol-light-success mr-5">
                <span class="symbol-label" style="background:url({{ Auth::user()->photo }})" id="whatsonyourmindpic">
                   
                </span>
            </div>
            <!--end::Symbol-->

            <!--begin::Description-->
            <span class="text-muted font-weight-bold font-size-lg">What’s on your mind,
                {{ Auth::user()->fname }}?</span>
            <!--end::Description-->
        </div>
        <!--end::Top-->

        <!--begin::Form-->
        <form id="kt_forms_widget_2_form" class="pt-10 ql-quil ql-quil-plain">
            <!--begin::Editor-->
            <div id="kt_forms_widget_2_editor"></div>
            <!--end::Editor-->

            <div class="border-top my-5"></div>

            <!--begin::Toolbar-->
            <div id="kt_forms_widget_2_editor_toolbar"
                class="ql-toolbar d-flex align-items-center justify-content-between">
                <div class="mr-2">
                    <span class="ql-formats ml-0">
                        <select class="ql-size w-75px">
                            <option value="10px">Small</option>
                            <option selected>Normal</option>
                            <option value="18px">Large</option>
                            <option value="32px">Huge</option>
                        </select>
                    </span>

                    <span class="ql-formats">
                        <button class="ql-bold"></button>
                        <button class="ql-italic"></button>
                        <button class="ql-underline"></button>
                        <button class="ql-strike"></button>
                        <button class="ql-image"></button>
                        <button class="ql-link"></button>
                        <button class="ql-clean"></button>
                    </span>
                </div>

                <div class="">
                    <span class="btn btn-icon btn-sm btn-hover-icon-primary">
                        <i class="flaticon2-clip-symbol icon-ms"></i>
                    </span>
                    <span class="btn btn-icon btn-sm btn-hover-icon-primary">
                        <i class="flaticon2-pin icon-ms"></i>
                    </span>
                </div>
            </div>
            <!--end::Toolbar-->
        </form>
        <!--end::Form-->
    </div>
    <!--end::Body-->
</div>
