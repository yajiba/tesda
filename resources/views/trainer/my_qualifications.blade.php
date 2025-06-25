<x-app-layout>
    <!--begin::Content-->
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <!--begin::Subheader-->
        <x-pages.sub-header :pagetitle="'My Qualifications - ' . $trainerName" />
        <!--end::Subheader-->

        <div class="d-flex flex-column-fluid">
            <!--begin::Container-->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <!--begin::Card-->
                        <div class="card card-custom">
                            <div class="card-header">
                                <div class="card-title">
                                    <span class="card-icon">
                                        <i class="fas fa-certificate text-primary"></i>
                                    </span>
                                    <h3 class="card-label">My Qualifications & Credentials</h3>
                                </div>
                            </div>
                    <div class="card-body">
                        <!-- TMC Credentials -->
                        <div class="row mb-10">
                            <div class="col-12">
                                <h4 class="text-dark font-weight-bold mb-5">Training Methodology Course (TMC)</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Certificate No.</th>
                                                <th>Issued On</th>
                                                <th>Valid Until</th>
                                                <th>Level</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(count($trainertmc) > 0)
                                                @foreach($trainertmc as $tmc)
                                                <tr>
                                                    <td class="font-weight-bold">{{ $tmc->certificate_no ?? 'N/A' }}</td>
                                                    <td>{{ isset($tmc->issued_on) && $tmc->issued_on ? date('M d, Y', strtotime($tmc->issued_on)) : 'N/A' }}</td>
                                                    <td>{{ isset($tmc->valid_until) && $tmc->valid_until ? date('M d, Y', strtotime($tmc->valid_until)) : 'N/A' }}</td>
                                                    <td>{{ $tmc->level ?? 'N/A' }}</td>
                                                    <td>
                                                        @if($tmc->ta_status == 1)
                                                            <span class="label label-lg font-weight-bold label-light-success label-inline">Active</span>
                                                        @else
                                                            <span class="label label-lg font-weight-bold label-light-danger label-inline">Inactive</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">No TMC credentials found</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Educational Qualifications -->
                        <div class="row mb-10">
                            <div class="col-12">
                                <h4 class="text-dark font-weight-bold mb-5">Educational Qualifications</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Qualification Code</th>
                                                <th>Description</th>
                                                <th>Date Started</th>
                                                <th>Date Finished</th>
                                                <th>School Year</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(count($trainerqualification) > 0)
                                                @foreach($trainerqualification as $qual)
                                                <tr>
                                                    <td class="font-weight-bold text-primary">{{ $qual->qual_code }}</td>
                                                    <td>{{ $qual->qual_description }}</td>
                                                    <td>{{ isset($qual->date_started) && $qual->date_started ? date('M d, Y', strtotime($qual->date_started)) : 'N/A' }}</td>
                                                    <td>{{ isset($qual->date_finished) && $qual->date_finished ? date('M d, Y', strtotime($qual->date_finished)) : 'N/A' }}</td>
                                                    <td>{{ $qual->sy ?? 'N/A' }}</td>
                                                    <td>
                                                        @if($qual->tq_status == 1)
                                                            <span class="label label-lg font-weight-bold label-light-success label-inline">Active</span>
                                                        @else
                                                            <span class="label label-lg font-weight-bold label-light-danger label-inline">Inactive</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No educational qualifications found</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- NTTC Credentials -->
                        <div class="row">
                            <div class="col-12">
                                <h4 class="text-dark font-weight-bold mb-5">National Training & Teaching Certificate (NTTC)</h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Qualification Code</th>
                                                <th>Description</th>
                                                <th>Certificate No.</th>
                                                <th>Issued On</th>
                                                <th>Valid Until</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(count($trainernttc) > 0)
                                                @foreach($trainernttc as $nttc)
                                                <tr>
                                                    <td class="font-weight-bold text-primary">{{ $nttc->qual_code }}</td>
                                                    <td>{{ $nttc->qual_description }}</td>
                                                    <td class="font-weight-bold">{{ $nttc->certificate_no ?? 'N/A' }}</td>
                                                    <td>{{ isset($nttc->issued_on) && $nttc->issued_on ? date('M d, Y', strtotime($nttc->issued_on)) : 'N/A' }}</td>
                                                    <td>{{ isset($nttc->valid_until) && $nttc->valid_until ? date('M d, Y', strtotime($nttc->valid_until)) : 'N/A' }}</td>
                                                    <td>
                                                        @if($nttc->ta_status == 1)
                                                            <span class="label label-lg font-weight-bold label-light-success label-inline">Active</span>
                                                        @else
                                                            <span class="label label-lg font-weight-bold label-light-danger label-inline">Inactive</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">No NTTC credentials found</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                        <!--end::Card-->
                    </div>
                </div>
            </div>
            <!--end::Container-->
        </div>
    </div>
    <!--end::Content-->
</x-app-layout>
