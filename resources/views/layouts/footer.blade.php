<div class="theme-settings card bg-gray-800 pt-2 collapse" id="theme-settings">
    <div class="card-body bg-gray-800 text-white pt-4">
        <button type="button" class="btn-close theme-settings-close text-white" aria-label="Close" data-bs-toggle="collapse" href="#theme-settings" role="button" aria-expanded="false" aria-controls="theme-settings"></button>
        {{--<a href="https://themesberg.com/product/laravel/volt-admin-dashboard-template" target="_blank"--}}
        <a href="/profile" class="btn btn-info d-inline-flex align-items-center justify-content-center mb-3 w-100">
            My Profile
            <i class="fa fa-user icon icon-xs ms-2" aria-hidden="true"></i>
            {{--<svg class="icon icon-xs ms-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M2 9.5A3.5 3.5 0 005.5 13H9v2.586l-1.293-1.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 15.586V13h2.5a4.5 4.5 0 10-.616-8.958 4.002 4.002 0 10-7.753 1.977A3.5 3.5 0 002 9.5zm9 3.5H9V8a1 1 0 012 0v5z" clip-rule="evenodd"></path>
            </svg>--}}
        </a>
    </div>
</div>
<div class="card theme-settings bg-gray-800 theme-settings-expand" id="theme-settings-expand">
    <div class="card-body bg-gray-800 text-white rounded-top p-3 py-2">
        <span class="fw-bold d-inline-flex align-items-center h6">
            <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                    d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z"
                    clip-rule="evenodd"></path>
            </svg>
            Settings
        </span>
    </div>
</div>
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
                <span class="text-gray-600">
                    Current User:
                </span>
                <a href="/profile" class="text-gray-200 shadow p-1">
                    {{auth()->user()->other_names ? auth()->user()->other_names . ' ' . auth()->user()->last_name : 'User Name'}}
                </a>
            </p>
            <p class="mb-0 text-center text-lg-start h6 text-white">
                <span class="text-gray-600 fw-normal">
                   © <span class="current-year"></span> {{env('ICTS_NAME')}}
                </span>
            </p>
        </div>
        {{--<div class="col-12 col-xl-4 mb-4 mb-md-0">
            <p class="mb-0 text-center text-lg-start h5 text-white">
                <span class="text-gray-600 fw-normal">
                   © <span class="current-year"></span> {{env('ICTS_NAME')}}
                </span>
            </p>
        </div>--}}
        <div class="col-12 col-xl-2 text-center text-lg-start">
            <!-- List -->
            <ul class="list-inline list-group-flush list-group-borderless text-md-end mb-0">
                <li class="list-inline-item px-0 px-sm-1 fw-bold">
                    <a href="#" style="font-size: 12px;">
                        <livewire:logout />
                    </a>
                </li>
            </ul>
        </div>
    </div>
</footer>
