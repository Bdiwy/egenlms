<div class="card-body">
            <div class="report-list">
                <div class="row">
                    <div class="col-md-4">
                        
                        <a href="{{route('management.home.trial')}}" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-sitemap fa-xl text-success"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Trials</span>
                                        <h5 class="mb-0">{{$stat['totalTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="home-trial?trial=6" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Cancel</span>
                                        <h5 class="mb-0">{{$stat['sCancelTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="home-trial?trial=4" class="click-to-go">

                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl text-danger"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Student Absent</span>
                                        <h5 class="mb-0">{{$stat['sAbsentTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        
                        <a href="home-trial?trial=8" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-circle-check fa-xl text-success"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Attended</span>
                                        <h5 class="mb-0">{{$stat['attendTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="home-trial?trial=8" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-circle-check fa-xl text-success"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Pending</span>
                                        <h5 class="mb-0">{{$stat['pendingTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="home-trial?trial=5" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Cancel</span>
                                        <h5 class="mb-0">{{$stat['tCancelTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="home-trial?trial=3" class="click-to-go">

                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl text-danger"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Teacher Absent</span>
                                        <h5 class="mb-0">{{$stat['tAbsentTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-md-4">
                        
                        <a href="home-trial?trial=2" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i
                                        class="fa-solid fa-arrow-rotate-right fa-xl text-secondary"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Remaining</span>
                                        <h5 class="mb-0">{{$stat['waitingTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="home-trial?trial=7" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-regular fa-user fa-xl text-warning"></i>
                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Admin Cancel</span>
                                        <h5 class="mb-0">{{$stat['aCancelTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                        <a href="home-trial?trial=9" class="click-to-go">

                        <div class="report-list-item rounded-2">
                            <div class="d-flex align-items-start">
                                <div class="report-list-icon shadow-sm me-2"><i class="fa-solid fa-rotate-left fa-xl text-success"></i>

                                </div>
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <span>Returned Today</span>
                                        <h5 class="mb-0">{{$stat['reschedualTrial']}}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>