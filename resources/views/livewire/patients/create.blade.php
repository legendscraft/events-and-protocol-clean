<title>{{env('APP_NAME')}} - Create Patient</title>
<div>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">

    </div>
    <div class="row">
        <div class="col-12 col-xl-12">
            {{--@if($showSavedAlert)
                <div class="alert alert-success" role="alert">
                    Saved!
                </div>
            @endif--}}
            <div class="card card-body border-0 shadow mb-4">
                <h2 class="h5 mb-4 fw-bolder">Part A: Demographic Information</h2>
                <form wire:submit.prevent="save" action="#" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="first_name">Interview Date</label>
                                <input wire:model="interview_date" class="form-control" id="interview_date" type="date"
                                       placeholder="DD/MM/YYYY" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gender">Gender</label>
                            <select wire:model="user.gender" class="form-select mb-0" id="gender"
                                    aria-label="Gender select example">
                                <option selected>Choose...</option>
                                <option value="Female">Female</option>
                                <option value="Male">Male</option>
                                <option value="Other">Other</option>
                            </select>
                            @error('user.gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div>
                                <label for="first_name">Age</label>
                                <input wire:model="user.first_name" class="form-control" id="first_name" type="number" min="10"
                                       placeholder="Enter age" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gender">Marital Status</label>
                            <select wire:model="user.gender" class="form-select mb-0" id="gender"
                                    aria-label="Gender select example">
                                <option selected>Choose...</option>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Widowed">Widowed</option>
                                <option value="Divorced">Divorced</option>
                                <option value="Separated">Separated</option>
                            </select>
                            @error('user.gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="email">Occupation</label>
                                <input wire:model="user.email" class="form-control" id="email" type="text"
                                       placeholder="Enter Occupation">
                            </div>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gender">Education Level</label>
                            <select wire:model="user.gender" class="form-select mb-0" id="gender"
                                    aria-label="Gender select example">
                                <option selected>Choose...</option>
                                <option value="Primary">Primary</option>
                                <option value="Secondary">Secondary</option>
                                <option value="College">College/University</option>
                                <option value="None">None</option>
                            </select>
                            @error('user.gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <label for="gender">Do you have a family history of TMD?</label>
                            <select wire:model="user.gender" class="form-select mb-0" id="gender"
                                    aria-label="Gender select example">
                                <option selected>Choose...</option>
                                <option value="Primary">YES</option>
                                <option value="Secondary">NO</option>
                            </select>
                            @error('user.gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div role="separator" class="dropdown-divider my-1"></div>
                    <h2 class="h5 mb-4 fw-bolder">Part B: Symptoms Questionnaire</h2>
                    <div class="row align-items-center">
                        <div class="col-md-6 mb-3">
                            <label for="gender">How often do you experience pain in your jaw area?</label>
                            <select wire:model="user.gender" class="form-select mb-0" id="gender"
                                    aria-label="Gender select example">
                                <option selected>Choose...</option>
                                <option value="Primary">No</option>
                                <option value="Secondary">Rarely</option>
                                <option value="College">Occasionally</option>
                                <option value="None">Frequently</option>
                                <option value="None">Constantly</option>
                            </select>
                            @error('user.gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        {{--<div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="email">Occupation</label>
                                <input wire:model="user.email" class="form-control" id="email" type="text"
                                       placeholder="Enter Occupation">
                            </div>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>--}}
                    </div>
                    <div class="row align-items-center">
                        <div class="col-md-12 mb-3 d-inline-block">
                            <span class="mb-3">How severe is the pain?</span>
                            <div class="row align-items-center mt-3">
                                <div class="col-md-3">
                                    <div class="form-check">
                                        <input class="form-check-input" wire:model="selected_role" type="radio" name="exampleRadios" id="rolesRadios" value="0">
                                        <label class="form-check-label" for="rolesRadios">
                                            <img class="me-2" src="/assets/img/pain/pa-1.jpg" height="80" width="80" alt="Themesberg Logo">
                                            <span class="fw-bolder">0</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" wire:model="selected_role" type="radio" name="exampleRadios" id="rolesRadios" value="1">
                                        <label class="form-check-label" for="rolesRadios">
                                            <img class="me-2" src="/assets/img/pain/pa-2.jpg" height="80" width="80" alt="Themesberg Logo">
                                            <span class="fw-bolder">2</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" wire:model="selected_role" type="radio" name="exampleRadios" id="rolesRadios" value="2">
                                        <label class="form-check-label" for="rolesRadios">
                                            <img class="me-2" src="/assets/img/pain/pa-3.jpg" height="80" width="80" alt="Themesberg Logo">
                                            <span class="fw-bolder">4</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" wire:model="selected_role" type="radio" name="exampleRadios" id="rolesRadios" value="3">
                                        <label class="form-check-label" for="rolesRadios">
                                            <img class="me-2" src="/assets/img/pain/pa-4.jpg" height="80" width="80" alt="Themesberg Logo">
                                            <span class="fw-bolder">6</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" wire:model="selected_role" type="radio" name="exampleRadios" id="rolesRadios" value="4">
                                        <label class="form-check-label" for="rolesRadios">
                                            <img class="me-2" src="/assets/img/pain/pa-5.jpg" height="80" width="80" alt="Themesberg Logo">
                                            <span class="fw-bolder">8</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" wire:model="selected_role" type="radio" name="exampleRadios" id="rolesRadios" value="5">
                                        <label class="form-check-label" for="rolesRadios">
                                            <img class="me-2" src="/assets/img/pain/pa-6.jpg" height="80" width="80" alt="Themesberg Logo">
                                            <span class="fw-bolder">10</span>
                                        </label>
                                    </div>
                                </div>
                                @error('user.gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-secondary mt-2 animate-up-2 btn-block">Save All</button>
                    </div>
                </form>
                {{--@if($showDemoNotification)
                    <div class="alert alert-info mt-2" role="alert">
                        You cannot do that in the demo version.
                    </div>
                @endif--}}
            </div>
            <button type="button" class="btn btn-info mt-2 animate-up-2 btn-block">Next</button>
        </div>
    </div>
</div>
