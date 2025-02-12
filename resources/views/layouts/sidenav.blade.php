<nav id="sidebarMenu" class="sidebar d-lg-block bg-info text-white collapse side-nav-custom" data-simplebar>
    <div class="sidebar-inner px-2 pt-3">
        <ul class="nav flex-column pt-3 pt-md-0">
            <li class="nav-item text-center mb-2">
                <a href="/dashboard">
                    <img class="rounded text-center" alt="Image placeholder" width="300"
                         src="/assets/img/illustrations/University-Logo-New-Vertical-White.png">
                </a>
                <h5>{{env('APP_NAME')}}</h5>
            </li>
            @if (Gate::allows('permission','manage-dashboard'))
                <li class="nav-item {{ Request::segment(1) == 'dashboard' ? 'active' : '' }}">
                    <a href="/dashboard" class="nav-link">
                        <span class="sidebar-icon">
                            <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                                <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                            </svg>
                        </span>
                        <span class="sidebar-text">Dashboard</span>
                    </a>
                </li>
            @endif
            <li class="nav-item {{ Request::segment(1) == 'event-details' ? 'active' : '' }}">
                {{--        <a href="/event-details" class="nav-link">--}}
                {{--          <span class="sidebar-icon"> <svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"--}}
                {{--              xmlns="http://www.w3.org/2000/svg">--}}
                {{--              <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>--}}
                {{--              <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>--}}
                {{--            </svg></span></span>--}}
                {{--          <span class="sidebar-text">Events</span>--}}
                {{--        </a>--}}
            </li>

            <!-- Start My Events Section -->
            @if(Gate::allows('permission','manage-my-events'))
            <li class="nav-item">
                <span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                      data-bs-target="#submenu-myevents" aria-expanded="true">
                    <span>
                        <span class="sidebar-icon"><i class="fa fa-calendar me-2"></i></span>
                        <span class="sidebar-text">My Events</span>
                    </span>
                    <span class="link-arrow">
                        <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                  clip-rule="evenodd">
                            </path>
                        </svg>
                    </span>
                </span>
                <span>
            @endif
                <div class="multi-level" role="list" id="submenu-myevents">
                <ul class="flex-column nav">

                <!--Start Requester Section-->
                @if (Gate::allows('permission','view-approved-and-pending-requester-requests'))
                        <li class="nav-item">
                <a class="nav-link collapsed d-flex" data-bs-toggle="collapse" data-bs-target="#submenu-requester"
                   aria-expanded="true">
                <span class="sidebar-text">Requester</span>
                <span class="link-arrow">
                <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                     xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                      clip-rule="evenodd">
                </path>
                </svg>
                </span>
                </a>
                <div id="submenu-requester">
                <ul class="flex-column nav">
                <li class="nav-item {{ in_array(Request::segment(1), ['requester-requests']) ? 'active' : '' }}">
                <a href="{{ route('requester-requests') }}" class="nav-link">
                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                <span class="sidebar-text">Approved Requests</span>
                </a>
                </li>
                <li class="nav-item {{ in_array(Request::segment(1), ['requester-pending-requests']) ? 'active' : '' }}">
                <a href="{{ route('requester-pending-requests') }}" class="nav-link">
                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                <span class="sidebar-text">Pending Requests</span>
                </a>
                </li>
                </ul>
                </div>
                </li>
                    @endif
                    <!--End Requester Section-->

                <!--Start Approver Section-->
                @if (Gate::allows('permission','view-approved and pending-approver-requests'))
                        <li class="nav-item">
                <a class="nav-link collapsed  d-flex" data-bs-toggle="collapse" data-bs-target="#submenu-approver"
                   aria-expanded="true">
                <span class="sidebar-text">Approver</span>
                <span class="link-arrow">
                <svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20"
                     xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                      clip-rule="evenodd">
                </path>
                </svg>
                </span>
                </a>
                <div id="submenu-approver">
                <ul class="flex-column nav">
                <li class="nav-item {{ in_array(Request::segment(1) ,[ 'approver-requests' ])? 'active' : '' }}">
                <a href="{{ route('approver-requests') }}" class="nav-link">
                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                <span class="sidebar-text">Approved Requests</span>
                </a>
                </li>
                <li class="nav-item {{ in_array(Request::segment(1), ['approver-pending-requests']) ? 'active' : '' }}">
                <a href="{{ route('approver-pending-requests') }}" class="nav-link">
                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                <span class="sidebar-text">Pending Requests</span>
                </a>
                </li>
                </ul>
                </div>
                </li>
                    @endif
                    <!--End Approver Section-->
                    @if (Gate::allows('permission','view-uploaded-guest-list'))
                        <li class="nav-item {{ Request::segment(1) == 'guest-list-template-upload' ? 'active' : '' }}">
                <a href="{{ route('guest-list-template-upload') }}" class="nav-link">
                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                <span class="sidebar-text">Event Guest Lists</span>
                </a>
                </li>
                    @endif
                </ul>

                </div>
                </span>
            </li>
                <!-- End My Events Section -->

                {{-- Start Event Approver & Requester section--}}
                @if(Gate::allows('permission','manage-event-approver'))
                    <li class="nav-item">
<span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
      data-bs-target="#submenu-EventApprover" aria-expanded="false">
<span>
<span class="sidebar-icon"><i class="fa fa-users me-2"></i></span>
<span class="sidebar-text"> Approver & Requester</span>
</span>
<span class="link-arrow">
<svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd"
      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
      clip-rule="evenodd">
</path>
</svg>
</span>
</span>
                        <div
                            class="multi-level collapse {{  in_array(Request::segment(1), ['eventApprover', 'edit-eventApprover','create-eventApprover','event-requester-department','create-event-requester-department', 'edit-event-requester-department','approverPosition','edit-approverPosition', 'create-approverPosition']) ? 'show' : '' }}"
                            role="list" id="submenu-EventApprover"
                            aria-expanded="{{ Request::segment(1) == 'eventApprover' ? 'true' : 'false' }}">
                            <ul class="flex-column nav">
                                @if (Gate::allows('permission','event-approver-list'))
                                    <li class="nav-item {{ in_array(Request::segment(1) ,[ 'eventApprover' , 'create-eventApprover', 'edit-eventApprover'])? 'active' : '' }}">
                                        <a href="{{route('eventApprover')}}" class="nav-link">
                                            <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                            <span class="sidebar-text">Event Approver List</span>
                                        </a>
                                    </li>
                                @endif
                                <!-- Start Event Requester Department Section-->
                                @if (Gate::allows('permission','view-event-requester-department'))
                                    <li class="nav-item {{ in_array(Request::segment(1) ,[ 'event-requester-department' , 'create-event-requester-department','edit-event-requester-department'])? 'active' : '' }}">
                                        <a href="{{route('event-requester-department')}}" class="nav-link">
                                            <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                            <span class="sidebar-text">Event Requester Department</span>
                                        </a>
                                    </li>
                                @endif
                                <!-- Start Event Approver Positions Section-->
                                @if (Gate::allows('permission','event-approver-positions-list'))
                                    <li class="nav-item {{ in_array(Request::segment(1) ,[ 'approverPosition' , 'create-approverPosition'])? 'active' : '' }}">
                                        <a href="{{route('approverPosition')}}" class="nav-link">
                                            <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                            <span class="sidebar-text">Event Approver Positions</span>
                                        </a>
                                    </li>
                                @endif
                                <!-- End Event Requester Section -->
                            </ul>
                        </div>
                        @endif
                        {{-- End Event Approver & Requester Section--}}

                        <!-- Start Event Classification Section -->
                    @if (Gate::allows('permission','manage-event-classification'))
                        <li class="nav-item">
<span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
      data-bs-target="#submenu-Categoriesandsubcategories" aria-expanded="false">
<span>
<span class="sidebar-icon"><i class="fa fa-users me-2"></i></span>
<span class="sidebar-text">Event Classification</span>
</span>
<span class="link-arrow">
<svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd"
      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
      clip-rule="evenodd">
</path>
</svg>
</span>
</span>
                            @endif
                            <div
                                class="multi-level collapse {{ in_array(Request::segment(1), ['create-event-type', 'event-type', 'edit-event-type', 'create-event-category', 'event-category', 'edit-event-category','create-event-subcategory', 'event-subcategory', 'edit-event-subcategory']) ? 'show' : '' }}"
                                role="list" id="submenu-Categoriesandsubcategories" aria-expanded="false">
                                <ul class="flex-column nav">

                                    <!-- Start Event Type Section-->
                                    @if (Gate::allows('permission','add-event-type'))
                                        <li class="nav-item {{ Request::segment(1) == 'create-event-type' ? 'active' : '' }}">
                                            <a href="{{route('create-event-type')}}" class="nav-link">
                                                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                                <span class="sidebar-text">Create Event Type</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Gate::allows('permission','view-event-type-list'))
                                        <li class="nav-item {{ in_array(Request::segment(1) ,['event-type' , 'edit-event-type'])? 'active' : '' }}">
                                            <a href="{{route('event-type')}}" class="nav-link">
                                                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                                <span class="sidebar-text">Event Type List</span>
                                            </a>
                                        </li>
                                    @endif
                                    <!-- End Event Classification Section -->

                                    <!-- Start Event Subcategory Section-->
                                    @if (Gate::allows('permission','add-event-subcategory'))
                                        <li class="nav-item {{ Request::segment(1) == 'create-event-subcategory' ? 'active' : '' }}">
                                            <a href="{{route('create-event-subcategory')}}" class="nav-link">
                                                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                                <span class="sidebar-text">Create Event Subcategory</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Gate::allows('permission','view-event-subcategory-list'))
                                        <li class="nav-item {{ in_array(Request::segment(1) ,['event-subcategory' , 'edit-event-subcategory'])? 'active' : '' }}">
                                            <a href="{{route('event-subcategory')}}" class="nav-link">
                                                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                                <span class="sidebar-text">Event Subcategory List</span>
                                            </a>
                                        </li>
                                    @endif
                                    <!-- End Event Subcategory Section -->

                                    <!-- Start Event Category Section-->
                                    @if (Gate::allows('permission','add-event-category'))
                                        <li class="nav-item {{ Request::segment(1) == 'create-event-category' ? 'active' : '' }}">
                                            <a href="{{route('create-event-category')}}" class="nav-link">
                                                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                                <span class="sidebar-text">Create Event Category</span>
                                            </a>
                                        </li>
                                    @endif
                                    @if (Gate::allows('permission','view-event-category-list'))
                                        <li class="nav-item {{ in_array(Request::segment(1) ,['event-category' , 'edit-event-category'])? 'active' : '' }}">
                                            <a href="{{route('event-category')}}" class="nav-link">
                                                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                                <span class="sidebar-text">Event Category List</span>
                                            </a>
                                        </li>
                                    @endif
                                    <!-- End Event Category Section -->
                                </ul>
                            </div>
                        </li>
                        <!-- End Event Details Section -->

                        <!-- start Departments Section -->
                        @if (Gate::allows('permission','manage-departments'))
                            <li class="nav-item">
<span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
      data-bs-target="#submenu-Departments" aria-expanded="false">
<span>
<span class="sidebar-icon"><i class="fa fa-users me-2"></i></span>
<span class="sidebar-text">Departments</span>
</span>
<span class="link-arrow">
<svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd"
      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
      clip-rule="evenodd">
</path>
</svg>
</span>
</span>
                                @endif
                                <div
                                    class="multi-level collapse {{ in_array(Request::segment(1), ['create-department', 'department', 'edit-department', 'manage-approval']) ? 'show' : '' }}"
                                    role="list" id="submenu-Departments" aria-expanded="false">
                                    <ul class="flex-column nav">
                                        @if (Gate::allows('permission','add-department'))
                                            <li class="nav-item {{ Request::segment(1) == 'create-department' ? 'active' : '' }}">
                                                <a href="{{route('create-department')}}" class="nav-link">
                                                    <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                                    <span class="sidebar-text">Create</span>
                                                </a>
                                            </li>
                                        @endif
                                        @if (Gate::allows('permission','view-department-list'))
                                            <li class="nav-item {{ in_array(Request::segment(1) ,['department' ,'edit-department' ,'manage-approval', ''])? 'active' : '' }}">
                                                <a href="{{route('department')}}" class="nav-link">
                                                    <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                                    <span class="sidebar-text">Departments List</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </li>
                            <!-- end Departments Section -->

                            {{-- Campus, Venues and Venue Areas List --}}
                            {{-- Venues and Venue Areas List --}}
                            @if (Gate::allows('permission','manage-venue'))
                                <li class="nav-item">
<span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
      data-bs-target="#submenu-Venues" aria-expanded="false">
<span>
<span class="sidebar-icon"><i class="fa fa-users me-2"></i></span>
<span class="sidebar-text">Venues</span>
</span>
<span class="link-arrow">
<svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd"
      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
      clip-rule="evenodd">
</path>
</svg>
</span>
</span>
                                    @endif
                                    <div
                                        class="multi-level collapse {{ in_array(Request::segment(1), ['campus','edit-campus', '','venueType', 'create-venueType','edit-venueType', 'create-venue-area', 'edit-venues-area', 'venue-area', 'create-venue', 'venue',  'edit-venue','venueCharge','create-venueCharge', 'edit-venueCharge', 'venueApproval']) ? 'show' : '' }}"
                                        role="list" id="submenu-Venues" aria-expanded="false">
                                        <ul class="flex-column nav">
                                            {{-- @if (Gate::allows('permission','add-venue-charge'))
                                            <li class="nav-item {{ Request::segment(1) == 'create-venueCharge' ? 'active' : '' }}">
                                            <a href="{{route('create-venueCharge')}}" class="nav-link">
                                            <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
                                            <span class="sidebar-text">Create Venue Charge</span>
                                            </a>
                                            </li>
                                            @endif --}}
                                            @if (Gate::allows('permission','view-campus'))
                                                <li class="nav-item {{ in_array(Request::segment(1) ,['campus' , 'edit-campus', ''])? 'active' : '' }}">
                                                    <a href="{{route('campus')}}" class="nav-link">
                                                        <i class="fa fa-caret-right sidebar-icon"
                                                           aria-hidden="true"></i>
                                                        <span class="sidebar-text">Campus List</span>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (Gate::allows('permission','view-venue-type'))
                                                <li class="nav-item {{ in_array(Request::segment(1) ,['venueType' ,'create-venueType', 'edit-venueType', ''])? 'active' : '' }}">
                                                    <a href="{{route('venueType')}}" class="nav-link">
                                                        <i class="fa fa-caret-right sidebar-icon"
                                                           aria-hidden="true"></i>
                                                        <span class="sidebar-text">Venue Type List</span>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (Gate::allows('permission','add-venue-area'))
                                                <li class="nav-item {{ Request::segment(1) == 'create-venue-area' ? 'active' : '' }}">
                                                    <a href="{{route('create-venue-areas')}}" class="nav-link">
                                                        <i class="fa fa-caret-right sidebar-icon"
                                                           aria-hidden="true"></i>
                                                        <span class="sidebar-text">Create Venue Area</span>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (Gate::allows('permission','view-venue-area-list'))
                                                <li class="nav-item {{ in_array(Request::segment(1) ,['venue-area' , 'edit-venues-area', ''])? 'active' : '' }}">
                                                    <a href="{{route('venue-areas')}}" class="nav-link">
                                                        <i class="fa fa-caret-right sidebar-icon"
                                                           aria-hidden="true"></i>
                                                        <span class="sidebar-text">Venue Area List</span>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (Gate::allows('permission','add-venue'))
                                                <li class="nav-item {{ Request::segment(1) == 'create-venue' ? 'active' : '' }}">
                                                    <a href="{{route('create-venues')}}" class="nav-link">
                                                        <i class="fa fa-caret-right sidebar-icon"
                                                           aria-hidden="true"></i>
                                                        <span class="sidebar-text">Create</span>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (Gate::allows('permission','view-venue-list'))
                                                <li class="nav-item {{ Request::segment(1) == 'venue' ? 'active' : '' }}">
                                                <li class="nav-item {{ in_array(Request::segment(1) ,['venue' , 'edit-venue', ''])? 'active' : '' }}">
                                                    <a href="{{route('venues')}}" class="nav-link">
                                                        <i class="fa fa-caret-right sidebar-icon"
                                                           aria-hidden="true"></i>
                                                        <span class="sidebar-text">Venue List</span>
                                                    </a>
                                                </li>
                                            @endif
                                            @if (Gate::allows('permission','view-venue-charge'))
                                                <li class="nav-item {{ in_array(Request::segment(1) ,['venueCharge' ,'create-venueCharge', 'edit-venueCharge', ''])? 'active' : '' }}">
                                                    <a href="{{route('venueCharge')}}" class="nav-link">
                                                        <i class="fa fa-caret-right sidebar-icon"
                                                           aria-hidden="true"></i>
                                                        <span class="sidebar-text">Venue Charge List</span>
                                                    </a>
                                                </li>
                                            @endif
                                            <!-- @if (Gate::allows('permission','view-venue-approval'))

                                                <li class="nav-item {{ Request::segment(1) == 'venueApproval' ? 'active' : '' }}">
<a href="{{route('venueApproval')}}" class="nav-link">
<i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
<span class="sidebar-text">Approve Venue</span>
</a>
</li>


                                            @endif -->
                                        </ul>
                                    </div>
                                </li>
                                <!-- End Venue & Venue Area Section -->


                                <!-- Start Facilitators Section -->
                                @if (Gate::allows('permission','manage-facilitator'))
                                    <li class="nav-item">
<span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
      data-bs-target="#submenu-Facilitators" aria-expanded="false">
<span>
<span class="sidebar-icon"><i class="fa fa-users me-2"></i></span>
<span class="sidebar-text">Facilitators</span>
</span>
<span class="link-arrow">
<svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd"
      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
      clip-rule="evenodd">
</path>
</svg>
</span>
</span>
                                        @endif
                                        <div
                                            class="multi-level collapse {{ in_array(Request::segment(1), ['create-facilitator', 'facilitator','edit-facilitator' ,'create-facilitator-item', 'facilitator-item', 'edit-facilitator-item','facilitator-item-charge','create-facilitator-item-charge','edit-facilitator-item-charge', 'facilitatorApproval']) ? 'show' : '' }}"
                                            role="list" id="submenu-Facilitators" aria-expanded="false">
                                            <ul class="flex-column nav">
                                                @if (Gate::allows('permission','add-facilitator'))
                                                    <li class="nav-item {{ Request::segment(1) == 'create-facilitator' ? 'active' : '' }}">
                                                        <a href="{{route('create-facilitator')}}" class="nav-link">
                                                            <i class="fa fa-caret-right sidebar-icon"
                                                               aria-hidden="true"></i>
                                                            <span class="sidebar-text">Create</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if (Gate::allows('permission','view-facilitator-list'))
                                                    <li class="nav-item {{ in_array(Request::segment(1) ,['facilitator' , 'edit-facilitator', ''])? 'active' : '' }}">
                                                        <a href="{{route('facilitator')}}" class="nav-link">
                                                            <i class="fa fa-caret-right sidebar-icon"
                                                               aria-hidden="true"></i>
                                                            <span class="sidebar-text">Facilitators List</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                <!-- Start Facilitator Item Section -->
                                                @if (Gate::allows('permission','add-facilitation-item'))
                                                    <li class="nav-item {{ Request::segment(1) == 'create-facilitator-item' ? 'active' : '' }}">
                                                        <a href="{{route('create-facilitator-item')}}" class="nav-link">
                                                            <i class="fa fa-caret-right sidebar-icon"
                                                               aria-hidden="true"></i>
                                                            <span class="sidebar-text">Create Facilitator Item</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if (Gate::allows('permission','view-facilitation-item-list'))
                                                    <li class="nav-item {{ in_array(Request::segment(1) ,['facilitator-item' , 'edit-facilitator-item', ''])? 'active' : '' }}">
                                                        <a href="{{route('facilitator-item')}}" class="nav-link">
                                                            <i class="fa fa-caret-right sidebar-icon"
                                                               aria-hidden="true"></i>
                                                            <span class="sidebar-text">Facilitators Item List</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if (Gate::allows('permission','create-facilitation-item-charge'))
                                                    <li class="nav-item {{ Request::segment(1) == 'create-facilitator-item-charge' ? 'active' : '' }}">
                                                        <a href="{{route('create-facilitator-item-charge')}}"
                                                           class="nav-link">
                                                            <i class="fa fa-caret-right sidebar-icon"
                                                               aria-hidden="true"></i>
                                                            <span
                                                                class="sidebar-text"> Create Facilitators Item Charge</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if (Gate::allows('permission','view-facilitation-item-charge-list'))
                                                    <li class="nav-item {{ in_array(Request::segment(1) ,['facilitator-item-charge','edit-facilitator-item-charge', ''])? 'active' : '' }}">
                                                        <a href="{{route('facilitator-item-charge')}}" class="nav-link">
                                                            <i class="fa fa-caret-right sidebar-icon"
                                                               aria-hidden="true"></i>
                                                            <span class="sidebar-text">Facilitators Item Charges</span>
                                                        </a>
                                                    </li>
                                                @endif
                                                <!-- @if (Gate::allows('permission','view-facilitator-approval'))

                                                    <li class="nav-item {{ Request::segment(1) == 'facilitatorApproval' ? 'active' : '' }}">
<a href="{{route('facilitatorApproval')}}" class="nav-link">
<i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>
<span class="sidebar-text">Approve Facilitator</span>
</a>
</li>


                                                @endif -->
                                            </ul>
                                        </div>
                                    </li>
                                    <!-- End Facilitators Section -->

                                    <!-- Start Template Section -->
                                    @if (Gate::allows('permission','manage-template'))
                                        <li class="nav-item">
<span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
      data-bs-target="#submenu-Template" aria-expanded="false">
<span>
<span class="sidebar-icon"><i class="fa fa-users me-2"></i></span>
<span class="sidebar-text">Template & Forms</span>
</span>
<span class="link-arrow">
<svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd"
      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
      clip-rule="evenodd">
</path>
</svg>
</span>
</span>
                                            @endif
                                            <div
                                                class="multi-level collapse {{ in_array(Request::segment(1), ['create-template-type', 'template-type','edit-template-type', 'create-template-upload', 'template-upload', 'edit--template-upload','guest-list-template-upload']) ? 'show' : '' }}"
                                                role="list" id="submenu-Template" aria-expanded="false">
                                                <ul class="flex-column nav">
                                                    @if (Gate::allows('permission','add-template'))
                                                        <li class="nav-item {{ Request::segment(1) == 'create-template-type' ? 'active' : '' }}">
                                                            <a href="{{route('create-template-type')}}"
                                                               class="nav-link">
                                                                <i class="fa fa-caret-right sidebar-icon"
                                                                   aria-hidden="true"></i>
                                                                <span class="sidebar-text">Create</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if (Gate::allows('permission','view-template-list'))
                                                        <li class="nav-item {{ in_array(Request::segment(1) ,['template-type' , 'edit-template-type', ''])? 'active' : '' }}">
                                                            <a href="{{route('template-type')}}" class="nav-link">
                                                                <i class="fa fa-caret-right sidebar-icon"
                                                                   aria-hidden="true"></i>
                                                                <span class="sidebar-text">Template Type List</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if (Gate::allows('permission','add-template'))
                                                        <li class="nav-item {{ Request::segment(1) == 'create-template-upload' ? 'active' : '' }}">
                                                            <a href="{{route('create-template-upload')}}"
                                                               class="nav-link">
                                                                <i class="fa fa-caret-right sidebar-icon"
                                                                   aria-hidden="true"></i>
                                                                <span class="sidebar-text">Upload Template</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if (Gate::allows('permission','upload-template'))
                                                        <li class="nav-item {{ in_array(Request::segment(1) ,['template-upload' , 'edit-template-upload', ''])? 'active' : '' }}">
                                                            <a href="{{route('template-upload')}}" class="nav-link">
                                                                <i class="fa fa-caret-right sidebar-icon"
                                                                   aria-hidden="true"></i>
                                                                <span class="sidebar-text">Uploaded Template List</span>
                                                            </a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </li>
                                        <!-- End Template Section -->

                                        <!-- Start Reports Section -->
                                        @if (Gate::allows('permission','manage-report'))
                                            <li class="nav-item">
<span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
      data-bs-target="#submenu-Reports" aria-expanded="false">
<span>
<span class="sidebar-icon"><i class="fa fa-file me-2"></i></span>
<span class="sidebar-text">Reports</span>
</span>
<span class="link-arrow">
<svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd"
      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
      clip-rule="evenodd">
</path>
</svg>
</span>
</span>
                                                @endif
                                                <div
                                                    class="multi-level collapse {{ Request::segment(1) == 'combined-report' ? 'show' : '' }}"
                                                    role="list" id="submenu-Reports" aria-expanded="false">
                                                    <ul class="flex-column nav">
                                                        {{--        <li class="nav-item {{ Request::segment(1) == 'event-location' ? 'active' : '' }}">--}}
                                                        {{--            <a href="{{ route('event-location') }}" class="nav-link">--}}
                                                        {{--                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>--}}
                                                        {{--                <span class="sidebar-text">Event Location</span>--}}
                                                        {{--            </a>--}}
                                                        {{--        </li>--}}
                                                        {{--        <li class="nav-item {{ Request::segment(1) == 'event-department' ? 'active' : '' }}">--}}
                                                        {{--            <a href="{{ route('event-department') }}" class="nav-link">--}}
                                                        {{--                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>--}}
                                                        {{--                <span class="sidebar-text">Event Department</span>--}}
                                                        {{--            </a>--}}
                                                        {{--        </li>--}}
                                                        {{--        <li class="nav-item {{ Request::segment(1) == 'event-venue' ? 'active' : '' }}">--}}
                                                        {{--            <a href="{{ route('event-venue') }}" class="nav-link">--}}
                                                        {{--                <i class="fa fa-caret-right sidebar-icon" aria-hidden="true"></i>--}}
                                                        {{--                <span class="sidebar-text">Event Venue</span>--}}
                                                        {{--            </a>--}}
                                                        {{--        </li>--}}

                                                        @if (Gate::allows('permission','view-report'))
                                                            <li class="nav-item {{ Request::segment(1) == 'combined-report' ? 'active' : '' }}">
                                                                <a href="{{ route('combined-report') }}"
                                                                   class="nav-link">
                                                                    <i class="fa fa-caret-right sidebar-icon"
                                                                       aria-hidden="true"></i>
                                                                    <span class="sidebar-text">All Report</span>
                                                                </a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div>
                                                <!-- End reports Section -->

                                                <!-- Start Users Section -->
                                            @if (Gate::allows('permission','manage-users'))
                                                <li class="nav-item">
<span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
      data-bs-target="#submenu-users" aria-expanded="false">
<span>
<span class="sidebar-icon"><i class="fa fa-users me-2"></i></span>
<span class="sidebar-text">Users</span>
</span>
<span class="link-arrow">
<svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd"
      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
      clip-rule="evenodd">
</path>
</svg>
</span>
</span>
                                                    @endif
                                                    <div
                                                        class="multi-level collapse {{ in_array(Request::segment(1), ['create-user', 'users', 'edit-user', 'profile']) ? 'show' : '' }}"
                                                        role="list" id="submenu-users" aria-expanded="false">
                                                        <ul class="flex-column nav">
                                                            @if (Gate::allows('permission','add-user'))
                                                                <li class="nav-item {{ Request::segment(1) == 'create-user' ? 'active' : '' }}">
                                                                    <a href="{{route('create-user')}}" class="nav-link">
                                                                        <i class="fa fa-caret-right sidebar-icon"
                                                                           aria-hidden="true"></i>
                                                                        <span class="sidebar-text">Create</span>
                                                                    </a>
                                                                </li>
                                                            @endif
                                                            @if (Gate::allows('permission','view-user-list'))
                                                                <li class="nav-item {{ in_array(Request::segment(1) ,['users' , 'edit-user', 'profile'])? 'active' : '' }}">
                                                                    <a href="/users" class="nav-link">
                                                                        <i class="fa fa-caret-right sidebar-icon"
                                                                           aria-hidden="true"></i>
                                                                        <span class="sidebar-text">Users List</span>
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </li>
                                                <!-- End Users Section -->

                                                <!-- Start Roles and Permissions Section -->
                                                @if (Gate::allows('permission','manage-role'))
                                                    <li class="nav-item">
<span class="nav-link collapsed d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
      data-bs-target="#submenu-RolesandPermissions" aria-expanded="false">
<span>
<span class="sidebar-icon"><i class="fa fa-users me-2"></i></span>
<span class="sidebar-text">Roles & Permissions</span>
</span>
<span class="link-arrow">
<svg class="icon icon-sm" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
<path fill-rule="evenodd"
      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
      clip-rule="evenodd">
</path>
</svg>
</span>
</span>
                                                        @endif
                                                        <div
                                                            class="multi-level collapse {{ in_array(Request::segment(1), ['create-role', 'roles', 'show-role','edit-role','create-permissions', 'permissions', 'edit-permissions']) ? 'show' : '' }}"
                                                            role="list" id="submenu-RolesandPermissions"
                                                            aria-expanded="false">
                                                            <ul class="flex-column nav ">
                                                                @if (Gate::allows('permission','add-role'))
                                                                    <li class="nav-item {{ Request::segment(1) == 'create-role' ? 'active' : '' }}">
                                                                        <a href="{{route('create-role')}}"
                                                                           class="nav-link nav-link permissions-list">
                                                                            <i class="fa fa-caret-right sidebar-icon"
                                                                               aria-hidden="true"></i>
                                                                            <span class="sidebar-text">Create</span>
                                                                        </a>
                                                                    </li>
                                                                @endif
                                                                @if (Gate::allows('permission','view-role-list'))
                                                                    <li class="nav-item {{ in_array(Request::segment(1) ,['roles' , 'edit-role', 'show-role'])? 'active' : '' }}">
                                                                        <a href="{{route('roles')}}"
                                                                           class="nav-link permissions-list">
                                                                            <i class="fa fa-caret-right sidebar-icon"
                                                                               aria-hidden="true"></i>
                                                                            <span class="sidebar-text">Roles List</span>
                                                                        </a>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                            <ul class="flex-column nav">
                                                                @if (Gate::allows('permission','add-permission'))
                                                                    <li class="nav-item {{ Request::segment(1) == 'create-permissions' ? 'active' : '' }}">
                                                                        <a href="{{route('create-permissions')}}"
                                                                           class="nav-link permissions-list">
                                                                            <i class="fa fa-caret-right sidebar-icon"
                                                                               aria-hidden="true"></i>
                                                                            <span
                                                                                class="sidebar-text">Create Permission</span>
                                                                        </a>
                                                                    </li>
                                                                @endif
                                                                @if (Gate::allows('permission','view-permission-list'))
                                                                    <li class="nav-item {{ in_array(Request::segment(1) ,['permissions' , 'edit-permissions'])? 'active' : '' }}">
                                                                        <a href="{{route('permissions')}}"
                                                                           class="nav-link permissions-list">
                                                                            <i class="fa fa-caret-right sidebar-icon"
                                                                               aria-hidden="true"></i>
                                                                            <span
                                                                                class="sidebar-text">Permission List</span>
                                                                        </a>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                        </div>
                                                    </li>
                                                    <!-- End Roles & Permissions Section -->

                                                    @php
                                                        use Illuminate\Support\Facades\DB;
                                                        use Illuminate\Support\Facades\Auth;

                                                        // Get the current user's ID and role ID
                                                        $userId = Auth::id();
                                                        $roleId = DB::table('role_user')->where('user_id', $userId)->value('role_id');

                                                        // Get the role name
                                                        $roleName = DB::table('roles')->where('id', $roleId)->value('name');

                                                        // Get the approval level associated with the user's role
                                                        $approvalLevelId = DB::table('approval_levels')->where('level', function($query) use ($roleId) {
                                                        $query->select('display_name')->from('roles')->where('id', $roleId);
                                                        })->value('id');

                                                        // Get the count of events where the user's approval is pending
                                                        /*$pendingTasksCount = DB::table('events')
                                                        ->where('approved', 0) // Event is not fully approved
                                                        ->where('user_id', $userId) // Filter by the current user
                                                        ->where(function($query) use ($approvalLevelId) {
                                                        $query->whereNotIn('ulid', function($subquery) use ($approvalLevelId) {
                                                        $subquery->select('request_ulid')
                                                        ->from('approval_workflows')
                                                        ->where('approval_level_id', $approvalLevelId)
                                                        ->where('approved', 1);
                                                        });
                                                        })
                                                        ->count();*/

                                                        $pendingTasksCount = DB::table('venue_approvers')->where(
                                                        [
                                                        'venue_approvers.approver_id' => $userId,
                                                        'venue_approvers.active' => 1,
                                                        'events.approved' => 0,
                                                        'events.active' => 1
                                                        ])
                                                        ->join('events', 'events.venue', '=', 'venue_approvers.venue_id')
                                                        ->count();

                                                        // Determine the route based on the role
                                                        $route = ($roleName == 'BasicUser') ? 'requester-pending-requests' : 'approver-pending-requests';

                                                        // Basic user needs access to approver-pending-requests if they are the last to approve
                                                        if ($roleName == 'BasicUser') {
                                                        // Check if the user is the last approver
                                                        $lastApprovalLevelId = DB::table('approval_levels')->orderBy('id', 'desc')->value('id');
                                                        if ($approvalLevelId == $lastApprovalLevelId) {
                                                        $route = 'approver-pending-requests';
                                                        }
                                                        }
                                                    @endphp


                                                    <li class="nav-item">
                                                        <a href="{{ route($route) }}"
                                                           class="nav-link d-flex justify-content-between">
<span>
<span class="sidebar-icon">
<svg class="icon icon-xs me-2" fill="currentColor" viewBox="0 0 20 20"
     xmlns="http://www.w3.org/2000/svg">
<path
    d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
</svg>
</span>
<span class="sidebar-text">Approval Tasks</span>
</span>
                                                            <span>
<span class="badge badge-sm bg-secondary ms-1">{{ $pendingTasksCount }}</span>
</span>
                                                        </a>
                                                    </li>

                                                    <li role="separator"
                                                        class="dropdown-divider mt-4 mb-3 border-gray-700"></li>
                                                    <li class="nav-item {{ Request::segment(1) == 'profile' ? 'active' : '' }}">
                                                        <a href="{{route('profile')}}"
                                                           class="nav-link d-flex align-items-center">
<span class="sidebar-icon me-2">
<i class="fa fa-cog" aria-hidden="true"></i>
</span>
                                                            <span class="sidebar-text">Settings</span>
                                                        </a>
                                                    </li>
                                                    {{--<li class="nav-item text-center">
                                                    <a href="/dashboard" class="btn-upgrade-pro">
                                                    <img class="text-center" alt="Image placeholder" width="100" src="/assets/img/illustrations/strath.png">
                                                    </a>
                                                    </li>--}}
        </ul>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(function () {
            const activeItem = document.querySelector('.nav-item.active');

            if (activeItem) {
// Scroll the active item into view, centered in the viewport
                activeItem.scrollIntoView({behavior: 'smooth', block: 'center'});
            }
        }, 1000); // Delay of 1 second
    });
</script>

<script>
    function updatePendingTasksCount() {
// Fetch the page to get the count from the headers
        fetch('{{ url('/') }}')
            .then(response => {
                const count = response.headers.get('X-Pending-Tasks-Count');
                if (count !== null) {
                    document.querySelector('.badge-sm.bg-secondary.ms-1').textContent = count;
                }
            })
            .catch(error => console.error('Error fetching pending tasks count:', error));
    }

    // Call the function periodically
    setInterval(updatePendingTasksCount, 60000);

    // Call it once on page load
    updatePendingTasksCount();
</script>





