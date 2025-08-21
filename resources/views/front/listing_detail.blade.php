@extends('front.app_page')

@section('content')

<script type='text/javascript' src='https://platform-api.sharethis.com/js/sharethis.js#property=6538c7fa1ce419001afe75b3&product=inline-follow-buttons' async='async'></script>

<div class="container">
    <div class="page-banner">
        <nav>
            <ol class="breadcrumb ">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ url('listing-result') }}" >{{ MENU_LISTING }}</a>
                </li>
                <li class="breadcrumb-item active">{{ $detail->listing_name }}</li>
            </ol>
        </nav>
    </div>

    <div class="row">


        @include('front.app_sidebar')
        <div class="col-lg-9 col-md-12 col-sm-12">
            <div class="listing-page profile page-content" id="cck12286_mainbody">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-4">

                         <div class="profile">
                            <div class="profile-gallery">
                                <div class="profile-gallery_top js-bigImg">
                                    <div class="vip-special"></div>
                                    <a href="{{ asset('uploads/listing_featured_photos/'.$detail->listing_featured_photo)  }}" class="swipebox magnific">
                                        <img class="profile-bigImage" src="{{ asset('uploads/listing_featured_photos/'.$detail->listing_featured_photo)  }}" alt="Проститутка Бишкека {{ $detail->listing_name }}" title="Проститутка Бишкека {{ $detail->listing_name }}">
                                    </a>
                                    <div class="item-label">
                                        <div class="label_photo" data-tooltip="Фотографии настоящие"></div>
                                    </div>
                                </div>
                                @if(!$listing_photos->isEmpty())
                                <ul class="profile-thumbs">
                                    @foreach($listing_photos as $row)
                                    <li class="">
                                        <img src="{{ asset('uploads/listing_photos/'.$row->photo) }}" data-src="{{ asset('uploads/listing_photos/'.$row->photo) }}" data-origin="{{ asset('uploads/listing_photos/'.$row->photo) }}" width="32" height="42" alt="{{ $detail->listing_name }}">
                                    </li>
                                    @endforeach
                                </ul>
                                @endif
                            </div>
                         </div>

                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-8">
                        <div class="profile-info">
                            <div class="listing-items">

                                <a href="{{ route('front_add_wishlist',$detail->id) }}">
                                    <i class="fas fa-heart"></i>
                                </a>
                                <a href="" data-toggle="modal" data-target="#send_message_modal">
                                    <i class="far fa-envelope"></i>
                                </a>

                                <!-- Send Message Modal -->
                                <div class="modal fade modal_listing_detail" id="send_message_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">{{ SEND_MESSAGE }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('front_listing_detail_send_message') }}" method="post">
                                                    @csrf
                                                    <input type="hidden" name="listing_name" value="{{ $detail->listing_name }}">
                                                    <input type="hidden" name="listing_slug" value="{{ $detail->listing_slug }}">
                                                    <input type="hidden" name="agent_name" value="{{ $agent_detail->name }}">
                                                    <input type="hidden" name="agent_email" value="{{ $agent_detail->email }}">
                                                    <div class="form-group">
                                                        <label for="">{{ NAME }}</label>
                                                        <div>
                                                            <input type="text" name="name" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">{{ EMAIL }}</label>
                                                        <div>
                                                            <input type="email" name="email" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">{{ PHONE }}</label>
                                                        <div>
                                                            <input type="text" name="phone" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">{{ MESSAGE }}</label>
                                                        <div>
                                                            <textarea name="message" class="form-control h-100" cols="30" rows="10" required></textarea>
                                                        </div>
                                                    </div>
                                                    @if($g_setting->google_recaptcha_status == 'Show')
                                                        <div class="form-group">
                                                            <div class="g-recaptcha" data-sitekey="{{ $g_setting->google_recaptcha_site_key }}"></div>
                                                        </div>
                                                    @endif
                                                    <div class="form-group">
                                                        <div>
                                                            <button type="submit" class="btn btn-success">{{ SEND_MESSAGE }}</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- // Send Message Modal -->


                                <a href="" data-toggle="modal" data-target="#report_modal">
                                    <i class="far fa-flag"></i>
                                </a>


                                <!-- Report Modal -->
                                <div class="modal fade modal_listing_detail" id="report_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">{{ SUBMIT_REPORT }}</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('front_listing_detail_report_listing') }}" method="post">
                                                    @csrf
                                                    <input type="hidden" name="listing_name" value="{{ $detail->listing_name }}">
                                                    <input type="hidden" name="listing_slug" value="{{ $detail->listing_slug }}">
                                                    <div class="form-group">
                                                        <label for="">{{ NAME }}</label>
                                                        <div>
                                                            <input type="text" name="name" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">{{ EMAIL }}</label>
                                                        <div>
                                                            <input type="email" name="email" class="form-control" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">{{ PHONE }}</label>
                                                        <div>
                                                            <input type="text" name="phone" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="">{{ MESSAGE }}</label>
                                                        <div>
                                                            <textarea name="message" class="form-control h-100" cols="30" rows="10" required></textarea>
                                                        </div>
                                                    </div>
                                                    @if($g_setting->google_recaptcha_status == 'Show')
                                                        <div class="form-group">
                                                            <div class="g-recaptcha" data-sitekey="{{ $g_setting->google_recaptcha_site_key }}"></div>
                                                        </div>
                                                    @endif
                                                    <div class="form-group">
                                                        <div>
                                                            <button type="submit" class="btn btn-success">{{ SUBMIT_REPORT }}</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- // Report Modal -->


                            </div>
                            <div class="profile-meta">
                                <h2 class="name">{{ $detail->listing_name }}</h2>
                                <h2 class="years">{{ $detail->rListingAge->listing_age_name }} лет</h2>
                            </div>
                            <div class="profile-contacts  full-ver">
                                <span itemprop="telephone">
                                  <a class="tel" href="tel:{{ $detail->listing_phone }}" rel="nofollow">{{ $detail->listing_phone }}</a>
                                </span>

                            </div>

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
                                 <span>({{ count($reviews) }} {{ REVIEWS }})</span>
                             </div>


                            <div class="profile-desc">

                                {!! clean(nl2br($detail->listing_description)) !!}
                            </div>
                            <ul class="profile-mainInfo">

                                <li itemprop="height" itemscope itemtype="http://schema.org/QuantitativeValue">
                                    <span class="mi-l">{{ HEIGHT }}</span>
                                    @if (isset($detail->listing_height))
                                    <span class="mi-r" itemprop="value">{{ $detail->listing_height }} см</span>
                                    <meta itemprop="unitCode" content="CMT">
                                    @else

                                    @endif

                                </li>
                                <li itemprop="weight" itemscope itemtype="http://schema.org/QuantitativeValue">
                                    <span class="mi-l">{{ WEIGHT }}</span>
                                    @if (isset($detail->listing_weight))
                                    <span class="mi-r" itemprop="value">{{ $detail->listing_weight }}кг</span>
                                    <meta itemprop="unitCode" content="KGM">
                                    @else

                                    @endif

                                </li>
                                <li>
                                    <span class="mi-l">{{ BREAST }}</span>
                                    <span class="mi-r">{{ $detail->listing_breast }}</span>
                                </li>
                                <li>
                                    <span class="mi-l">{{ EYES }}</span>
                                    <span class="mi-r">{{ $detail->listing_eyes }}</span>
                                </li>
                                <li>
                                    <span class="mi-l">{{ NATION }}</span>
                                    <span class="mi-r">{{ $detail->listing_nation }}</span>
                                </li>
                                <li>
                                    <span class="mi-l">{{ HAIRS }}</span>
                                    <span class="mi-r">{{ $detail->listing_hairs }}</span>
                                </li>
                                <li>
                                    <span class="mi-l">{{ TYPE }} </span>
                                    <span class="mi-r">
                                        @if ($detail->listing_type == 'Massage')
                                        {{ MASSAGE }}
                                        @else
                                        {{ GIRL }}
                                        @endif
                                    </span>
                                </li>

                                <li>
                                    <span class="mi-l">{{ LISTING }}</span>
                                    <span class="mi-r">№{{ $detail->id }}</span>
                                </li>

                               <li><span class="mi-l">{{ LISTING_LOCATION_COLON }}</span> <span  class="mi-r"> {{ $detail->rListingLocation->listing_location_name }}</span></li>
                               <li><span class="mi-l">{{ ADDRESS }}</span> <span  class="mi-r">{!! nl2br($detail->listing_address) !!}</span></li>

                            </ul>
                            <table class="profile-price" itemprop="makesOffer" itemscope="" itemtype="http://schema.org/Offer">
                               <tbody>
                                 <tr>
                                   <th>Время</th>
                                   <th>Выезд</th>
                                   <th>Апартаменты</th>
                                 </tr>
                                 <tr>
                                    <td class="td_title">1 час</td>
                                    <td>
                                        @if($detail->outside_1_hour_price != '')
                                        <span itemprop="price">
                                            {{ $detail->outside_1_hour_price }}
                                        </span>
                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                        @else
                                        <span itemprop="price">-</span>
                                        @endif

                                    </td>
                                    <td>
                                        @if($detail->appart_1_hour_price != '')
                                        <span itemprop="price">
                                            {{ $detail->appart_1_hour_price }}
                                        </span>
                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                        @else
                                        <span itemprop="price">-</span>
                                        @endif

                                    </td>
                                </tr>
                                <tr>
                                    <td class="td_title">2 часа</td>
                                    <td>
                                        @if($detail->outside_2_hours_price != '')
                                        <span itemprop="price">
                                            {{ $detail->outside_2_hours_price }}
                                        </span>
                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                        @else
                                        <span itemprop="price">-</span>
                                        @endif

                                    </td>
                                    <td>
                                        @if($detail->appart_2_hours_price != '')
                                        <span itemprop="price">
                                            {{ $detail->appart_2_hours_price }}
                                        </span>
                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                        @else
                                        <span itemprop="price">-</span>
                                        @endif

                                    </td>
                                </tr>
                                <tr>
                                    <td class="td_title">ночь</td>
                                    <td>
                                        @if($detail->outside_night_price != '')
                                        <span itemprop="price">
                                            {{ $detail->outside_night_price }}
                                        </span>
                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                        @else
                                        <span itemprop="price">-</span>
                                        @endif

                                    </td>
                                    <td>
                                        @if($detail->appart_night_price != '')
                                        <span itemprop="price">
                                            {{ $detail->appart_night_price }}
                                        </span>
                                        <span itemprop="priceCurrency" content="KZT"> {{ session()->get('currency_symbol') }}</span>
                                        @else
                                        <span itemprop="price">-</span>
                                        @endif

                                    </td>
                                </tr>
                               </tbody>
                            </table>

                            @if($detail->listing_oh_monday != '' || $detail->listing_oh_tuesday != '' || $detail->listing_oh_wednesday != '' || $detail->listing_oh_thursday != '' || $detail->listing_oh_friday != '' || $detail->listing_oh_saturday != '' || $detail->listing_oh_sunday != '')
                            <div class="ls-widget">
                                <h2>{{ OPENING_HOUR }}</h2>
                                <div class="openning-hour">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tr>
                                                <td>{{ MONDAY }}</td>
                                                <td>{{ $detail->listing_oh_monday }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ TUESDAY }}</td>
                                                <td>{{ $detail->listing_oh_tuesday }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ WEDNESDAY }}</td>
                                                <td>{{ $detail->listing_oh_wednesday }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ THURSDAY }}</td>
                                                <td>{{ $detail->listing_oh_thursday }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ FRIDAY }}</td>
                                                <td>{{ $detail->listing_oh_friday }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ SATURDAY }}</td>
                                                <td>{{ $detail->listing_oh_saturday }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ SUNDAY }}</td>
                                                <td>{{ $detail->listing_oh_sunday }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            @endif
                            <div class="key-phrase"> Большинство фотографий не соответствуют действительности. Будьте бдительны. Внимание, не отправляйте никому предоплату!</div>

                            @if(!$listing_social_items->isEmpty())
                            <div class="social">
                                <ul>
                                    @foreach($listing_social_items as $row)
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
                                    <li>
                                        <a href="{{ $row->social_url }}"><i class="{{ $icon_code }}"></i></a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif
                        </div>
                    </div>

                </div>


                <div class="gap"></div>
                <div class="services-all">
                    <ul class="services-list" itemprop="makesOffer" itemscope="" itemtype="http://schema.org/Offer">
                        @if(!$listing_amenities->isEmpty())
                        <li class="services-box">
                          <div class="services-title"> {{ AMENITIES }}</div>
                          <ul class="services" itemprop="description">
                            @foreach($listing_amenities as $row)
                            @php
                            $res = DB::table('amenities')->where('id',$row->amenity_id)->first();
                            @endphp
                            <li><i class="fas fa-check-square"></i> {{ $res->amenity_name }}</li>
                            @endforeach
                          </ul>
                        </li>
                        @endif
                        @if(!$listing_dops->isEmpty())
                        <li class="services-box">
                          <div class="services-title"> {{ DOPS }}</div>
                          <ul class="services" itemprop="description">
                            @foreach($listing_dops as $row)
                            @php
                            $res = DB::table('dops')->where('id',$row->dop_id)->first();
                            @endphp
                            <li><i class="fas fa-check-square"></i> {{ $res->dop_name }}</li>
                            @endforeach
                          </ul>
                        </li>
                        @endif
                        @if(!$listing_massages->isEmpty())
                        <li class="services-box">
                          <div class="services-title"> {{ MASSAGES }}</div>
                          <ul class="services" itemprop="description">
                            @foreach($listing_massages as $row)
                            @php
                            $res = DB::table('massages')->where('id',$row->massage_id)->first();
                            @endphp
                            <li><i class="fas fa-check-square"></i> {{ $res->massage_name }}</li>
                            @endforeach
                          </ul>
                        </li>
                        @endif


                    </ul>
                    <ul class="services-list">
                        @if(!$listing_bdsm->isEmpty())
                        <li class="services-box">
                          <div class="services-title"> {{ BDSMS }}</div>
                          <ul class="services" itemprop="description">
                            @foreach($listing_bdsm as $row)
                            @php
                            $res = DB::table('bdsms')->where('id',$row->bdsm_id)->first();
                            @endphp
                            <li><i class="fas fa-check-square"></i> {{ $res->bdsm_name }}</li>
                            @endforeach
                          </ul>
                        </li>
                        @endif
                        @if(!$listing_striptises->isEmpty())
                        <li class="services-box">
                          <div class="services-title"> {{ STRIPTIZES }}</div>
                          <ul class="services" itemprop="description">
                            @foreach($listing_striptises as $row)
                            @php
                            $res = DB::table('striptises')->where('id',$row->striptise_id)->first();
                            @endphp
                            <li><i class="fas fa-check-square"></i> {{ $res->striptise_name }}</li>
                            @endforeach
                          </ul>
                        </li>
                        @endif

                        @if(!$listing_extrimes->isEmpty())
                        <li class="services-box">
                          <div class="services-title"> {{ EXTRIMES }}</div>
                          <ul class="services" itemprop="description">
                            @foreach($listing_extrimes as $row)
                            @php
                            $res = DB::table('extrimes')->where('id',$row->extrime_id)->first();
                            @endphp
                            <li><i class="fas fa-check-square"></i> {{ $res->extrime_name }}</li>
                            @endforeach
                          </ul>
                        </li>
                        @endif

                    </ul>
                </div>


                <div class="gap"></div>
                <h2>{{ REVIEWS }} ({{ count($reviews) }})</h2>

                <div class="review-overall">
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
                    </div>
                    <div class="total">
                        @if(count($reviews) != 0)
                            ({{ OVERALL }} {{ $overall_rating }} {{ OUT_OF_5 }})
                        @else
                            ({{ OVERALL }} 0 {{ OUT_OF_5 }})
                        @endif
                    </div>
                </div>


                <div class="reviews">

                    @if($reviews->isEmpty())
                    <span class="text-danger">{{ NO_REVIEW_FOUND }}</span>
                    @else
                    @foreach($reviews as $item)
                        @if($item->agent_type=="Customer")
                            @php
                                $u_detail = DB::table('users')->where('id',$item->agent_id)->first();
                            @endphp
                        @else
                            @php
                                $u_detail = DB::table('admins')->where('id',$item->agent_id)->first();
                            @endphp
                        @endif
                    <div class="row item">
                        <div class="col-md-12 col-lg-2">
                            <div class="photo">
                                @if($u_detail->photo == '')
                                    <img src="{{ asset('uploads/user_photos/default_photo.jpg') }}" alt="">
                                @else
                                    <img src="{{ asset('uploads/user_photos/'.$u_detail->photo) }}" alt="">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-12 col-lg-10">
                            <div class="name">
                                {{ $u_detail->name }}
                            </div>
                            <div class="date-time">
                                {{ \Carbon\Carbon::parse($u_detail->created_at)->format('d M, Y') }}
                            </div>

                            <div class="score">
                                @if($item->rating == 5)
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                @elseif($item->rating == 4.5)
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                @elseif($item->rating == 4)
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                @elseif($item->rating == 3.5)
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <i class="far fa-star"></i>
                                @elseif($item->rating == 3)
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                @elseif($item->rating == 2.5)
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                @elseif($item->rating == 2)
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                @elseif($item->rating == 1.5)
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                @elseif($item->rating == 1)
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <i class="far fa-star"></i>
                                @endif
                            </div>
                            <div class="comment">
                                <p>
                                    {!! clean($item->review) !!}
                                </p>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    @endif

                </div>


                <div class="gap"></div>
                <h2>{{ WRITE_A_REVIEW }}</h2>
                <div class="review-form">

                    @if($current_auth_user_id == 0)

                    <a href="{{ route('customer_login') }}" class="login-to-review">{{ LOGIN_TO_REVIEW }}</a>
                    @elseif($current_auth_user_id == $agent_detail->id)
                        <div class="text-danger">{{ OWN_PRODUCT_REVIEW_STOP }}</div>

                    @elseif($already_given == 1)
                        <div class="text-danger">{{ ALREADY_GIVEN_REVIEW_STOP }}</div>
                    @else
                    <form action="{{ route('customer_review') }}" method="post">
                        @csrf
                        <input type="hidden" name="listing_id" value="{{ $detail->id }}">
                        <div class="form-group">
                            <label for="">{{ YOUR_RATING }}</label>
                            <select name="rating" class="form-control">
                                <option value="1">{{ STAR_1 }}</option>
                                <option value="2">{{ STAR_2 }}</option>
                                <option value="3">{{ STAR_3 }}</option>
                                <option value="4">{{ STAR_4 }}</option>
                                <option value="5">{{ STAR_5 }}</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="">{{ YOUR_REVIEW }}</label>
                            <textarea name="review" class="form-control h-100" cols="30" rows="10"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">{{ SUBMIT }}</button>
                    </form>
                    @endif


                </div>


            </div>
        </div>
    </div>
</div>



@endsection
