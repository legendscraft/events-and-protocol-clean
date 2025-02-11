<main class="login-main-custom" style="height:100vh">
    <title>{{env('APP_NAME')}} - Sign In page</title>
    <!-- Section -->
    <section class="vh-lg-100 mt-7 mt-lg-0 bg-soft d-flex align-items-center">
        <div class="container">
            {{-- <p class="text-center"><a href="{{ route('dashboard') }}" class="text-gray-700"><i
                class="fas fa-angle-left me-2"></i> Back to homepage</a></p> --}}
            {{--<div wire:ignore.self class="row justify-content-center form-bg-image"
                data-background-lg="/assets/img/illustrations/bg-image-dentist-10.svg">--}}
            <div wire:ignore.self class="row justify-content-center form-bg-image">
                <div class="col-12 d-flex align-items-center justify-content-center">
                    <div class="bg-white shadow-lg border rounded border-white p-4 p-lg-5 w-100 fmxw-500 login-div-custom">
                        <div class="col-12 d-flex align-items-center justify-content-center mb-3">
                            <img class="rounded login-logo-custom" alt="Image placeholder" width="270" src="/assets/img/illustrations/University-Logo-New-Vertical-White.png">
                        </div>
                        <div class="text-center text-md-center mb-4 mt-md-0">
                            <h1 class="mb-2 h2 text-gray-700">{{env('APP_NAME')}}</h1>
                            <p class="mb-0 h6 login-header-text fw-bolder">{{env('TAG_LINE')}}</p>
                        </div>
                        @error('systemFeedback')
                        <div class="text-center text-md-center mb-4 mt-md-0 text-secondary">
                            <p>{{$message}}</p>
                        </div>
                        @enderror
                        <form wire:submit.prevent="login" action="#" class="mt-4" method="POST" autocomplete="off">
                            <!-- Form -->
                            <div class="form-group mb-4 text-gray-700">
                                <label for="email">Your Username</label>
                                <div class="input-group">
                                    <span class="input-group-text" id="basic-addon1">
                                        <i class="fas fa-user mx-1"></i>
                                    </span>
                                    <input wire:model="email" type="text" class="form-control"
                                        placeholder="E.g. jdoe" id="email" autofocus required>
                                </div>
                                @error('email') <div wire:key="form" class="invalid-feedback"> {{$message}} </div>
                                @enderror
                            </div>
                            <!-- End of Form -->
                            <div class="form-group">
                                <!-- Form -->
                                <div class="form-group mb-4 text-gray-700">
                                    <label for="password">Your Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text" id="basic-addon2"><svg
                                                class="icon icon-xs text-gray-600" fill="currentColor"
                                                viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd"
                                                    d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                                    clip-rule="evenodd"></path>
                                            </svg></span>
                                        <input wire:model.lazy="password" type="password" placeholder="Password"
                                            class="form-control" id="password" required>
                                    </div>
                                    @error('password') <div class="invalid-feedback"> {{ $message }} </div> @enderror
                                </div>
                                <!-- End of Form -->
                            </div>
                            <div class="d-grid">
                                {{--<button type="submit" class="btn btn-gray-800">Sign in</button>--}}
                                <button type="submit" class="btn fw-bolder text-white login-submit-btn">Sign in</button>
                            </div>
                        </form>
                        <div class="d-flex justify-content-between align-items-top mt-3">
                            <div>
                                <a href="/guest/view-calendar" class="custom-text-color fw-bolder">
                                    <i class="fas fa-calendar mx-1"></i>
                                    View Calendar
                                </a>
                            </div>
                            <div>
                                <a href="/guest/home" class="small text-right text-gray-500 fw-bolder">
                                    <i class="fa fa-pen" aria-hidden="true"></i>
                                    Register for an Event
                                </a>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center align-items-center mt-3">
                            <a href="{{ env('DATA_PRIVACY_POLICY_URL') }}" target="_blank">
                                <small class="fw-bold text-gray-500">
                                    Data Privacy policy
                                </small>
                            </a>
                            &nbsp;<small class="fw-bold text-gray-500">|</small>&nbsp;
                            <a href="{{ env('FORGOT_PASSWORD_STAFF_URL') }}" target="_blank">
                                <small class="fw-bold text-gray-500">
                                    Forgot password?
                                </small>
                            </a>
                            &nbsp;<small class="fw-bold text-gray-500">|</small>&nbsp;
                            <a href="{{ url('su-events-manual') }}" target="_blank">
                                <small class="fw-bold text-gray-500">
                                    Manual
                                </small>
                            </a>
                        </div>
                        <div class="d-flex justify-content-center align-items-center mt-3">
                            <a href="{{ env('ICT_SERVICES_URL') }}" target="_blank">
                                <span class="fw-bold text-gray-600">
                                    &copy; <?=date('Y');?> {{env('ICTS_NAME')}}
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
