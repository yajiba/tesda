<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'Dashboard - ' . $trainerName" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">

                <!-- Statistics Cards Row -->
                <div class="row">
                    <div class="col-lg-3">
                        <div class="card card-custom gutter-b" style="height: 150px">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                        <path d="M21,2H3C1.895,2,1,2.895,1,4v16c0,1.105,0.895,2,2,2h18c1.105,0,2-0.895,2-2V4C23,2.895,22.105,2,21,2z M21,20H3V4h18V20z M17,12H15v-2c0-0.552-0.448-1-1-1s-1,0.448-1,1v2h-2c-0.552,0-1,0.448-1,1s0.448,1,1,1h2v2c0,0.552,0.448,1,1,1s1-0.448,1-1v-2h2c0.552,0,1-0.448,1-1S17.552,12,17,12z"/>
                                    </svg>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3">{{ $stats['activeSchedules'] }}</div>
                                <a href="/trainer/qualification_schedules" class="text-muted text-hover-primary font-weight-bold font-size-lg mt-1">Active Training Schedules</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="card card-custom gutter-b" style="height: 150px">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                        <path d="M18,14 C16.3431458,14 15,12.6568542 15,11 C15,9.34314575 16.3431458,8 18,8 C19.6568542,8 21,9.34314575 21,11 C21,12.6568542 19.6568542,14 18,14 Z M9,11 C6.790861,11 5,9.209139 5,7 C5,4.790861 6.790861,3 9,3 C11.209139,3 13,4.790861 13,7 C13,9.209139 11.209139,11 9,11 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                        <path d="M17.6011961,15.0006174 C21.0077043,15.0378534 23.7891749,16.7601418 23.9984937,20.4 C24.0069246,20.5466056 23.9984937,21 23.4559499,21 L19.6,21 C19.6,18.7490654 18.8562935,16.6718327 17.6011961,15.0006174 Z M0.00065168429,20.1992055 C0.388258525,15.4265159 4.26191235,13 8.98334134,13 C13.7712164,13 17.7048837,15.2931929 17.9979143,20.2 C18.0095879,20.3954741 17.9979143,21 17.2466999,21 C13.541124,21 8.03472472,21 0.727502227,21 C0.476712155,21 -0.0204617505,20.45918 0.00065168429,20.1992055 Z" fill="#000000" fill-rule="nonzero"/>
                                    </svg>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3">{{ $stats['totalStudents'] }}</div>
                                <a href="/trainer/qualification_schedules" class="text-muted text-hover-primary font-weight-bold font-size-lg mt-1">Total Students</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="card card-custom gutter-b" style="height: 150px">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-warning">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                        <path d="M12,2 C13.1045695,2 14,2.8954305 14,4 L14,8 L16,8 C17.1045695,8 18,8.8954305 18,10 L18,20 C18,21.1045695 17.1045695,22 16,22 L8,22 C6.8954305,22 6,21.1045695 6,20 L6,10 C6,8.8954305 6.8954305,8 8,8 L10,8 L10,4 C10,2.8954305 10.8954305,2 12,2 Z" fill="#000000"/>
                                    </svg>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3">{{ $stats['avgPerformance'] }}</div>
                                <a href="#" class="text-muted text-hover-primary font-weight-bold font-size-lg mt-1">Average Grade</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="card card-custom gutter-b" style="height: 150px">
                            <div class="card-body">
                                <span class="svg-icon svg-icon-3x svg-icon-info">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                        <path d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M13,16 L11,16 L11,10 L13,10 L13,16 Z M12,8.5 C11.1715729,8.5 10.5,7.8284271 10.5,7 C10.5,6.1715729 11.1715729,5.5 12,5.5 C12.8284271,5.5 13.5,6.1715729 13.5,7 C13.5,7.8284271 12.8284271,8.5 12,8.5 Z" fill="#000000"/>
                                    </svg>
                                </span>
                                <div class="text-dark font-weight-bolder font-size-h2 mt-3">{{ $stats['passRate'] }}%</div>
                                <a href="#" class="text-muted text-hover-primary font-weight-bold font-size-lg mt-1">Pass Rate</a>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Current Training Schedules Overview -->
                @if($currentSchedules && $currentSchedules->count() > 0)
                <div class="row">
                    <div class="col-md-8">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Current Training Schedules</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Active schedules for current semester</span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="/trainer/qualification_schedules" class="btn btn-light-primary font-weight-bolder btn-sm">View All</a>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <div class="table-responsive">
                                    <table class="table table-borderless table-vertical-center">
                                        <thead>
                                            <tr>
                                                <th class="pl-0 border-0">Qualification</th>
                                                <th class="border-0">Students</th>
                                                <th class="border-0">Assessment Date</th>
                                                <th class="border-0">Status</th>
                                                <th class="pr-0 border-0">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($currentSchedules as $schedule)
                                            <tr>
                                                <td class="pl-0">
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-0">
                                                            <a href="/trainer/schedules/qualification/{{ $schedule->trainqualID }}" class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">{{ $schedule->qual_code }}</a>
                                                            <div class="text-muted font-weight-bold">{{ Str::limit($schedule->qual_description, 50) }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ $schedule->enrolled_count }}</span>
                                                    <span class="text-muted font-weight-bold">Enrolled</span>
                                                </td>
                                                <td>
                                                    <span class="text-dark-75 font-weight-bolder d-block font-size-lg">{{ date('M d, Y', strtotime($schedule->date_assessment)) }}</span>
                                                </td>
                                                <td>
                                                    <span class="label label-lg font-weight-bold label-light-success label-inline">Ongoing</span>
                                                </td>
                                                <td class="pr-0">
                                                    <a href="/trainer/schedules/qualification/{{ $schedule->trainqualID }}" class="btn btn-icon btn-light btn-hover-primary btn-sm">
                                                        <span class="svg-icon svg-icon-md svg-icon-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                                                <path d="M22,12c0,5.421-4.579,10-10,10s-10-4.579-10-10s4.579-10,10-10S22,6.579,22,12z M12,13c-0.552,0-1-0.448-1-1s0.448-1,1-1 s1,0.448,1,1S12.552,13,12,13z"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activities -->
                    <div class="col-md-4">
                        <div class="card card-custom card-stretch gutter-b">
                            <div class="card-header align-items-center border-0 mt-4">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="font-weight-bolder text-dark">Recent Activities</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">Latest grade updates</span>
                                </h3>
                            </div>
                            <div class="card-body pt-4">
                                @if($recentActivities->count() > 0)
                                    @foreach($recentActivities->take(5) as $activity)
                                    <div class="d-flex align-items-center bg-light-success rounded p-3 mb-3">
                                        <span class="svg-icon svg-icon-success mr-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                                <path d="M12,2 C17.5228475,2 22,6.4771525 22,12 C22,17.5228475 17.5228475,22 12,22 C6.4771525,22 2,17.5228475 2,12 C2,6.4771525 6.4771525,2 12,2 Z M15.5355339,8.46446609 L10,14 L8.46446609,12.4644661 C8.07394161,12.0739416 7.44077736,12.0739416 7.05025253,12.4644661 C6.65972771,12.8549906 6.65972771,13.4881549 7.05025253,13.8786794 L9.29289322,16.1213203 C9.68341751,16.5118446 10.3165818,16.5118446 10.7071061,16.1213203 L16.9497475,9.87867966 C17.3402718,9.48815538 17.3402718,8.85499116 16.9497475,8.46446609 C16.5592232,8.07394161 15.9260584,8.07394161 15.5355339,8.46446609 Z" fill="#000000"/>
                                            </svg>
                                        </span>
                                        <div class="d-flex flex-column flex-grow-1">
                                            <div class="text-dark-75 font-weight-bolder font-size-sm">{{ $activity->fname }} {{ $activity->lname }}</div>
                                            <div class="text-muted font-weight-bold font-size-xs">Grade: {{ $activity->grades }}</div>
                                            <div class="text-muted font-weight-bold font-size-xs">{{ $activity->updated_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                    @endforeach
                                @else
                                    <div class="text-center">
                                        <div class="text-muted">No recent activities</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Trainer Credentials Sections -->

                <!-- TMC List -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-custom gutter-b">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Trainers Methodology Certificate (TMC)</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">{{ number_format(count($trainertmc)) }} Certificates</span>
                                </h3>
                            </div>
                            <div class="card-body pt-0">
                                @if(count($trainertmc) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-vertical-center">
                                            <thead>
                                                <tr class="text-left">
                                                    <th class="pl-0 border-0 font-weight-bold text-muted text-uppercase">Certificate No.</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Level</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Issued On</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Valid Until</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($trainertmc as $tmc)
                                                <tr>
                                                    <td class="pl-0 py-3">
                                                        <span class="text-dark-75 font-weight-bolder font-size-lg">{{ $tmc->certificate_no ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-lg">{{ $tmc->level ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-lg">{{ isset($tmc->issued_on) ? date('M d, Y', strtotime($tmc->issued_on)) : 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-lg">{{ isset($tmc->valid_until) ? date('M d, Y', strtotime($tmc->valid_until)) : 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        @if($tmc->ta_status == '1')
                                                            <span class="label label-lg font-weight-bold label-light-success label-inline">Active</span>
                                                        @else
                                                            <span class="label label-lg font-weight-bold label-light-danger label-inline">Inactive</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">No TMC certificates found</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Qualifications List -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-custom gutter-b">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Trainer Qualifications</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">{{ number_format(count($trainerqualification)) }} Qualifications</span>
                                </h3>
                            </div>
                            <div class="card-body pt-0">
                                @if(count($trainerqualification) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-vertical-center">
                                            <thead>
                                                <tr class="text-left">
                                                    <th class="pl-0 border-0 font-weight-bold text-muted text-uppercase">Code</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Description</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Area</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">NC Level</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Date Started</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Date Finished</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">School Year</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($trainerqualification as $qual)
                                                <tr>
                                                    <td class="pl-0 py-3">
                                                        <span class="text-dark-75 font-weight-bolder font-size-lg">{{ $qual->qual_code ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <div class="text-dark-75 font-weight-bold font-size-sm">{{ $qual->qual_description ?? 'N/A' }}</div>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-sm">{{ $qual->area_conducted ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-lg">{{ $qual->nc_type ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-sm">{{ isset($qual->date_started) ? date('M d, Y', strtotime($qual->date_started)) : 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-sm">{{ isset($qual->date_finished) ? date('M d, Y', strtotime($qual->date_finished)) : 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-sm">{{ $qual->sy ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        @if($qual->tq_status == '1')
                                                            <span class="label label-lg font-weight-bold label-light-success label-inline">Active</span>
                                                        @else
                                                            <span class="label label-lg font-weight-bold label-light-danger label-inline">Inactive</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">No qualifications found</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- NTTC List -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-custom gutter-b">
                            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">National TVET Trainers Certificate (NTTC)</span>
                                    <span class="text-muted mt-1 font-weight-bold font-size-sm">{{ number_format(count($trainernttc)) }} Certificates</span>
                                </h3>
                            </div>
                            <div class="card-body pt-0">
                                @if(count($trainernttc) > 0)
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-vertical-center">
                                            <thead>
                                                <tr class="text-left">
                                                    <th class="pl-0 border-0 font-weight-bold text-muted text-uppercase">Code</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Description</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">NC Level</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Certificate No.</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Issued On</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Valid Until</th>
                                                    <th class="border-0 font-weight-bold text-muted text-uppercase">Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($trainernttc as $nttc)
                                                <tr>
                                                    <td class="pl-0 py-3">
                                                        <span class="text-dark-75 font-weight-bolder font-size-lg">{{ $nttc->qual_code ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <div class="text-dark-75 font-weight-bold font-size-sm">{{ $nttc->qual_description ?? 'N/A' }}</div>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-lg">{{ $nttc->nc_type ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bolder font-size-lg">{{ $nttc->certificate_no ?? 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-sm">{{ isset($nttc->issued_on) ? date('M d, Y', strtotime($nttc->issued_on)) : 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        <span class="text-dark-75 font-weight-bold font-size-sm">{{ isset($nttc->valid_until) ? date('M d, Y', strtotime($nttc->valid_until)) : 'N/A' }}</span>
                                                    </td>
                                                    <td class="py-3">
                                                        @if(isset($nttc->ta_status) && $nttc->ta_status == '1')
                                                            <span class="label label-lg font-weight-bold label-light-success label-inline">Active</span>
                                                        @else
                                                            <span class="label label-lg font-weight-bold label-light-danger label-inline">Inactive</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="text-center py-5">
                                        <div class="text-muted">No NTTC certificates found</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modals (removed for dashboard view) -->

            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->
</x-app-layout>

