<div class="card-body collapse">
    <div class="report-list">
        <div class="row">
            <div class="col-md-12">
                @if (!$isfilter)
                    <a href="home?helper=1" class="click-to-go">

                        <div class="report-list-item rounded-2 mb-3">
                            <div class="d-flex align-items-start">
                                <a href="home?helper=1" class="click-to-go">
                                    <div class="report-list-icon shadow-sm me-2">
                                        <i class="fa-regular fa-clock fa-xl text-primary"></i>
                                    </div>
                                </a>
                                {{-- <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-solid fa-circle-question fa-xl text-primary"></i>
                                </div> --}}
                                <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                    <div class="d-flex flex-column">
                                        <a href="home?helper=1" class="click-to-go">
                                            <span>Last Session</span>
                                        </a>
                                        <div class="d-flex">
                                            <div>
                                                <h5 class="mb-0" id="lastTodaySessions"><span
                                                        style="width: 10px;height:10px"
                                                        class="spinner-border loader-sm"></span></h5>
                                            </div>
                                            <div class="ms-2 text-primary lastTodaySessions"
                                                style="font-size: 12px;cursor: pointer;">
                                                <i class="fa-solid fa-rotate-right"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>


                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <a href="home?helper=2" class="click-to-go">
                                <div class="report-list-icon shadow-sm me-2">
                                    <i class="fa-regular fa-clock fa-xl text-primary"></i>
                                </div>
                            </a>

                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <a href="home?helper=2" class="click-to-go">
                                        <span>Current Hour</span>
                                    </a>

                                    <div class="d-flex">
                                        <div>
                                            <h5 class="mb-0" id="currentHoursSessions">0</h5>
                                        </div>
                                        <div class="ms-2 text-primary currentHoursSessions"
                                            style="font-size: 12px;cursor: pointer;">
                                            <i class="fa-solid fa-rotate-right"></i>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif


                <div class="report-list-item rounded-2 mb-3">
                    <div class="d-flex align-items-start">
                        <a href="home?status=2{{$filter}}" class="click-to-go">
                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-regular fa-face-meh-blank fa-xl text-primary"></i>
                            </div>
                        </a>
                        <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                            <div class="d-flex flex-column">
                                <a href="home?status=2{{$filter}}" class="click-to-go">
                                    <span>Waiting</span>
                                </a>
                                <div class="d-flex">
                                    <div>
                                        <h5 class="mb-0" id="waitingClassesSessions">{{ $stat['waitingClasses'] }}
                                        </h5>
                                    </div>
                                    <div class="ms-2 text-primary waitingClassesSessions"
                                        style="font-size: 12px;cursor: pointer;">
                                        <i class="fa-solid fa-rotate-right"></i>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>


                <div class="report-list-item rounded-2 mb-3">
                    <div class="d-flex align-items-start">
                        <a href="home?status=10{{$filter}}" class="click-to-go">

                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-solid fa-school fa-xl text-primary"></i>
                            </div>
                        </a>
                        <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                            <div class="d-flex flex-column">
                                <a href="home?status=10{{$filter}}" class="click-to-go">
                                    <span>Running</span>
                                </a>
                                <div class="d-flex">
                                    <div>
                                        <h5 class="mb-0" id="runningClassesSessions">{{ $stat['runningClasses'] }}
                                        </h5>

                                    </div>
                                    <div class="ms-2 text-primary runningClassesSessions"
                                        style="font-size: 12px;cursor: pointer;">
                                        <i class="fa-solid fa-rotate-right"></i>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
