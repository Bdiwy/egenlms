<div class="card-body collapse" >
    <div class="report-list">
        <div class="row">
            <div class="col-md-4">

                <a href="{{ route('management.home', $filter) }}" class="click-to-go">
                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-solid fa-network-wired fa-xl text-primary"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Total Classes</span>
                                    <h5 class="mb-0">{{ $stat['totalClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?status=6{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-user fa-xl text-warning"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Student Cancel</span>
                                    <h5 class="mb-0">{{ $stat['sCancelClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?status=5{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-user fa-xl text-warning"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Teacher Cancel</span>
                                    <h5 class="mb-0">{{ $stat['tCancelClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?status=7{{$filter}}" class="click-to-go">
                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-user fa-xl text-warning"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Admin Cancel</span>
                                    <h5 class="mb-0">{{ $stat['aCancelClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="home?status=8{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-circle-check fa-xl text-success"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Attended</span>
                                    <h5 class="mb-0">{{ $stat['attendClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?status=4{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-regular fa-user fa-xl text-danger"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Student Absent</span>
                                    <h5 class="mb-0">{{ $stat['sAbsentClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?status=3{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-user fa-xl text-danger"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Teacher Absent</span>
                                    <h5 class="mb-0">{{ $stat['tAbsentClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?status=12{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-solid fa-network-wired fa-xl text-danger"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Unpaid class</span>
                                    <h5 class="mb-0">{{ $stat['unpaidClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

            </div>
            <div class="col-md-4">
                <a href="home?status=1{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-solid fa-question fa-xl text-dark"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Pending</span>
                                    <h5 class="mb-0">{{ $stat['pendingClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="home?status=9{{$filter}}" class="click-to-go">
                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-solid fa-clock-rotate-left fa-xl text-dark"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Rescheduled To</span>
                                    <h5 class="mb-0">{{ $stat['reschedualClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="home?status=11{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3 ">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-solid fa-thumbs-up fa-xl text-success"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Make-up</span>
                                    <h5 class="mb-0">{{ $stat['makupClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                @if (!$isfilter)
                    <a href="home?status=0" class="click-to-go">

                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-rotate-left fa-xl text-success"></i>

                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Returned Today</span>
                                        <h5 class="mb-0" id="returnedTodayClasses">0</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endif

            </div>
        </div>
    </div>
</div>
