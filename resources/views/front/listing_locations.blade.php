@extends('front.app_page')

@section('content')

    <div class="page-banner">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
                <li class="breadcrumb-item active">{{ $listing_location_page_data->name }}</li>
            </ol>
        </nav>
    </div>

    <div class="page-content popular-city">
        <div class="container">
            <div class="row">
                @foreach($orderwise_listing_locations as $row)
                    @if($row->total == '')
                        @php $row->total = 0; @endphp
                    @endif
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="popular-city-item effect-item">

                            <div class="text">
                                <h4>{{ $row->listing_location_name }}</h4>
                                @php
                                    $qty = 0;
                                    $locationProperties = App\Models\Listing::where('listing_location_id', $row->id)->where('listing_status','Active')->get();
                                    foreach ($locationProperties as $key => $brandListing) {
                                        if($brandListing->user_id == 0){
                                            $activePackage = App\Models\PackagePurchase::where('user_id',$brandListing->user_id)->where('currently_active',1)->first();
                                            if($activePackage->package_end_date >= date('Y-m-d')){
                                                $qty += 1;
                                            }
                                        }else{
                                            $qty += 1;
                                        }
                                    }
                                @endphp
                                <p>{{ $qty }} {{ ITEMS }}</p>
                            </div>
                            <a href="{{ route('front_listing_location_detail',$row->listing_location_slug) }}"></a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

@endsection
