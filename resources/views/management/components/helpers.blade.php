<div class="card-body">
    <div class="report-list">
        <div class="row">
            <div class="col-md-12">
                <a href="{{route('management.home')}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-solid fa-circle-question fa-xl text-primary"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Total Queue</span>
                                    <h5 class="mb-0">{{ $stat['totalClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="{{route('management.home')}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-regular fa-clock fa-xl text-primary"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Current Hour</span>
                                    <h5 class="mb-0">{{ $stat['totalClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

                <a href="{{route('management.home')}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-regular fa-face-meh-blank fa-xl text-primary"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Waiting</span>
                                    <h5 class="mb-0">{{ $stat['totalClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                                
                <a href="{{route('management.home')}}" class="click-to-go">

                    <div class="report-list-item rounded-2 mb-3">
                        <div class="d-flex align-items-start">
                            <div class="report-list-icon shadow-sm me-2">
                                <i class="fa-solid fa-school fa-xl text-primary"></i>
                            </div>
                            <div class="d-flex justify-content-between align-items-end w-100 flex-wrap gap-2">
                                <div class="d-flex flex-column">
                                    <span>Running</span>
                                    <h5 class="mb-0">{{ $stat['totalClasses'] }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                
            </div>
        </div>
    </div>
</div>