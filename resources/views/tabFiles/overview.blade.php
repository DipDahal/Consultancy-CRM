<div class="row mt-3">
    <div class="tab-content">
        <div class="tab-pane show active" id="overview">
            <div class="row">
                <div class="col-3">
                    <div class="card">
                        <div class="card-header">
                            Status
                        </div>
                        <div class="card-body">
                            <div class="col bg-light rounded">
                                <p class="pt-2 ps-2">
                                    @if ($leadPersonalData->status === 0)
                                        New Lead
                                    @elseif($leadPersonalData->status === 1)
                                        Follow Up
                                    @elseif($leadPersonalData->status === 2)
                                        Clients
                                    @elseif($leadPersonalData->status === 3)
                                        Closed
                                    @endif
                                </p>
                                <div class="col lign-self-end pt-2 pb-2 ps-2 pe-2">

                                    <button class="btn btn-primary btn-sm">Follow UP</button>
                                    <button class="btn btn-success btn-sm">Assign User</button>

                                </div>
                            </div>
                            <div class="col mt-4 bg-light rounded">
                                <div class="d-flex justify-content-between align-items-center">
                                    <p class="pt-2 ps-2 ">
                                        Category
                                        <br><span><b> {{ $leadPersonalData->category }}</b></span>
                                    </p>
                                    @if ($leadPersonalData->category != '' || $leadPersonalData->category != null)
                                        <button class="btn btn-primary btn-sm mt-2 me-2">Edit</button>
                                    @else
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            Marketing Manager
                        </div>
                        <div class="card-body">

                            <p class="badge badge-primary badge-lg">
                                @if ($leadPersonalData->marketingManager != '' || $leadPersonalData->marketingManager != null)
                                    {{ $leadPersonalData->marketingManager }}
                                @else
                                    No Marketing Manager
                                @endif
                            </p>
                        </div>
                    </div>


                </div>
                <div class="col">
                    <div class="card">
                        <div class="card-body">

                            <div class="col">
                                @php
                                $id = '';
                            @endphp
                                <div class="experience-box">
                                    @foreach ($recent as $recent)
                                        <ul class="experience-list">
                                            <li>
                                                <div class="experience-user">
                                                    <div class="before-circle"></div>
                                                </div>
                                                <div class="experience-content">
                                                    <div class="timeline-item bg-white rounded ml-3 p-2 shadow mb-1">
                                                        <h2 class="h5 mb-0">{{ $recent->subject }}</h2><span class="small text-gray"><i class="fa fa-clock-o mr-1"></i>{{ date_format(date_create($recent->created_at), 'd,M Y') }}</span>
                                                        <p class="text-small mt-2 font-weight-light">{{ $recent->Description }}</p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                        @php
                                        $id = $recent->id;
                                    @endphp
                                    @endforeach
                                </div>
                                <div class="text-center mt-2">
                                    <button class="btn btn-success" id="loadbtn"
                                        value="{{ $id }}"
                                        onclick="load($(this).val())">Load More</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
<script>
    function load(id){
            let data = new FormData();
            data.append('_token', '{{ csrf_token() }}');
            data.append('id',id);
            let xhr = new XMLHttpRequest();
            xhr.open('POST','/application/loadActivity',true);
            xhr.getResponseHeader('content-type', 'application/x-www-form-urlencoded');
            xhr.onload = function(){
                if(this.status == 200){
                    let obj = JSON.parse(this.responseText);
                    let message = "";
                    obj.forEach((e) => {
                        message += `  <li class="timeline-item bg-white rounded ml-3 p-4 shadow">
                                                            <div class="timeline-arrow"></div>
                                                            <h2 class="h5 mb-0">${e.subject}</h2><span class="small text-gray"><i class="fa fa-clock-o mr-1"></i></span>
                                                            <p class="text-small mt-2 font-weight-light">${e.Description}</p>
                                                        </li>`;
                                                        $('#loadbtn').val(e.id);
                    });

                    $('.timeline').append(message);
                }
                else{
                    console.log('failed');
                }
            }
            xhr.send(data);
        }
</script>
