<title>{{env('APP_NAME')}} - Appointments</title>
@livewireScripts
@livewireCalendarScripts
<div>
    <div class="row">
        <div class="col-12 col-sm-6 col-xl-4 mb-4">
            <div class="card border-0 shadow">
                <div class="card-body bg-warning">
                    <livewire:appointments-calendar/>
                    <livewire:appointments-calendar
                        year="2019"
                        month="12"
                    />
                </div>
            </div>
        </div>
    </div>
</div>
