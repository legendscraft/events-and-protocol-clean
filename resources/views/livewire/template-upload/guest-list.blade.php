<div class="container-fluid">
    <!-- ... Existing code ... -->
    <div class="py-4 page-header">
        <!-- ... Existing code ... -->
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow">
                <div class="card-body">
                    <h2 class="h5 mb-4">Guest List</h2>
                    <table class="table table-striped"> <!-- Added 'table-striped' class for striped rows -->
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Surname</th>
                            <th>Other Names</th>
                            <th>ID/Passport Number</th>
                            <th>Phone Number</th>
                            <th>Vehicle No Plate</th>
                            <th>Is VIP</th>
                            <th>Event ID</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($guests as $guest)
                            <tr>
                                <td>{{ $guest->id }}</td>
                                <td>{{ $guest->surname }}</td>
                                <td>{{ $guest->other_names }}</td>
                                <td>{{ $guest->id_passport_number }}</td>
                                <td>{{ $guest->phone_number }}</td>
                                <td>{{ $guest->vehicle_no_plate }}</td>
                                <td>{{ $guest->is_vip == 1 ? 'Yes' : 'No' }}</td>
                                <td>
                                    @if($guest->event)
                                        {{ $guest->event->title }}
                                    @else
                                        Unknown Event
                                    @endif
                                </td>
                                <td>{{ $guest->created_at }}</td>
                                <td>{{ $guest->updated_at }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 255, 0.05); /* Light blue color for striped rows */
    }
</style>
