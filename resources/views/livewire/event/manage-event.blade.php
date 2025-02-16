<div>
    <style>
        .table-responsive {
            overflow-x: auto;
        }

        .item-units {
            width: 150px;
        }
    </style>
    <title>{{env('APP_NAME')}} - Event Management</title>
    <div class="py-2">
        <nav aria-label="breadcrumb" class="d-none d-md-inline-block">
            <ol class="breadcrumb breadcrumb-dark breadcrumb-transparent">
                <li class="breadcrumb-item">
                    <a href="#">
                        <svg class="icon icon-xxs"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24"
                             xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                            </path>
                        </svg>
                    </a>
                </li>
                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">{{env('APP_NAME')}}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Event Management</li>
                {{--<li class="breadcrumb-item" aria-current="page">
                    <a href="#" class="btn btn-xs btn-success">
                        <span class="h6 text-white p-2">
                            <i class="fas fa-edit"></i> Edit
                        </span>
                    </a>
                </li>--}}
            </ol>
        </nav>
        <div>
            @if (session()->has('message'))
                <div class="alert {{session('alert-class')}}">
                    {{ session('message') }}
                </div>
            @endif
        </div>

        <h1 class="h4 text-gray-500">Finalize Your Event Booking Process</h1>
        <div class="row mb-2">
            <div class="col-11" style="margin:0 auto;">
                <div class="alert alert-warning alert-dismissible fade show m-0 flex-grow-1 d-flex align-items-center border border-warning border-2" role="alert" style="color: #8a6d3b;">
                    <p class="h6 text-gray-500 text-left">Hey there, <b>{{$eventCreatorName}} &#128522; </b><br/>
                        @if($venueRequiresApproval)
                            <span>You selected a venue that requires approval. <b>This means the venue approver MUST approve it before it can be used.</b></span><br/>
                        @endif
                        @if($facilitatorsSelected)
                            <span>Since your event requires facilitation, <b>each facilitator item that you will select MUST be approved by the respective facilitator.</b></span>
                        @endif
                    </p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
        <div role="separator" class="col-11 dropdown-divider border-3 border-danger" style="margin:0 auto;"></div>
    </div>

    <div class="row">
        <div class="col-11 rounded-1 shadow-lg pt-3 event-details-banner-custom" style="margin:0 auto;">
            <h1 class="h6 text-center event-details-banner-header-text-custom">The Event Details are as Below</h1>
            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
            <div class="col-lg-12 p-2" wire:ignore>
                <div class="row">
                    <div class="col-md-4 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Event Name: <span class="text-white">{{$eventDetail->title}}</span></p>
                            <p class="h6 text-warning">Event Purpose: <span class="text-white">{{$eventDetail->purpose}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-2 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Starts: <span class="text-white">{{date('jS M Y H:i A',strtotime($eventDetail->start))}}</span></p>
                            <p class="h6 text-warning">Ends: <span class="text-white">{{date('jS M Y H:i A',strtotime($eventDetail->end))}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-2 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Total Attendees: <span class="text-white">{{$eventDetail->no_of_attendees}}</span></p>
                            <p class="h6 text-warning">Has VIP?: <span class="text-white">@if($eventDetail->vip_present == 1) Yes @else No @endif</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-3 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Venue Type: <span class="text-white">{{$eventDetail->venue_type_name}}</span></p>
                            <p class="h6 text-warning">Venue: <span class="text-white">{{$eventDetail->venue_name.' ('.$eventDetail->venue_description.')'}}</span></p>
                        @endforeach
                    </div>
                </div>
                <div role="separator" class="dropdown-divider border-1 border-gray-400"></div>
                <div class="row">
                    <div class="col-md-4 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Requested By: <span class="text-white">{{$eventDetail->created_by}}</span></p>
                            <p class="h6 text-warning">Event Department: <span class="text-white">{{$eventDetail->dept_name}} - {{$eventDetail->dept_abbr}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-2 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Category: <span class="text-white">{{$eventDetail->event_category_name}}</span></p>
                            <p class="h6 text-warning">Subcategory: <span class="text-white">{{$eventDetail->event_sub_category_name}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-2 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Event Type: <span class="text-white">{{$eventDetail->event_type_name}}</span></p>
                            <p class="h6 text-warning">Venue Area: <span class="text-white">{{$eventDetail->venue_area_name}}</span></p>
                        @endforeach
                    </div>
                    <div class="col-md-3 m-1 shadow-lg p-1">
                        @foreach($eventDetails  as $eventDetail)
                            <p class="h6 text-warning">Deleted?: <span class="text-white font-weight-bolder">@if($eventDetail->active == 1) No @else Yes @endif</span></p>
                            <p class="h6 text-warning">Date Created: <span class="text-white">{{date('jS M Y H:i A',strtotime($eventDetail->created_at))}}</span></p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Conditional Registration Charges Card -->
    @if($hasRegistrationFees)
        <div class="row mt-3">
            <div class="col-11 rounded-1 shadow-lg pt-3 card" style="margin:0 auto;">
                <!-- Title and Divider -->
                <h1 class="h6 text-center text-gray-700">Event Registration Charges</h1>
                <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>

                <div class="card-header bg-gray-50">
                    <div class="col-lg-12 p-2">
                        <div class="row">
                            <!-- Header with Title -->
                            <div class="col-md-5 m-1 p-1">
                                <h4>Enter Registration Charges</h4>
                            </div>
                            @if($eventCategoryId == $blendedCategoryId)
                                <div class="col-md-4 m-1 p-1">
                                    <h4 class="small text-gray-700">To dismiss a category, please unselect it from the list below.</h4>
                                    <h4 class="small text-secondary">Please note this action is irreversible: dismiss with caution</h4>
                                </div>
                            @else
                                <div class="col-md-4 m-1 p-1">
                                    <h4 class="small text-gray-700">Please input the registration charges below.</h4>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Notification Alert -->
                    <div class="row mb-2" style="margin-left:10px; width:99%">
                        <div class="col-12 col-xl-12">
                            <div class="alert alert-warning alert-dismissible fade show m-0 flex-grow-1 d-flex align-items-center justify-content-center border border-warning border-2" role="alert" style="color: #8a6d3b;">
                        <span>
                            <strong>Please note: </strong>You are required to enter registration charges for your event.
                        </span>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        </div>
                    </div>
                    <form wire:submit.prevent="submitCharges">
                        <div class="col-lg-12 p-2">
                            <div class="row">
                                <!-- Event Category Select Field -->
                                <div class="col-md-3 m-1 p-1">
                                    <label>Event Category:</label>
                                    <select id="eventCategory" class="form-control" wire:model="eventCategoryId" disabled>
                                        @foreach($eventCategories as $category)
                                            <option value="{{ $category->id }}" {{ $category->id == $eventCategoryId ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Single Registration Charges Input for Non-Blended Events -->
                                @if($eventCategoryId != $blendedCategoryId)
                                    <div class="col-md-4 m-1 p-1">
                                        <div class="form-group">
                                            <label for="registrationCharges">Registration Charges (KSh)</label>
                                            <input type="number" class="form-control border-warning" id="registrationCharges" wire:model="registration_charges" placeholder="Enter Registration Charges (KSh)" min="1" required>
                                            @error('registration_charges')
                                            <span class="error">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                @endif

                                <!-- Additional Section for Blended Events -->
                                @if($eventCategoryId == $blendedCategoryId)
                                    <div class="col-md-6 m-1 p-1">
                                        <div class="row">
                                            <div class="col-md-8 w-80">
                                                <label class="text-gray-800">Select Categories</label>
                                                <div wire:ignore class="form-group">
                                                    <select class="form-control" id="selectedCategories" multiple>
                                                        @foreach($categories as $category)
                                                            @if($category->id != $blendedCategoryId)
                                                                <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCategories) ? 'selected' : '' }}>
                                                                    {{ str_replace(' Events', '', $category->name) }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    @error('selectedCategories')
                                                    <span class="error">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                @foreach($selectedCategories as $categoryId)
                                                    @if($categoryId != $blendedCategoryId)
                                                        <div class="form-group">
                                                            <label>{{ str_replace(' Events', '', $categories->find($categoryId)->name) }} Charge (KSh)</label>
                                                            <input type="number" class="form-control border-warning" wire:model="categoryCharges.{{ $categoryId }}" placeholder="Enter {{ str_replace(' Events', '', $categories->find($categoryId)->name) }} Charges (KSh)" min="1" required>
                                                            @error('categoryCharges.' . $categoryId)
                                                            <span class="error">{{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Submit Button -->
                                <div class="col-md-2 m-1 p-1">
                                    <div class="mb-3">
                                        <label class="text-gray-800">Submit: </label>
                                        <button type="submit" class="btn btn-gray-500">
                                            <i class="fa fa-money-bill-wave" aria-hidden="true"></i>
                                            Submit Charges
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Display Selected Charges for Blended Events -->
                    @if($eventCategoryId == $blendedCategoryId && !empty($selectedCategories))
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header bg-gray-50">
                                        <h4 class="h6 text-gray-700">Selected Charges</h4>
                                    </div>

                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="blended_category_charges" class="table table-centered table-nowrap mb-0 rounded table-hover">
                                                <thead>
                                                <tr>
                                                    <th class="border-0">Category</th>
                                                    <th class="border-0">Charge (KSh)</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($selectedCategories as $categoryId)
                                                    @if($categoryId != $blendedCategoryId)
                                                        <tr>
                                                            <td>{{ str_replace(' Events', '', $categories->find($categoryId)->name) }}</td>
                                                            <td class="formatted-number" data-number="{{ $categoryCharges[$categoryId] ?? 'N/A' }}">
                                                                {{ number_format((float) ($categoryCharges[$categoryId] ?? 0)) }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Display Charges for Non-Blended Events -->
                    @if($eventCategoryId != $blendedCategoryId && isset($registration_charges))
                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header bg-gray-50">
                                        <h4 class="h6 text-gray-700">Registration Charges</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table id="single_category_charges" class="table table-centered table-nowrap mb-0 rounded table-hover">
                                                <thead>
                                                <tr>
                                                    <th class="border-0">Category</th>
                                                    <th class="border-0">Charge (KSh)</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td>{{ $eventCategories->find($eventCategoryId)->name }}</td>
                                                    <td class="formatted-number" data-number="{{ $registration_charges }}">
                                                        {{ number_format((float) $registration_charges) }}
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(session()->has('success'))
                        <div class="col-md-12">
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    <!-- Begin update section for a request already in the approval workflow -->
    @if($isEventRequestBeingRevised)
    <div class="alert @if(!empty($eventRequestRevisionDetails)) alert-danger @else alert-info @endif alert-dismissible fade show row mt-3 col-11" role="alert" style="margin:0 auto;">
        @if(!empty($eventRequestRevisionDetails))
            <p class="h5 text-danger text-center">You are REQUIRED to EDIT this request.</p>
            <p class="h6 text-gray-500 text-center">Below are the details of the last action in the approval workflow</p>
            @foreach($eventRequestRevisionDetails as $eventRequestRevisionDetail)
                <p class="text-gray-500 text-center">
                    <span class="text-info">Sent for revision by: {{$eventRequestRevisionDetail["last_actioned_by"]}},
                    on: {{date('jS M Y H:i A',strtotime($eventRequestRevisionDetail["updated_at"]))}}</span>
                </p>
                <p class="h6 text-secondary text-center">Remove or update the rejected facilitator items (highlighted in red). This will resubmit the request for approval</p>
            @endforeach
        @else
            <p class="h5 text-gray-500 text-center">
                This request is currently in the approval workflow
            </p>
        @endif
    </div>
    @endif
    <!-- End update section for a request already in the approval workflow -->

    <div class="row mt-3">
        <div class="col-11 rounded-1 shadow-lg pt-3 card" style="margin:0 auto;">
            <h1 class="h6 text-center text-gray-700">Upload Your Guests List File Below</h1>
            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
            <div class="card-header bg-gray-50">
                <div class="col-lg-12 p-2">
                    <div class="row">
                        <div class="col-md-5 m-1 p-1">
                            <h4>Upload Guest List</h4>
                        </div>
                        <div class="col-md-4 m-1 p-1">
                            <button class="btn btn-gray-300" wire:click="downloadGuestListTemplate">
                                <i class="fa fa-download" aria-hidden="true"></i>
                                Download Guest List Template
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="col-lg-12 p-2">
                    <div class="row">
                        <div class="col-md-4 m-1 p-1">
                            <div class="mb-3">
                                <label for="file">Upload Document *</label>
                                <div>
                                    @if($fileName)
                                        @if(is_array($fileName))
                                            @foreach($fileName as $name)
                                                <span id="fileName" class="text-gray-700">{{ $name }}</span>
                                                @if($eventDetail->approved == 0)
                                                <button id="rm-btn" type="button" class="btn btn-link" data-bs-toggle="modal" onclick="confirmFileRemoval()">Remove</button>
                                                @endif
                                            @endforeach
                                        @else
                                            <span id="fileName" class="text-gray-700">{{ $fileName }}</span>
                                            @if($eventDetail->approved == 0)
                                            <button id="rm-btn" type="button" class="btn btn-link" data-bs-toggle="modal" onclick="confirmFileRemoval()">Remove</button>
                                            @endif
                                        @endif
                                    @else
                                        <input type="file" class="form-control" id="file" wire:model="file">
                                    @endif
                                </div>
                                @error('filePath') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-md-4 m-1 p-1">
                            <div class="mb-3">
                                <label for="comment" class="text-gray-800">Comment:</label>
                                <textarea wire:model="comment" class="form-control" id="comment" rows="1"></textarea>
                            </div>
                        </div>
                        <div class="col-md-2 m-1 p-1">
                            <div class="mb-3">
                                <label for="comment" class="text-gray-800">Upload:</label>
                                @if($eventDetail->approved == 0)
                                <button class="btn btn-gray-500" wire:click="uploadDocument">
                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                    Upload Document
                                </button>
                                @else
                                <button class="btn btn-gray-200">
                                    <i class="fa fa-upload" aria-hidden="true"></i>
                                    Upload Document
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="m-2">
                        @if (session()->has('message'))
                            <div class="alert alert-success {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                                {{ session('message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                    <div class="m-2">
                        @if (session()->has('update-message'))
                            <div class="alert alert-success {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                                {{ session('update-message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                    <div class="m-2">
                        @if (session()->has('auth-message'))
                            <div class="alert alert-danger {{ session('alert-class') }} alert-dismissible fade show" role="alert">
                                {{ session('auth-message') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>

                    @if(!empty($guests))
                    <div class="row mt-5">
                        <div class="table-responsive">
                            <h2 class="h5 text-center">Uploaded Guest List</h2>
                            <table id="guestTable" class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th>Last Name</th>
                                        <th>First Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Is VIP?</th>
                                        <th>ID/Passport No.</th>
                                        <th>Consent</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($guests as $guest)
                                        <tr>
                                            @if($editingGuestId === $guest['id'])
                                                <td>
                                                    <input type="text" wire:model.defer="editableGuest.last_name" class="form-control">
                                                    @error('editableGuest.last_name') <span class="text-danger">{{ $message }}</span> @enderror
                                                </td>
                                                <td>
                                                    <input type="text" wire:model.defer="editableGuest.first_name" class="form-control">
                                                    @error('editableGuest.first_name') <span class="text-danger">{{ $message }}</span> @enderror
                                                </td>
                                                <td>
                                                    <input type="text" wire:model.defer="editableGuest.phone" class="form-control">
                                                    @error('editableGuest.phone') <span class="text-danger">{{ $message }}</span> @enderror
                                                </td>
                                                <td>
                                                    <input type="email" wire:model.defer="editableGuest.email" class="form-control">
                                                    @error('editableGuest.email') <span class="text-danger">{{ $message }}</span> @enderror
                                                </td>
                                                <td>
                                                    <select wire:model.defer="editableGuest.is_vip" class="form-control">
                                                        <option value="0">No</option>
                                                        <option value="1">Yes</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" wire:model.defer="editableGuest.id_passport_no" class="form-control">
                                                    @error('editableGuest.id_passport_no') <span class="text-danger">{{ $message }}</span> @enderror
                                                </td>
                                                <td>
                                                    <select wire:model.defer="editableGuest.consent" class="form-control">
                                                        <option value="0">No</option>
                                                        <option value="1">Yes</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <button class="btn btn-success btn-sm" wire:click="updateGuest({{ $guest['id'] }})">Save</button>
                                                    <button class="btn btn-secondary btn-sm" wire:click="cancelEdit">Cancel</button>
                                                </td>
                                            @else
                                                <td>{{ $guest['last_name'] }}</td>
                                                <td>{{ $guest['first_name'] }}</td>
                                                <td>{{ $guest['phone'] }}</td>
                                                <td>{{ $guest['email'] }}</td>
                                                <td>{{ $guest['is_vip'] ? 'Yes' : 'No' }}</td>
                                                <td>{{ $guest['id_passport_no'] }}</td>
                                                <td>{{ $guest['consent'] ? 'Yes' : 'No' }}</td>
                                                <td>
                                                    @if($eventDetail->approved == 0)
                                                    <button class="btn btn-primary btn-sm" wire:click="editGuest({{ $guest['id'] }})">Edit</button>
                                                    @else
                                                    <button class="btn btn-success text-white btn-sm">Approved!</button>
                                                    @endif
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif



                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3" wire:ignore>
        <div class="col-11 rounded-1 shadow-lg pt-3 card" style="margin:0 auto;">
            <h1 class="h6 text-center text-gray-700">
                Add Your Event Facilitation Items Below
            </h1>
            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
            <div class="card-header">
                <div class="col-lg-12 p-2">
                    <div class="row">
                        <div class="col-md-4 m-1 p-1">
                            <h4 class="text-left">
                                Add Facilitator Items
                                <span>
                                <i class="fa fa-question-circle text-warning" id="about-event-facilitation" style="cursor:pointer" aria-hidden="true"></i>
                            </span>
                            </h4>
                        </div>
                        <div class="col-md-4 m-1 p-1">
                            <h4 class="small text-gray-700">Use the search bar to find additional items</h4>
                            <h4 class="small text-gray-700">Alternatively, you can use the Previous/Next buttons</h4>
                            <h4 class="small text-secondary">Click on an item to view its description</h4>
                        </div>
                        <div class="col-md-3 m-1 p-1 text-center">
                            <a href="#basketItems" class="btn btn-mb btn-gray-500 text-white" id="viewBasketBtn">
                                <i class="fa fa-shopping-basket" aria-hidden="true"></i>
                                View Basket
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table id="facilitator_items" class="table table-centered table-nowrap mb-0 rounded table-hover">
                        <thead>
                        <tr>
                            <th class="border-0 rounded-start">#</th>
                            <th class="border-0">Facilitator</th>
                            <th class="border-0">Item ID</th>
                            <th class="border-0">Item Name</th>
                            <th class="border-0">Charges (KSH)</th>
                            <th class="border-0">Units</th>
                            <th hidden>Description</th>
                            <th class="border-0">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php $count = 0; @endphp
                        @foreach($this->eventFacilitationDetails as $eventFacilitationDetail)
                            @if(is_object($eventFacilitationDetail)) {{-- Check if $eventFacilitationDetail is an object --}}
                            @if($eventFacilitationDetail->event_type_charged == $eventFacilitationDetail->event_type)
                                {{--@php
                                    $isRejected = $eventFacilitationDetail->rejected == 1;
                                @endphp--}}
                                <!-- Check if this item was actioned and if this request was sent back for editing -->
                                @php
                                    $statusOfItemActionAtApprovalStage = \App\Http\Livewire\Event\ManageEvent::checkIfItemWasActionedAtApprovalStage($eventUlid, $eventFacilitationDetail->item_id);
                                @endphp
                                {{--<tr class="--}}{{--{{ $eventFacilitationDetail->approved == 1 ? 'table-success' : '' }}--}}{{--">--}}
                                <!-- An action status of 1 implies accepted, 0 means rejected and 2 is for items that have not been actioned (or a new request) -->
                                <tr @if($statusOfItemActionAtApprovalStage == 1) style="background-color:#e7ffef;" @elseif($statusOfItemActionAtApprovalStage == 0) style="background-color:#ffe7e7;" @endif>
                                    <td>{{ ++$count }}</td>
                                    <td>
                                        {{ $eventFacilitationDetail->name }}<br/>
                                        <small class="text-gray-400">{{$eventFacilitationDetail->facilitator_description}}</small>
                                    </td>
                                    <td>{{ $eventFacilitationDetail->item_id }}</td>
                                    <td>
                                        <button class="btn btn-gray-100 border border-2 border-gray-200 shadow view-item-details-btn"
                                            {{--{{ $isRejected ? 'disabled' : '' }}--}}>
                                            {{ $eventFacilitationDetail->item_name }}
                                            <i class="fa fa-hand-pointer text-info" aria-hidden="true"></i>
                                            @if($eventFacilitationDetail->is_sharable)
                                                <br/><small class="text-success">Sharable</small>
                                            @endif
                                        </button>
                                    </td>
                                    <td>
                                        {{ number_format($eventFacilitationDetail->item_charge, 2) }}
                                    </td>

                                    @php
                                        $eventItemTotal = $this->eventItemTotals->where('item_id', $eventFacilitationDetail->item_id)->first();
                                    @endphp

                                    <td>
                                        <input class="form-control item-units" type="number" min="1"
                                               placeholder="{{ $eventItemTotal ? $eventItemTotal->units : '' }}"
                                            {{--{{ $eventFacilitationDetail->approved == 1 || $isRejected ? 'disabled' : '' }}--}}>
                                    </td>

                                    <td hidden>{{ $eventFacilitationDetail->item_description }}</td>
                                    <td>
                                        @if($statusOfItemActionAtApprovalStage == 1)
                                            <button class="btn btn-mb btn-success text-white" disabled="disabled">
                                                Approved!
                                                <br/><small class="text-gray-400">{{$eventFacilitationDetail->event_type_name}}</small>
                                            </button>
                                        @elseif($statusOfItemActionAtApprovalStage == 0)
                                            <button class="btn btn-mb btn-danger text-white add-item-btn">
                                                <i class="fa fa-pen" aria-hidden="true"></i>
                                                Update
                                                <br/><small class="text-gray-400">{{$eventFacilitationDetail->event_type_name}}</small>
                                            </button>
                                        @else
                                            <button class="btn btn-mb btn-info text-white add-item-btn">
                                                <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                Add
                                                <br/><small class="text-gray-400">{{$eventFacilitationDetail->event_type_name}}</small>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                            @endif
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div role="separator" class="dropdown-divider border border-1 border-info"></div>

                <h1 class="h5 text-center text-gray-700 mb-2 shadow pb-2 pt-2">
                    Facilitator Management
                </h1>
                <div class="row shadow border border-gray-300 rounded">
                    <div class="col-md-6 pb-2">
                        <h6 class="text-info text-center mt-2">Selected Facilitators</h6>
                        <table class="table table-hover">
                            <thead>
                                <th>Facilitator</th>
                                <th><span class="text-danger">Drop</span></th>
                            </thead>
                            <tbody>
                            @if($this->selectedFacilitators->count() > 0)
                                @foreach($this->selectedFacilitators as $selectedFacilitator)
                                    @if(is_object($selectedFacilitator))
                                        <tr>
                                            <td>
                                                {{$selectedFacilitator->name}}
                                                <span class="text-info"> - Added by: {{$selectedFacilitator->username}}</span>
                                            </td>
                                            <td>
                                                <button class="btn btn-danger btn-xs" onclick="updateFacilitator({{$selectedFacilitator->id}}, 0)">
                                                    <i class="fa fa-minus" aria-hidden="true"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-danger text-center mt-2">Available Facilitators</h6>
                        <table class="table table-hover">
                            <thead>
                                <th>Facilitator</th>
                                <th><span class="text-success">Add</span></th>
                            </thead>
                            <tbody>
                            @if($this->availableFacilitators->count() > 0)
                                @foreach($this->availableFacilitators as $availableFacilitator)

                                    <tr>
                                        <td>{{$availableFacilitator->name}}</td>
                                        <td>
                                            <button class="btn btn-success btn-xs text-white" onclick="updateFacilitator({{$availableFacilitator->id}}, 1)">
                                                <i class="fa fa-plus" aria-hidden="true"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <div class="row mt-3" id="basketItems"  wire:ignore>
        <div class="col-11 rounded-1 shadow-lg pt-3 card event-details-basket-items-custom" style="margin:0 auto;">

            <h1 class="h6 text-center text-gray-700">
                Below are Your Event Facilitation Items
            </h1>
            <div role="separator" class="dropdown-divider border-1 border-gray-300"></div>
            <div class="card-header">
                <div class="col-lg-12 p-2">
                    <div class="row">
                        <div class="col-md-4 m-1 p-1">
                            <h3 class="text-left">
                                <i class="fa fa-shopping-basket" aria-hidden="true"> Items in my basket</i>
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                {{--@if($this->eventFacilitationDetails->where('rejected', 1)->isNotEmpty())--}}
                <!-- If this event request exists in the workflow with the 'Revise' action requested -->
                @if($isEventRequestBeingRevised && !empty($eventRequestRevisionDetails))
                    <div class="alert alert-secondary alert-dismissible fade show  text-center" role="alert">
                        <strong>Oops!</strong> Some items in your basket have been rejected. Please remove or update them.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="table-responsive">
                    <div class="items-in-cart-list shadow-lg">
                    </div>
                    <div role="separator" class="dropdown-divider border-1 border-warning col-md-12"></div>
                    <div class="shadow-lg">
                        @if($eventDetails->isNotEmpty())
                            <table class="table table-centered table-nowrap mb-0 rounded table-hover">
                                <thead>
                                <tr>
                                    <th class="border-0">Event Category</th>
                                    <th class="border-0">Item Name (Venue)</th>
                                    <th class="border-0">Event Type</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($eventDetails as $eventDetail)
                                    <tr>
                                        <td>{{$eventDetail->event_category_name}}</td>
                                        <td>{{$eventDetail->venue_name}}</td>
                                        <td>{{$eventDetail->event_type_name}}</td>
                                    </tr>
                                @endforeach
                                <tr class="">
                                    <td colspan="2">
                                        <strong>Venue Charges</strong>
                                    </td>
                                    <td>{{$eventVenueCharges}}</td>
                                </tr>
                                </tbody>
                            </table>
                        @else
                            <p>No event details found.</p>
                        @endif
                    </div>
                    <div class="total-cost-div shadow-lg border border-3 border-gray-300 bg-gray-200 mt-4">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-11 pt-3 bg-transparent" style="margin:0 auto;">
            {{-- <a href="{{route('event-approval', $this->eventUlid)}}" class="btn btn-block btn-tertiary shadow-lg">
                        <i class="fa fa-paper-plane" aria-hidden="true"></i>
                        Request for Approval(s)
                    </a>  --}}

            {{--<button wire:click="requestForApprovers" class="btn btn-block btn-md btn-info shadow-lg">
                <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                Submit for Approval
            </button>--}}

            <div class="mt-1">
                @if ($this->wasRequestSubmitted)
                    <div class="alert alert-info">
                        <p class="h5 text-center text-gray-500">
                            This request has already been submitted for approval.
                        </p>
                    </div>
                @endif
            </div>

            <div class=" d-flex justify-content-between">
                <!-- Begin Delete this Event Request -->
                <!-- If this event request was sent back for revision and the revision requires editing the user is allowed to delete -->
                @if($isEventRequestBeingRevised && !empty($eventRequestRevisionDetails))
                    <button onclick="confirmDelete()" class="btn btn-block btn-md btn-secondary shadow-lg">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                        Delete this Event Request
                    </button>
                <!-- If the event request is in the workflow but not necessarily with a 'Revise' action, inactivate the 'Delete this Event Request' button -->
                <!-- The request could still be waiting for more approval actions -->
                @elseif($isEventRequestBeingRevised && empty($eventRequestRevisionDetails))
                    <button onclick="confirmDelete()" class="btn btn-block btn-md btn-danger shadow-lg" disabled="disabled">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                        Delete this Event Request
                    </button>
                @else
                <!-- Display the normal 'Delete this Event Request' button for new requests -->
                    <button onclick="confirmDelete()" class="btn btn-block btn-md btn-danger shadow-lg">
                        <i class="fa fa-trash" aria-hidden="true"></i>
                        Delete this Event Request
                    </button>
                @endif
                <!-- End Delete this Event Request -->

                <!-- Begin Submit this Event Request -->
                <!-- If this event request was sent back for revision and the revision requires editing -->
                @if($isEventRequestBeingRevised && !empty($eventRequestRevisionDetails))
                    <button {{--wire:click="handleRequestAndNotify"--}} id="submitForApprovalBtn" class="btn btn-block btn-md btn-purple shadow-lg ml-auto">
                        <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                        Resubmit for Approval
                    </button>
                <!-- If the event request is in the workflow but not necessarily with a 'Revise' action, inactivate the 'Submit for approval' button -->
                @elseif($isEventRequestBeingRevised && empty($eventRequestRevisionDetails))
                    <button {{--wire:click="handleRequestAndNotify"--}} id="submitForApprovalBtn" class="btn btn-block btn-md btn-info shadow-lg ml-auto" disabled="disabled">
                        <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                        Submit for Approval
                    </button>
                @else
                <!-- Display the normal 'Submit for approval' button for new requests -->
                    <button {{--wire:click="handleRequestAndNotify"--}} id="submitForApprovalBtn" class="btn btn-block btn-md btn-info shadow-lg ml-auto">
                        <i class="fa fa-thumbs-up" aria-hidden="true"></i>
                        Submit for Approval
                    </button>
                @endif
                <!-- End Submit this Event Request -->
            </div>
            <div>
                @if (!empty($this->message))
                    <div class="alert {{$this->alert_class}}">
                        {{ $this->message }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function updateFacilitator(id, type){
        var SITEURL = '{{ url('/') }}';
        var eventUlid = '<?=$eventUlid;?>';
        var eventId = '<?=$eventId;?>';
        var icon = '';

        $.ajax({
            url: SITEURL + "/update-facilitator/" + eventUlid,
            data: {
                "_token": "{{ csrf_token() }}",
                eventUlid: eventUlid,
                eventId: eventId,
                facilitatorId: id,
                actionType: type,
            },
            type: "POST",
            success: function (data) {

                if (data.error) {
                    icon = 'warning';
                }else{
                    icon = 'success';
                }

                Swal.fire({
                    title: data.title,
                    text: data.message,
                    icon: icon,
                    showCancelButton: false,
                    cancelButtonColor: '#354f9e',
                    allowOutsideClick: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.reload();
                    } else if (result.dismiss === Swal.DismissReason.backdrop) { // If user clicked outside the modal
                        window.location.reload();
                    }
                });
            },
            error: function (error) {
                // Handle the error here
            },
            complete: function () {
                // This block will be executed regardless of success or failure
                console.log("Request completed");
            }
        });
    }
</script>
<script>
    function confirmDelete() {
        Swal.fire({
            title: 'Are you sure you want to delete this?',
            text: "This action cannot be undone..",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#50C878',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!',
        }).then((result) => {
            if (result.isConfirmed) {
            @this.call('deleteEventRequest'); // Call the Livewire method to delete the event
                Swal.fire({
                    title: 'Deleted!',
                    text: 'Delete operation was successful. You will be redirected to the dashboard shortly.',
                    icon: 'success',
                    timer: 30000, // Display success message for 30 seconds
                    timerProgressBar: true,
                    willClose: () => {
                        window.location.href = '/dashboard'; // Redirect to the dashboard
                    }
                });
            }
        });
    }
</script>

<script>
    document.addEventListener('livewire:load', function () {
        $('#selectedCategories').select2({
            theme: 'bootstrap4',
            width: '80%'  // This makes the select2 dropdown responsive
        }).on('select2:select', function () {
            var selectedCategories = $(this).val() || [];
        @this.set('selectedCategories', selectedCategories);
        }).on('select2:unselect', function (e) {
            var removedCategory = e.params.data.id;
            console.log(removedCategory);
        @this.call('removeCategory', removedCategory)
        });
    });
</script>

<script>
    Livewire.on('refreshComponent', () => {
        window.location.reload();
    });
</script>

<script>
    // Check if event has no facilitation items
    document.getElementById('submitForApprovalBtn').addEventListener('click', function() {
        var SITEURL = '{{ url('/') }}';
        var eventUlid = '<?=$eventUlid;?>';
        var eventId = '<?=$eventId;?>';
        console.log('Event ID:', eventUlid);

        $.ajax({
            url: SITEURL + "/check-if-present-event-items/"+eventUlid,
            data: {
                "_token": "{{ csrf_token() }}",
                eventUlid: eventUlid,
                eventId: eventId,
            },
            type: "POST",
            success: function (data) {
                if (data.error) {
                    /*// Handle error scenario
                    console.error("Error:", data.message);
                    // displayMessage("Error: " + data.message);
                    displayNotification(data.message, 0);*/
                }else{
                    console.log(data.message);
                    /*displayNotification(data.message, 1);
                    // window.reload();
                    setTimeout(function (){
                        location.reload();
                    }, 1000);*/
                    Swal.fire({
                        title: data.title,
                        text: data.message,
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonColor: '#e03c31',
                        cancelButtonColor: '#50C878',
                        confirmButtonText: data.confirmButtonText,
                        cancelButtonText: data.cancelButtonText,
                    }).then((result) => {
                        if (result.isConfirmed) {
                        @this.call('handleRequestAndNotify'); // Call the Livewire method to delete the event
                            Swal.fire({
                                title: 'Submitted!',
                                text: 'Your approval request was submitted successfully!.',
                                icon: 'success',
                                timer: 30000, // Display success message for 30 seconds
                                timerProgressBar: true,
                                willClose: () => {
                                    // window.location.href = '/dashboard'; // Redirect to the dashboard
                                }
                            });
                        }
                    });
                }
            },
            error: function (error) {
                // Handle the error here
            },
            complete: function () {
                // This block will be executed regardless of success or failure
                console.log("Request completed");
            }
        });
    });
</script>

<script>
    function confirmFileRemoval() {
        Swal.fire({
            title: 'Are you sure you would like to delete this?',
            // text: "This action will also delete the associated records! ",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#50C878',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: "No, cancel!",
        }).then((result) => {
            if (result.isConfirmed) {
                // Trigger the Livewire method to clear the file and delete guests
            @this.call('confirmClearFile');
                Swal.fire({
                    title: 'Deleted!',
                    text: 'Delete Operation was Successful.',
                    icon: 'success'
                }).then(() => {
                    window.location.reload();
                });
            } else if (result.isDismissed) {
                Swal.fire({
                    title: 'Cancelled',
                    text: 'Delete Operation was Cancelled',
                    icon: 'error'
                });
            }
        });
    }
</script>


<script>
    $(document).ready(function() {
        var table = $("#facilitator_items").DataTable({
            // "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "pageLength": 5,
            "buttons": [""],
        });

        table.buttons().container().appendTo('#facilitator_items_wrapper .col-md-6:eq(0)');

        // Add click event listener to table rows
        $('#facilitator_items tbody').on('click', 'tr', function(event) {
            // Check if the click target is not the action button or the units input field
            // Check if click target is the item name button
            if ($(event.target).hasClass('view-item-details-btn')) {
                // Check if the click target is the 3rd specific column
                if ($(event.target).closest('td').index() === 3) {
                    var data = table.row(this).data();
                    // Get only the text from the button inside the data[3]
                    var buttonText = $(data[3]).text().trim(); // Extracts the HTML text within a button
                    // Parse description into an ordered list - i.e. generate an HTML ordered list (<ol>) with each item inside the <li> (list item) tag
                    // Left-aligning the list items, and aligning the numbering with the content.
                    var items = '<div class="border border-2 bg-gray-50" style="padding: 10px;"><ol style="list-style-position: inside; padding-left: 0; margin-left: 0;">'
                        + data[6].split(',').map(item => '<li style="text-align: left;">' + item.trim() + '</li>').join('')
                        + '</ol></div>';
                    // Display the data in SweetAlert
                    Swal.fire({
                        title: buttonText,
                        html: items, //  'html' and not 'text' allows HTML rendering
                        icon: 'info',
                        confirmButtonText: 'OK'
                    });
                }
            }
        });
    });
</script>

<script>
    window.addEventListener('hide-input', event => {
        document.querySelector('input[type="file"]').style.display = 'none';
        document.getElementById('fileName').innerText = event.detail.fileName;
        document.getElementById('rm-btn').removeAttribute('style') ;
    });
    window.addEventListener('clear-file', evt =>  {
        document.querySelector('input[type="file"]').style.display = 'block';
        document.getElementById('fileName').innerText = ' ';
        document.getElementById('rm-btn').style.display = 'none'; // Hide the Remove button

        // Reset the value of the file input field to clear the selected file
        document.getElementById('file').value = '';
    });
    document.addEventListener('DOMContentLoaded', function() {
        // Add click event listener to all buttons with the class 'add-item-btn'
        document.querySelectorAll('.add-item-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                // Get the item units value for this row
                var itemUnitsInput = this.closest('tr').querySelector('.item-units');
                var itemUnitsValue = itemUnitsInput.value;

                var itemIDValue = this.closest('tr').querySelector('td:nth-child(3)').textContent.trim();
                var itemChargeValue = this.closest('tr').querySelector('td:nth-child(5)').textContent.trim();

                console.log('Item Units:', itemUnitsValue);
                console.log('Item Charge:', itemChargeValue);
                console.log('Item ID:', itemIDValue);

                var SITEURL = '{{ url('/') }}';
                var eventUlid = '<?=$eventUlid;?>';
                var eventId = '<?=$eventId;?>';
                console.log('Event ID:', eventUlid);

                $.ajax({
                    url: SITEURL + "/add-facilitator-item/"+eventUlid,
                    data: {
                        "_token": "{{ csrf_token() }}",
                        itemUnitsValue: itemUnitsValue,
                        itemChargeValue: itemChargeValue,
                        itemIDValue: itemIDValue,
                        eventUlid: eventUlid,
                        eventId: eventId,
                    },
                    type: "POST",
                    success: function (data) {
                        if (data.error) {
                            // Handle error scenario
                            console.error("Error:", data.message);
                            // displayMessage("Error: " + data.message);
                            displayNotification(data.message, 0);
                        }else{
                            displayNotification(data.message, 1);
                            // window.reload();
                            setTimeout(function (){
                                location.reload();
                            }, 1000);
                        }
                    },
                    error: function (error) {
                        // Handle the error here
                    },
                    complete: function () {
                        // This block will be executed regardless of success or failure
                        console.log("Request completed");
                    }
                });
            });
        });
    });

    function displayNotification(message, status){
        var backgroundColor = '#02b50b';
        if(status == 0){
            backgroundColor = '#ff0505';
        }
        const notyf = new Notyf({
            position: {
                x: 'right',
                y: 'top',
            },
            types: [
                {
                    type: 'danger',
                    background: backgroundColor,
                    icon: {
                        className: 'fas fa-info-circle',
                        tagName: 'span',
                        color: '#fff'
                    },
                    dismissible: true
                }
            ]
        });
        notyf.open({
            type: 'danger',
            message: message
        });
    }
</script>

<script>
    var SITEURL = '{{ url('/') }}';
    var eventUlid = '<?=$eventUlid;?>';
    var eventId = '<?=$eventId;?>';

    $(document).ready(function () {

        // Set the total cost as the total venue cost if no facilitator items have been selected
        // var venueCharges = (parseInt('<?php echo $eventVenueCharges; ?>')).toLocaleString(undefined, 'en-US', { minimumFractionDigits: 2 });
        var venueCharges = parseFloat('<?php echo $eventVenueCharges; ?>').toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        var totalCostHTML = '<h3 id="totalVenueCost" class="text-center text-gray-500">' + 'The Total Cost is: '+ venueCharges +' Ksh </h3>';
        $('.total-cost-div').append(totalCostHTML);
        document.getElementById('totalVenueCost').style.display = 'block';

        // Retrieve cart items
        $.ajax({
            url: SITEURL + "/get-cart-items/" + eventUlid,
            data: {
                "_token": "{{ csrf_token() }}",
                eventUlid: eventUlid,
                eventId: eventId,
            },
            type: "POST",
            success: function (data) {
                if (data.error) {
                    console.error("Error:", data.message);
                } else {
                    var cartItems = JSON.parse(data.message);
                    if (cartItems.length > 0) {

                        var totalFacilitatorItemCost = 0; // Declare the Total Facilitator Items Cost

                        var tableHtml = '<table class="table table-responsive table-hover" id="cart_items"><thead><tr>' +
                            '<th>Facilitator Name</th>' +
                            '<th>Item Name</th>' +
                            '<th>Units</th>' +
                            '<th>Charges</th>' +
                            '<th>Added By</th>' +
                            '<th>Action</th>' +
                            '</tr></thead><tbody>';

                        cartItems.forEach(function(item) {

                            // Total Facilitator Items Cost
                            totalFacilitatorItemCost += (item.units * item.charges);

                            tableHtml += '<tr>' +
                                '<td hidden>' + item.id + '</td>' +
                                '<td>' + item.facilitator_name + '</td>' +
                                '<td>' + item.item_name + '</td>' +
                                '<td>' + item.units + '</td>' +
                                '<td>' + item.charges + '</td>' +
                                '<td>' + item.created_by + '</td>' +
                                '<td> <button class="btn btn-mb btn-danger text-white remove-item-btn">' +
                                '<i class="fa fa-shopping-cart" aria-hidden="true"></i>' +
                                '  Remove </button> </td>' +
                                '</tr>';
                        });

                        tableHtml += '</tbody></table>';
                        $('.items-in-cart-list').append(tableHtml);

                        // BEGIN Calculate the total cost for the event ------------------|

                        totalFacilitatorItemCost = parseFloat(totalFacilitatorItemCost).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                        // Remove commas and convert to numbers
                        let totalFacilitatorItemCostNumber = parseFloat(totalFacilitatorItemCost.replace(/,/g, ''));
                        let venueChargesNumber = parseFloat(venueCharges.replace(/,/g, ''));

                        // Perform the addition
                        let totalCost = totalFacilitatorItemCostNumber + venueChargesNumber;

                        // Format the result
                        let totalCostFormattedValue = totalCost.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

                        document.getElementById('totalVenueCost').style.display = 'none';
                        var totalCostHTML = '<h3 class="text-center text-gray-500">' + 'The Total Cost is: ' + totalCostFormattedValue + 'Ksh </h3>';
                        $('.total-cost-div').append(totalCostHTML);
                        // END Calculate the total cost for the event --------------------|

                        // Attach click event listener to remove buttons
                        $('.remove-item-btn').click(function() {
                            var itemId = $(this).closest('tr').find('td:eq(0)').text();
                            // console.log(itemId);
                            removeCartItem(itemId);
                        });
                    } else {
                        $('.items-in-cart-list').append('<p>No items in the cart</p>');
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                $('.items-in-cart-list').html('<p>Error fetching cart items</p>');
            }
        });
    });
    function removeCartItem(itemId) {
        var SITEURL = '{{ url('/') }}';
        var eventUlid = '<?=$eventUlid;?>';
        var eventId = '<?=$eventId;?>';

        $.ajax({
            url: SITEURL + "/remove-cart-item/" + eventUlid,
            method: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                "itemId": itemId,
                "eventUlid": eventUlid,
                "eventId": eventId
            },
            success: function (data) {
                if (data.error) {
                    // Handle error scenario
                    console.error("Error:", data.message);
                    displayNotification(data.message, 0);
                } else {
                    displayNotification(data.message, 1);
                    // Reload the page after successful removal
                    setTimeout(function (){
                        location.reload();
                    }, 1000);
                }
            },
            error: function (error) {
                // Handle the error here
            },
            complete: function () {
                console.log("Request completed");
            }
        });
    }

        function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

        document.addEventListener('livewire:load', function () {
        Livewire.hook('message.processed', (message, component) => {
            document.querySelectorAll('.formatted-number').forEach(function(element) {
                let num = element.getAttribute('data-number');
                element.textContent = formatNumber(num);
            });
        });
    });
</script>

<script>
    let dataTable;

    function initDataTable() {
        dataTable = $('#guestTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            lengthChange: false,
            pageLength: 5,
        });
    }

    $(document).ready(function() {
        initDataTable();
    });

    window.addEventListener('refreshDatatable', event => {
        dataTable.rows().invalidate().draw();
    });
</script>

<script>
    window.addEventListener('page-refresh', event => {
        location.reload();
    });
</script>
