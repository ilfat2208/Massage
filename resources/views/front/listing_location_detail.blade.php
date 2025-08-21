@extends('front.app_page')

@section('content')

    <div class="page-banner">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
                <li class="breadcrumb-item"><a href="{{ route('front_listing_location_all') }}">{{ $listing_location_page_data->name }}</a></li>
                <li class="breadcrumb-item active">{{ $listing_location_detail->listing_location_name }}</li>
            </ol>
        </nav>
    </div>

    <div class="page-content">
        <div class="container">
            <div class="row listing pt_0 pb_0">

                @if($listing_items->isEmpty())
                    <div class="text-danger">
                        {{ NO_RESULT_FOUND }}
                    </div>
                @else
                    @foreach($listing_items as $row)

                    @if($row->user_id ==0)
                        @php
                            $t_data = \App\Models\PackagePurchase::where('user_id',$row->user_id)->where('currently_active',1)->first();
                        @endphp
                        @if($t_data->package_end_date < date('Y-m-d'))
                            @continue
                        @endif
                    @endif

                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="listing-item effect-item item" itemscope itemtype="http://schema.org/Person">

                                <div class="photo image-effect">
                                    @if($row->is_vip == 'Yes')
                                        <div class="vip"></div>
                                    @endif
                                    <div class="item-photos">
                                        @php
                                        $listing_photos = \App\Models\ListingPhoto::where('listing_id', $row->id)->limit('3')->get();
                                        @endphp
                                        <div class="js-bigImg" itemprop="image">
                                            <a class="js-bigImg" itemprop="image" href="{{ route('front_listing_detail',$row->listing_slug) }}">
                                                <img class="big-photo" src="{{ asset('uploads/listing_featured_photos/'.$row->listing_featured_photo) }}"  alt="{{ $row->listing_name }}" class="img-fluid img-product">
                                            </a>
                                        </div>
                                        @if($listing_photos->isEmpty())
                                        @else
                                        <ul class="thumbs">
                                        @foreach($listing_photos as $lphoto)
                                        <li  class=""><img  src="{{ asset('images/camera.png') }}" data-src="{{ asset('uploads/listing_photos/'.$lphoto->photo) }}" alt="{{ $row->listing_name }}" style=" width:17px; height:24px;" ></li>
                                        @endforeach
                                        </ul>
                                        @endif
                                    </div>
                                    <div class="info-bl">
                                        <div class="info-bl_text" itemprop="description">
                                            {!! clean(nl2br($row->listing_description)) !!}
                                        </div>
                                    </div>
                                    <div class="brand">
                                        <a href="{{ route('front_listing_age_detail',$row->rListingAge->listing_age_slug) }}">{{ $row->rListingAge->listing_age_name }} лет</a>
                                    </div>
                                    <div class="wishlist">
                                        <a href="{{ route('front_add_wishlist',$row->id) }}"><i class="fas fa-heart"></i></a>
                                    </div>

                                    @if($row->is_featured == 'Yes')
                                      <div class="featured-text">{{ FEATURED }}</div>
                                    @endif

                                </div>
                                <div class="text">

                                    <div class="item-name">
                                        <div class="info-ico"></div>
                                        <a itemprop="url" href="{{ route('front_listing_detail',$row->listing_slug) }}">
                                            <div class="name" itemprop="name">{{ $row->listing_name }}</div>
                                            <meta itemprop="gender" content="Female">
                                            <div class="years">
                                                {{ $row->rListingAge->listing_age_name }}лет
                                            </div>
                                            @php
                                            $year = $row->rListingAge->listing_age_name;
                                            $years = intval(date('Y', strtotime('-'.$year.' years')));
                                            @endphp
                                            <meta itemprop="birthDate"  content="{{$years}}" >

                                        </a>
                                    </div>






                                    <div class="item-desc">
                                        <ul class="item-desc_list">
                                            <li itemprop="height" itemscope="" itemtype="http://schema.org/QuantitativeValue">{{ HEIGHT }}
                                                @if (isset($row->listing_height))
                                                <span itemprop="value">{{ $row->listing_height }}</span>
                                                <span>см</span>
                                                <meta itemprop="unitCode" content="CMT">
                                                @else
                                                -
                                                @endif
                                            </li>
                                            <li itemprop="weight" itemscope="" itemtype="http://schema.org/QuantitativeValue">{{ WEIGHT }}
                                                @if (isset($row->listing_weight))
                                                <span itemprop="value">{{ $row->listing_weight }}</span><span>кг<meta itemprop="unitCode" content="KGM"></span>
                                                @else
                                                -
                                                @endif
                                            </li>
                                            <li>{{ BREAST }}
                                                @if (isset($row->listing_breast))
                                                <span>{{ $row->listing_breast }}</span>
                                                @else
                                                -
                                                @endif
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="item-price_bl" itemprop="makesOffer" itemscope="" itemtype="http://schema.org/Offer">
                                        <table class="item-price">
                                            <tbody>
                                                <tr>
                                                    <th class="td_1"></th>
                                                    <th class="td_2 title">Выезд</th>
                                                    <th class="td_2 title">Апартаменты</th>
                                                </tr>
                                                <tr>
                                                    <td class="td_1 title">1 час:</td>
                                                    <td class="td_2">
                                                        @if($row->outside_1_hour_price != '')
                                                        <span itemprop="price">{{ number_format($row->outside_1_hour_price) }} </span>
                                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                                        @else
                                                        <span itemprop="price">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="td_2">
                                                        @if($row->appart_1_hour_price != '')
                                                        <span itemprop="price">{{ number_format($row->appart_1_hour_price) }} </span>
                                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                                        @else
                                                        <span itemprop="price">-</span>
                                                        @endif
                                                    </td>
                                               </tr>

                                                <tr>
                                                    <td class="td_1 title">2 часа:</td>
                                                    <td class="td_2">
                                                        @if($row->outside_2_hours_price != '')
                                                        <span itemprop="price">{{ number_format($row->outside_2_hours_price) }} </span>
                                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                                        @else
                                                        <span itemprop="price">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="td_2">
                                                        @if($row->appart_2_hours_price != '')
                                                        <span itemprop="price">{{ number_format($row->appart_2_hours_price) }} </span>
                                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                                        @else
                                                        <span itemprop="price">-</span>
                                                        @endif
                                                    </td>
                                                </tr>

                                               </tr>
                                               <tr>

                                                    <tr>
                                                        <td class="td_1 title">ночь:</td>
                                                        <td class="td_2">
                                                            @if($row->outside_night_price != '')
                                                            <span itemprop="price">{{ number_format($row->outside_night_price) }} </span>
                                                            <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                                            @else
                                                            <span itemprop="price">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="td_2">
                                                            @if($row->appart_night_price != '')
                                                            <span itemprop="price">{{ number_format($row->appart_night_price) }} </span>
                                                            <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                                            @else
                                                            <span itemprop="price">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                               </tr>
                                            </tbody>

                                        </table>
                                    </div>

                                    <div class="location">
                                        <a href="{{ route('front_listing_location_detail',$row->rListingLocation->listing_location_slug) }}"><i class="fas fa-map-marker-alt"></i> {{ $row->rListingLocation->listing_location_name }}</a>
                                    </div>
                                    <div class="contact">
                                        <a href="tel:{{ $row->listing_phone }}" rel="nofollow"><i class="fas fa-phone"></i>{{ $row->listing_phone }}</a>
                                    </div>

                                    @php
                                        $count=0;
                                        $total_number = 0;
                                        $overall_rating = 0;
                                        $reviews = \App\Models\Review::where('listing_id',$row->id)->get();
                                    @endphp

                                    @if($reviews->isEmpty())

                                    @else

                                    @foreach($reviews as $item)
                                        @php
                                            $count++;
                                            $total_number = $total_number + $item->rating;
                                        @endphp
                                    @endforeach

                                    @php
                                        $overall_rating = $total_number/$count;
                                    @endphp

                                    @if($overall_rating>0 && $overall_rating<=1)
                                        @php $overall_rating = 1; @endphp

                                    @elseif($overall_rating>1 && $overall_rating<=1.5)
                                        @php $overall_rating = 1.5; @endphp

                                    @elseif($overall_rating>1.5 && $overall_rating<=2)
                                        @php $overall_rating = 2; @endphp

                                    @elseif($overall_rating>2 && $overall_rating<=2.5)
                                        @php $overall_rating = 2.5; @endphp

                                    @elseif($overall_rating>2.5 && $overall_rating<=3)
                                        @php $overall_rating = 3; @endphp

                                    @elseif($overall_rating>3 && $overall_rating<=3.5)
                                        @php $overall_rating = 3.5; @endphp

                                    @elseif($overall_rating>3.5 && $overall_rating<=4)
                                        @php $overall_rating = 4; @endphp

                                    @elseif($overall_rating>4 && $overall_rating<=4.5)
                                        @php $overall_rating = 4.5; @endphp

                                    @elseif($overall_rating>4.5 && $overall_rating<=5)
                                        @php $overall_rating = 5; @endphp

                                    @endif

                                    @endif

                                    <div class="review">
                                        @if($overall_rating == 5)
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        @elseif($overall_rating == 4.5)
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        @elseif($overall_rating == 4)
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        @elseif($overall_rating == 3.5)
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                            <i class="far fa-star"></i>
                                        @elseif($overall_rating == 3)
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        @elseif($overall_rating == 2.5)
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        @elseif($overall_rating == 2)
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        @elseif($overall_rating == 1.5)
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        @elseif($overall_rating == 1)
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        @elseif($overall_rating == 0)
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        @endif
                                        <span>({{ $count }} {{ REVIEWS }})</span>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach

                    <div class="col-md-12">
                        {{ $listing_items->links() }}
                    </div>

                @endif

            </div>
        </div>
    </div>

@endsection
