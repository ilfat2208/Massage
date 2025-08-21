<div class="col-lg-3 col-md-12 col-sm-12"  >

    <span  id="sidebarCollapse" class="mobile_sidebar-btn glipf-sidebar-menu ">
    </span>


    <!-- Sidebar -->
    <nav id="sidebar">

        <div class="container">
            <div class="row">
                <div class="col-12">
                    @if(Auth::user())
                    @include('front.customer_sidebar')
                    @else

                    <ul class="list-unstyled components">
                        <li class="active">

                            <a href="#homeSubmenu" data-toggle="collapse" aria-expanded="false" class="btn__left-menu dropdown-toggle">Вход</a>
                            <ul class="collapse list-unstyled show" id="homeSubmenu">
                                @php
                                    $g_setting = \App\Models\GeneralSetting::where('id',1)->first();
                                @endphp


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


                            </ul>

                        </li>

                        <li>
                            <a href="#reviewSubmenu" data-toggle="collapse" aria-expanded="false" class="btn__left-menu dropdown-toggle">Отзывы</a>
                            <ul class="collapse list-unstyled  show" id="reviewSubmenu">

                                @foreach($reviews as $row)
                                @php
                                    $count=0;
                                    $total_number = 0;
                                    $overall_rating = 0;

                                @endphp
                                @php
                                    $count++;
                                    $total_number = $total_number + $row->rating;
                                @endphp
                                @foreach($row->rListing as $list)
                                <li>

                                    <h4>
                                      <a href="{{ route('front_listing_detail',$list->listing_slug) }}">{{ $list->listing_name }}</a>
                                    </h4>
                                    <div class="comment rounded ">
                                      <div>{{ $row->review }} </div>
                                    </div>
                                    <span class="comment-separator">&nbsp;</span>
                                </li>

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
                                @endforeach
                                @endforeach
                            </ul>
                        </li>
                    </ul>
                    @endif

                </div>
            </div>
         </div>

    </nav>


</div>
