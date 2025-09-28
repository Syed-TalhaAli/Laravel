@extends('admin.layout.masterLayout')

@section('title')
    Banner Settings
@endsection

@section('content')
    <x-content-title heading="Banner Settings" />

    <div class="card">
        <div class="card-body">
            <form>
                <div class="mb-3">
                    <label for="homeBanner" class="form-label">Home Banner Image</label>
                    <input type="file" class="form-control" id="homeBanner">
                </div>

                <div class="mb-3">
                    <label for="homeBannerText" class="form-label">Banner Heading</label>
                    <input type="text" class="form-control" id="homeBannerText" placeholder="Enter banner heading" value="Level Up Your Game!">
                </div>

                <div class="mb-3">
                    <label for="bannerStatus" class="form-label">Status</label>
                    <select class="form-control" id="bannerStatus">
                        <option selected>Active</option>
                        <option>Inactive</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Save Banner</button>
            </form>
        </div>
    </div>
@endsection
