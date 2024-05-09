<div class="card-body collapse">
    <div class="report-list">
        <div class="row">
            <div class="col-md-6">

                <a href="home?trial=0{{$filter}}" class="click-to-go">
                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-solid fa-network-wired fa-xl text-primary"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Trials</span>
                                    <h5 class="mb-0">{{ $stat['totalTrial'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="home?trial=6{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-user fa-xl text-warning"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Student Cancel</span>
                                    <h5 class="mb-0">{{ $stat['sCancelTrial'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?trial=5{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-user fa-xl text-warning"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Teacher Cancel</span>
                                    <h5 class="mb-0">{{ $stat['tCancelTrial'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>


                <a href="home?trial=7{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-user fa-xl text-warning"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Admin Cancel</span>
                                    <h5 class="mb-0">{{ $stat['aCancelTrial'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>


            </div>
            <div class="col-md-6">

                <a href="home?trial=8{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-circle-check fa-xl text-success"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Attended</span>
                                    <h5 class="mb-0">{{ $stat['attendTrial'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?trial=1{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-solid fa-question fa-xl text-dark"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Pending</span>
                                    <h5 class="mb-0">{{ $stat['pendingTrial'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?trial=4{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-user fa-xl text-danger"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Student Absent</span>
                                    <h5 class="mb-0">{{ $stat['sAbsentTrial'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="home?trial=3{{$filter}}" class="click-to-go">

                    <div class="report-list-item rounded-2">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2"><i
                                    class="fa-regular fa-user fa-xl text-danger"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Teacher Absent</span>
                                    <h5 class="mb-0">{{ $stat['tAbsentTrial'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
