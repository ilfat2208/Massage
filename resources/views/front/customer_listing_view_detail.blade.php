@extends('front.app_page')

@section('content')

<div class="page-banner" >
    <nav>
        <ol class="breadcrumb
            <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
            <li class="breadcrumb-item active">{{ LISTING_DETAIL }}</li>
        </ol>
    </nav>
    </div>

    <div class="page-content">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="user-sidebar">
                        @include('front.customer_sidebar')
                    </div>
                </div>
                <div class="col-md-9">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ LISTING_NAME }} </label>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->listing_name }}
                                </div>
                            </div>
                        </div>
                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ PHONE_NUMBER }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->listing_phone }}
                                </div>
                            </div>
                        </div>

                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ AGE }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->rListingAge->listing_age_name }} лет
                                </div>
                            </div>
                        </div>

                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ HEIGHT }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->listing_height }}
                                </div>
                            </div>
                        </div>


                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ WEIGHT }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->listing_weight }}
                                </div>
                            </div>
                        </div>


                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ BREAST }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->listing_breast }}
                                </div>
                            </div>
                        </div>

                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ NATION }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->listing_nation }}
                                </div>
                            </div>
                        </div>

                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ EYES }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->listing_eyes }}
                                </div>
                            </div>
                        </div>
                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ HAIRS }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->listing_hairs }}
                                </div>
                            </div>
                        </div>
                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ LISTING_DESCRIPTION }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {!! clean(nl2br($listing->listing_description)) !!}
                                </div>
                            </div>
                        </div>

                        <div class=" row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ TYPE }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    @if ($listing->listing_type == 'Massage')
                                    {{ MASSAGE }}
                                    @else
                                    {{ GIRL }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Выезд 1 час:</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->outside_1_hour_price }} {{ session()->get('currency_symbol') }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Выезд 2 часа:</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->outside_2_hours_price }} {{ session()->get('currency_symbol') }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Выезд ночь:</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->outside_night_price }} {{ session()->get('currency_symbol') }}
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Апартаменты 1 час:</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->appart_1_hour_price }} {{ session()->get('currency_symbol') }}
                                </div>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Апартаменты 2 часа:</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->appart_2_hours_price }} {{ session()->get('currency_symbol') }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Апартаменты ночь:</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->appart_night_price }} {{ session()->get('currency_symbol') }}
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ LOCATION }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {{ $listing->rListingLocation->listing_location_name }}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ ADDRESS }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    {!! clean(nl2br($listing->listing_address)) !!}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ FEATURED_PHOTO }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    <img src="{{ asset('uploads/listing_featured_photos/'.$listing->listing_featured_photo) }}" class="w-200" alt="">
                                </div>
                            </div>
                        </div>
                        <h4 class="mt_30">{{ PHOTOS }}</h4>
                        <div class="row">
                            @if($listing_photos->isEmpty())
                                <div class="col-md-12">
                                    <span class="text-danger">{{ NO_RESULT_FOUND }}</span>
                                </div>
                            @else
                                @foreach($listing_photos as $row)
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <div>
                                                <img src="{{ asset('uploads/listing_photos/'.$row->photo) }}" class="w-100-p listing-photo-item" alt="">
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                        <h4 class="mt_30">{{ OPENING_HOUR }}</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for=""><b>{{ MONDAY }}</b></label>
                                    <div>
                                        {{ $listing->listing_oh_monday }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for=""><b>{{ TUESDAY }}</b></label>
                                    <div>
                                        {{ $listing->listing_oh_tuesday }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for=""><b>{{ WEDNESDAY }}</b></label>
                                    <div>
                                        {{ $listing->listing_oh_wednesday }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for=""><b>{{ THURSDAY }}</b></label>
                                    <div>
                                        {{ $listing->listing_oh_thursday }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for=""><b>{{ FRIDAY }}</b></label>
                                    <div>
                                        {{ $listing->listing_oh_friday }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for=""><b>{{ SATURDAY }}</b></label>
                                    <div>
                                        {{ $listing->listing_oh_saturday }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for=""><b>{{ SUNDAY }}</b></label>
                                    <div>
                                        {{ $listing->listing_oh_sunday }}
                                    </div>
                                </div>
                            </div>
                        </div>


                        <h4 class="mt_30"><b>{{ SOCIAL_MEDIA }}</b></h4>
                        <div class="row">

                            @if($listing_social_items->isEmpty())
                                <div class="col-md-12">
                                    <span class="text-danger">{{ NO_RESULT_FOUND }}</span>
                                </div>
                            @else
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            @foreach($listing_social_items as $row)
                                                <tr>
                                                    <td>
                                                        @if($row->social_icon == 'Facebook')
                                                            @php $icon_code = 'fab fa-facebook-f'; @endphp

                                                        @elseif($row->social_icon == 'Twitter')
                                                            @php $icon_code = 'fab fa-twitter'; @endphp

                                                        @elseif($row->social_icon == 'LinkedIn')
                                                            @php $icon_code = 'fab fa-linkedin-in'; @endphp

                                                        @elseif($row->social_icon == 'YouTube')
                                                            @php $icon_code = 'fab fa-youtube'; @endphp

                                                        @elseif($row->social_icon == 'Pinterest')
                                                            @php $icon_code = 'fab fa-pinterest-p'; @endphp

                                                        @elseif($row->social_icon == 'GooglePlus')
                                                            @php $icon_code = 'fab fa-google-plus-g'; @endphp

                                                        @elseif($row->social_icon == 'Instagram')
                                                            @php $icon_code = 'fab fa-instagram'; @endphp

                                                        @endif
                                                        <i class="{{ $icon_code }}"></i>
                                                    </td>
                                                    <td>{{ $row->social_url }}</td>
                                                </tr>
                                            @endforeach
                                        </table>
                                    </div>
                                </div>
                            @endif

                        </div>



                        <h4 class="mt_30">{{ AMENITIES }}</h4>
                        <div class="row pl_30">
                            @if($amenity->isEmpty())
                                <span class="text-danger">{{ NO_RESULT_FOUND }}</span>
                            @else
                            <ol>
                            @php $i=0; @endphp
                            @foreach($amenity as $row)
                                @php $i++; @endphp
                                @if(in_array($row->id,$existing_amenities_array))
                                <li>
                                    {{ $row->amenity_name }}
                                </li>
                                @endif
                            @endforeach
                            </ol>
                            @endif
                        </div>

                        <h4 class="mt_30">{{ DOPS }}</h4>
                        <div class="row pl_30">
                            @if($dop->isEmpty())
                                <span class="text-danger">{{ NO_RESULT_FOUND }}</span>
                            @else
                            <ol>
                            @php $i=0; @endphp
                            @foreach($dop as $row)
                                @php $i++; @endphp
                                @if(in_array($row->id,$existing_dops_array))
                                <li>
                                    {{ $row->dop_name }}
                                </li>
                                @endif
                            @endforeach
                            </ol>
                            @endif

                        </div>


                        <h4 class="mt_30">{{ MASSAGES }}</h4>
                        <div class="row pl_30">
                            @if($massage->isEmpty())
                                <span class="text-danger">{{ NO_RESULT_FOUND }}</span>
                            @else
                            <ol>
                            @php $i=0; @endphp
                            @foreach($massage as $row)
                                @php $i++; @endphp
                                @if(in_array($row->id,$existing_massages_array))
                                <li>
                                    {{ $row->massage_name }}
                                </li>
                                @endif
                            @endforeach
                            </ol>
                            @endif
                        </div>

                        <h4 class="mt_30">{{ STRIPTIZES }}</h4>
                        <div class="row pl_30">
                            @if($massage->isEmpty())
                                <span class="text-danger">{{ NO_RESULT_FOUND }}</span>
                            @else
                            <ol>
                            @php $i=0; @endphp
                            @foreach($striptise as $row)
                                @php $i++; @endphp
                                @if(in_array($row->id,$existing_striptises_array))
                                <li>
                                    {{ $row->striptise_name }}
                                </li>
                                @endif
                            @endforeach
                            </ol>
                            @endif
                        </div>

                        <h4 class="mt_30">{{ BDSMS }}</h4>
                        <div class="row pl_30">
                            @if($massage->isEmpty())
                                <span class="text-danger">{{ NO_RESULT_FOUND }}</span>
                            @else
                            <ol>
                            @php $i=0; @endphp
                            @foreach($bdsm as $row)
                                @php $i++; @endphp
                                @if(in_array($row->id,$existing_bdsms_array))
                                <li>
                                    {{ $row->bdsm_name }}
                                </li>
                                @endif
                            @endforeach
                            </ol>
                            @endif
                        </div>


                        <h4 class="mt_30">{{ EXTRIMES }}</h4>
                        <div class="row pl_30">
                            @if($massage->isEmpty())
                                <span class="text-danger">{{ NO_RESULT_FOUND }}</span>
                            @else
                            <ol>
                            @php $i=0; @endphp
                            @foreach($extrime as $row)
                                @php $i++; @endphp
                                @if(in_array($row->id,$existing_extrimes_array))
                                <li>
                                    {{ $row->extrime_name }}
                                </li>
                                @endif
                            @endforeach
                            </ol>
                            @endif
                        </div>




                </div>
            </div>
        </div>
    </div>


@endsection
