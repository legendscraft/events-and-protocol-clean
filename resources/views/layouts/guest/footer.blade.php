<footer class="bg-white rounded shadow p-5 mb-4 mt-4 footer-custom" style="margin-left: 15px;">
    <div class="row">
        <div class="col-12 col-xl-10 mb-4 mb-md-0">
            <p class="mb-0 text-center text-lg-start h6">
                <a class="text-gray-600" href="/dashboard">
                    {{env('APP_NAME')}}:
                </a>
                <a href="/dashboard" class="text-gray-600">
                    {{env('TAG_LINE')}}
                </a>
            </p>
            <p class="mb-0 text-center text-lg-start h6 text-white">
                <span class="text-gray-600 fw-normal">
                   © <span class="current-year"></span> {{env('ICTS_NAME')}}
                </span>
            </p>
        </div>
        <div class="col-12 col-xl-2 text-center text-lg-start">
            <!-- List -->
            <ul class="list-inline list-group-flush list-group-borderless text-md-end mb-0">
                <li class="list-inline-item px-0 px-sm-1 fw-bold">
                    <a href="#" style="font-size: 12px;">
                        
                    </a>
                </li>
            </ul>
        </div>
    </div>
</footer>
