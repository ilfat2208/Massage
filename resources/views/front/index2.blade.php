@extends('front.app_page')

@section('content')

<div class="search-section" >

	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<h1>{{ $page_home_items->search_heading }}</h1>
				<p>
					{{ $page_home_items->search_text }}
				</p>
				<div class="box">
					<form action="{{ url('search-listing') }}" method="POST">
                        @csrf
						<div class="input-group input-box mb-3">
							<input type="text" class="form-control" placeholder="{{ FIND_ANYTHING }}" name="text">
							<select name="location[]" class="form-control select2">
								<option value="">{{ SELECT_LOCATION }}</option>
								@foreach($listing_locations as $row)
									<option value="{{ $row->id }}">{{ $row->listing_location_name }}</option>
								@endforeach
							</select>
							<select name="brand[]" class="form-control select2">
								<option value="">{{ SELECT_AGE }}</option>
								@foreach($listing_ages as $row)
									<option value="{{ $row->id }}">{{ $row->listing_age_name }}</option>
								@endforeach
							</select>
							<select name="listing_type" class="form-control select2">
								<option value="">{{ SELECT_TYPE }}</option>
								<option value="Girl">{{ GIRL }}</option>
								<option value="Massage">{{ MASSAGE }}</option>
							</select>
							<div class="input-group-append">
								<button type="submit"><i class="fa fa-search"></i> {{ SEARCH }}</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>

@if($page_home_items->listing_status == 'Show')
<div class="listing">
	<div class="container">

		<div class="row">
            <div class="col-lg-3 col-md-12 col-sm-12" id="body-row" >

                <span class="mobile_sidebar-btn glipf-sidebar-menu openbtn" href="javascript:void(0)"  onclick="openNav()"></span>

                <div id="mySidebar" class="sidebar">
                    <span href="javascript:void(0)" class="mobile_sidebar-btn closebtn" onclick="closeNav()">×</span>
                     <div class="container">
                        <div class="row">
                            <div class="col-12">
                                @php
                                    $g_setting = \App\Models\GeneralSetting::where('id',1)->first();
                                @endphp
                                <h5>ВХОД</h5>
                                <form action="{{ route('customer_login_store') }}" method="post">
                                    @csrf
                                    <div class="form-group">
                                        <label for="">{{ EMAIL_ADDRESS }}</label>
                                        <input type="email" class="form-control" name="email">
                                    </div>
                                    <div class="form-group">
                                        <label for="">{{ PASSWORD }}</label>
                                        <input type="password" class="form-control" name="password">
                                    </div>
                                    @if($g_setting->google_recaptcha_status == 'Show')
                                    <div class="form-group">
                                        <div class="g-recaptcha" data-sitekey="{{ $g_setting->google_recaptcha_site_key }}"></div>
                                    </div>
                                    @endif
                                    <button type="submit" class="btn btn-primary">{{ LOGIN }}</button>
                                    <a href="{{ route('customer_forget_password') }}" class="link">{{ FORGET_PASSWORD }}</a>
                                    <div class="new-user">
                                        {{ QUESTION_NEW_USER }} <a href="{{ route('customer_registration') }}" class="link">{{ REGISTER_NOW }}</a>
                                    </div>
                                </form>
                                <div class="moduletable">
                                    <div class="lift-side_title">Выбор девушек</div>
                                    <ul class="nav menu filter">
                                      <li class="item-602">
                                        <a href="/expensive">Дорогие</a>
                                      </li>
                                      <li class="item-558 current active">
                                        <a href="/cheap">От 3000 сом</a>
                                      </li>
                                      <li class="item-607">
                                        <a href="/cheapest">По 2000 сом</a>
                                      </li>
                                      <li class="item-608">
                                        <a href="/lowprice">Дешевые</a>
                                      </li>
                                      <li class="item-557">
                                        <a href="/teen">Самые молоденькие</a>
                                      </li>
                                      <li class="item-603">
                                        <a href="/mature">Дамы 35+</a>
                                      </li>
                                      <li class="item-559">
                                        <a href="/bbw">Полненькие</a>
                                      </li>
                                      <li class="item-560">
                                        <a href="/big-tits">С большой грудью</a>
                                      </li>
                                      <li class="item-555">
                                        <a href="/evropa">Европейки</a>
                                      </li>
                                      <li class="item-575">
                                        <a href="/real-photo">С проверенными фото</a>
                                      </li>
                                      <li class="item-606">
                                        <a href="/escort">Выезд</a>
                                      </li>
                                      <li class="item-578">
                                        <a href="/anal">Анал</a>
                                      </li>
                                      <li class="item-621">
                                        <a href="/masseuses">Массажистки</a>
                                      </li>
                                    </ul>
                                  </div>
                                  <div class="moduletable moboff">
                                    <div class="lift-side_title">Отзывы</div>
                                    <ul class="jcomments-latest moboff">
                                      <li>
                                        <h4>
                                          <a href="/topvip/16585-alina-indi16585">*Aijanа* Малышка *</a>
                                        </h4>
                                        <div class="comment rounded ">
                                          <div> Пришол к ним встретила девушка с другими параметрами по крупнеий что указана в анкете та ведать в ... </div>
                                        </div>
                                        <span class="comment-separator">&nbsp;</span>
                                      </li>
                                      <li>
                                        <h4>
                                          <a href="/topvip/16077-alina16077">Сара ✨</a>
                                        </h4>
                                        <div class="comment rounded ">
                                          <div> бомба честно говоря стонет сексуально с каждым входом узко как у дественицы !кайфонул по полной </div>
                                        </div>
                                        <span class="comment-separator">&nbsp;</span>
                                      </li>
                                      <li>
                                        <h4>
                                          <a href="/special/14509-kok-dzhar-vip-bodi14509">КОК ДЖАР 10 МАСТЕРОВ</a>
                                        </h4>
                                        <div class="comment rounded ">
                                          <div> ждем вас❤️ </div>
                                        </div>
                                        <span class="comment-separator">&nbsp;</span>
                                      </li>
                                      <li>
                                        <h4>
                                          <a href="/special/16739-ajya-novenkaya16739">Твоя Айя)</a>
                                        </h4>
                                        <div class="comment rounded ">
                                          <div> Инфляция ..... </div>
                                        </div>
                                        <span class="comment-separator">&nbsp;</span>
                                      </li>
                                      <li>
                                        <h4>
                                          <a href="/special/16835-bodi-s-prodolzheniem16835">Боди с продолжением ❤️</a>
                                        </h4>
                                        <div class="comment rounded ">
                                          <div> Спасииибо ❤️ </div>
                                        </div>
                                      </li>
                                    </ul>
                                  </div>
                            </div>
                        </div>
                     </div>
                </div>


            </div>
            <div class="col-lg-9 col-md-12 col-sm-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="heading">
                            <h2>{{ $page_home_items->listing_heading }}</h2>
                            <h3>{{ $page_home_items->listing_subheading }}</h3>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @php
                    $arr_max = array();
                    for($j=0;$j<$page_home_items->listing_total;$j++) {
                        $arr_max[] = 3*$j+1;
                    }
                    @endphp
                    @php $i=0; @endphp
                    @foreach($listings as $row)
                    @php $i++; @endphp
                    @if($i>$page_home_items->listing_total)
                        @break;
                    @endif
                    @if($i%3==0)
                        @php $fade_val = 'fadeInRight' @endphp
                    @elseif(in_array($i,$arr_max))
                        @php $fade_val = 'fadeInLeft' @endphp
                    @else
                        @php $fade_val = 'fadeInUp' @endphp
                    @endif

                    <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                        <div class="listing-item effect-item">

                            <div class="photo image-effect">
                                <div class="vip-special"></div>
                                <div class="vip"></div>
                                <div class="item-photos">
                                    @php
                                    $listing_photos = \App\Models\ListingPhoto::where('listing_id', $row->id)->limit('3')->get();
                                    @endphp
                                    <div class="js-bigImg" itemprop="image">
                                        <a class="js-bigImg" itemprop="image" href="{{ route('front_listing_detail',$row->listing_slug) }}">
                                            <img class="big-photo" src="{{ asset('uploads/listing_featured_photos/'.$row->listing_featured_photo) }}"  alt="{{ $row->listing_name }}" class="img-fluid img-product">
                                        </a>
                                    </div>
                                    <ul class="thumbs">
                                    @foreach($listing_photos as $lphoto)
                                    <li  class=""><img  src="{{ asset('images/camera.png') }}" data-src="{{ asset('uploads/listing_photos/'.$lphoto->photo) }}" alt="{{ $row->listing_name }}" style=" width:17px; height:24px;" ></li>
                                    @endforeach

                                    </ul>
                                </div>

                                <div class="brand">
                                    <a href="{{ route('front_listing_age_detail',$row->rListingAge->listing_age_slug) }}">{{ $row->rListingAge->listing_age_name }} лет</a>
                                </div>
                                <div class="wishlist">
                                    <a href="{{ route('front_add_wishlist',$row->id) }}"><i class="fas fa-heart"></i></a>
                                </div>


                                <div class="featured-text">{{ FEATURED }}</div>
                            </div>
                            <div class="text">

                                <div class="type-price">
                                    <div class="type">
                                        <h3><a href="{{ route('front_listing_detail',$row->listing_slug) }}">{{ $row->listing_name }}</a></h3>

                                    </div>

                                </div>
                                <div class="item-desc">
                                    <ul class="item-desc_list">
                                        <li itemprop="height" itemscope="" itemtype="http://schema.org/QuantitativeValue">Рост:<span itemprop="value">165</span> <span>см</span><meta itemprop="unitCode" content="CMT"></li>
                                        <li itemprop="weight" itemscope="" itemtype="http://schema.org/QuantitativeValue">Вес:<span itemprop="value">50</span><span>кг<meta itemprop="unitCode" content="KGM"></span></li>
                                        <li>Грудь:<span>2,5</span></li>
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
                                                <td class="td_2"><span itemprop="price">{{ number_format($row->listing_price) }} </span> <span>₸</span></td>
                                                <td class="td_2"><span itemprop="price">3500</span> <span itemprop="priceCurrency" content="KGS">сом</span></td>
                                            </tr>
                                            <tr>
                                                <td class="td_1 title">2 часа:</td>
                                                <td class="td_2">-</td>
                                                <td class="td_2">6000 сом</td>
                                            </tr>
                                            <tr>
                                                <td class="td_1 title">Ночь:</td>
                                                <td class="td_2">20000 сом</td>
                                                <td class="td_2">-</td>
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
                </div>
                <div class="row">
                    <div class="col-md-12">
                        {{ $listings->links() }}
                    </div>
                </div>
            </div>


		</div>
	</div>
</div>
@endif



@if($adv_home_data->above_featured_listing_status == 'Show')
<div class="ad-section">
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-sm-12 ">
				<div class="inner">
					@if($adv_home_data->above_featured_listing_1_url == '')
						<img src="{{ asset('uploads/advertisements/'.$adv_home_data->above_featured_listing_1) }}" alt="">
					@else
						<a href="{{ $adv_home_data->above_featured_listing_1_url }}" target="_blank"><img src="{{ asset('uploads/advertisements/'.$adv_home_data->above_featured_listing_1) }}" alt=""></a>
					@endif
				</div>
			</div>
			<div class="col-md-6 col-sm-12 ">
				<div class="inner">
					@if($adv_home_data->above_featured_listing_2_url == '')
						<img src="{{ asset('uploads/advertisements/'.$adv_home_data->above_featured_listing_2) }}" alt="">
					@else
						<a href="{{ $adv_home_data->above_featured_listing_2_url }}" target="_blank"><img src="{{ asset('uploads/advertisements/'.$adv_home_data->above_featured_listing_2) }}" alt=""></a>
					@endif
				</div>
			</div>
		</div>
	</div>
</div>
@endif


@if($page_home_items->video_status == 'Show')
<div class="home-video" style="background-image: url({{ asset('uploads/site_photos/'.$page_home_items->video_background) }})">
    <div class="bg"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h2>{{ $page_home_items->video_heading }}</h2>
                <p>
					{!! clean(nl2br($page_home_items->video_text)) !!}
                </p>
                <div class="video-section">
                    <a class="video-button" href="http://www.youtube.com/watch?v={{ $page_home_items->video_youtube_id }}"><i class="far fa-play-circle"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif



@if($adv_home_data->above_location_status == 'Show')
<div class="ad-section">
	<div class="container">
		<div class="row">
			<div class="col-md-6 col-sm-12 ">
				<div class="inner">
					@if($adv_home_data->above_location_1_url == '')
						<img src="{{ asset('uploads/advertisements/'.$adv_home_data->above_location_1) }}" alt="">
					@else
						<a href="{{ $adv_home_data->above_location_1_url }}" target="_blank"><img src="{{ asset('uploads/advertisements/'.$adv_home_data->above_location_1) }}" alt=""></a>
					@endif
				</div>
			</div>
			<div class="col-md-6 col-sm-12 ">
				<div class="inner">
					@if($adv_home_data->above_location_2_url == '')
						<img src="{{ asset('uploads/advertisements/'.$adv_home_data->above_location_2) }}" alt="">
					@else
						<a href="{{ $adv_home_data->above_location_2_url }}" target="_blank"><img src="{{ asset('uploads/advertisements/'.$adv_home_data->above_location_2) }}" alt=""></a>
					@endif
				</div>
			</div>
		</div>
	</div>
</div>
@endif

@endsection



