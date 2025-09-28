@extends('admin.layout.masterLayout')

@section('title')
    General Settings
@endsection

@section('content')
    <x-content-title heading="General Settings" />

    <div class="card">
        <div class="card-body">
            <form>
                <div class="mb-3">
                    <label for="siteTitle" class="form-label">Site Title</label>
                    <input type="text" class="form-control" id="siteTitle" placeholder="Enter site title" value="GamerZone">
                </div>

                <div class="mb-3">
                    <label for="siteEmail" class="form-label">Contact Email</label>
                    <input type="email" class="form-control" id="siteEmail" placeholder="Enter contact email" value="support@gamerzone.com">
                </div>

                <div class="mb-3">
                    <label for="timezone" class="form-label">Timezone</label>
                    <select class="form-control" id="timezone">
                        <option selected>Asia/Karachi</option>
                        <option>Asia/Dubai</option>
                        <option>America/New_York</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Save Settings</button>
            </form>
        </div>
    </div>
@endsection
