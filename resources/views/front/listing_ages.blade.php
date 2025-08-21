@extends('front.app_page')

@section('content')

<div class="page-banner">
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
            <li class="breadcrumb-item active">{{ $listing_age_page_data->name }}</li>
        </ol>
    </nav>
</div>


<div class="page-content popular-city">
    <div class="container">
        <div class="row">
            @foreach($orderwise_listing_ages as $row)
                @if($row->total == '')
                    @php $row->total = 0; @endphp
                @endif
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="popular-city-item effect-item">

                        <div class="text">
                            <h4>{{ $row->listing_age_name }}</h4>
                            @php
                                $qty = 0;
                                $brandProperties = App\Models\Listing::where('listing_age_id', $row->id)->where('listing_status','Active')->get();
                                foreach ($brandProperties as $key => $brandProperty) {
                                    if($brandProperty->user_id == 0){
                                        $activePackage = App\Models\PackagePurchase::where('user_id',$brandProperty->user_id)->where('currently_active',1)->first();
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
                        <a href="{{ route('front_listing_age_detail',$row->listing_age_slug) }}"></a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
