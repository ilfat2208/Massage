@extends('front.app_page')

@section('content')

<div class="page-banner" >

    <div class="container">
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
                <li class="breadcrumb-item active">{{ ADD_LISTING }}</li>
            </ol>
        </nav>
    </div>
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
                <div id="cck1r_mainbody" class="cck-pos-mainbody seb_css3 vertical cck1r-deepest">
                    <div id="cck1r_agreement" class="cck_forms cck_site cck_freetext cck_agreement">
                        <div id="cck1r_label_agreement" class="cck_label cck_label_freetext">
                          <label for="agreement">Правила</label>
                        </div>
                        <div id="cck1r_form_agreement" class="cck_form cck_form_freetext">
                          <p>К размещению на сайте НЕ принимаются анкеты:</p>
                          <ul class="rules-list">
                            <li>девушек младше 18 лет</li>
                            <li>с заведомо ложной информацией</li>
                            <li>с фотографиями порнографического характера</li>
                          </ul>
                          <div class="rules-info">Несоблюдение этих правил может повлечь блокирование и удаление Вашей анкеты. Все анкеты перед размещением проходят модерацию. Чтобы анкета прошла модерацию и появилась на сайте, Вы должны внимательно заполнить все требуемые поля, указать правильный контактный телефон.&nbsp;После того как анкета пройдет проверку и появится на сайте,&nbsp;Вы сможете самостоятельно изменять данные в&nbsp;своей анкете.</div>
                        </div>
                    </div>

                    <div class="gap"></div>
                    @if($listing_error_message != '')

                    <span class="text-danger">{{ $listing_error_message }}</span>

                    @else
                    <form action="{{ route('customer_listing_add_store') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ LISTING_NAME }} <span class="star"> *</span></label>

                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="listing_name" class="form-control" value="{{ old('listing_name') }}">
                                </div>
                            </div>
                        </div>
                        <div class="about_me row ">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ PHONE_NUMBER }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="listing_phone" class="form-control" value="{{ old('listing_phone') }}">
                                    <div class="cck_desc ">
                                        <p>Вводите в формате +7(700) 000-00-00</p>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="age row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ LISTING_AGE }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="listing_age_id" class="form-control select2">
                                        <option value="" selected="selected">- Выбрать -</option>
                                        @foreach($listing_age as $row)
                                        <option value="{{ $row->id }}">{{ $row->listing_age_name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="cck_desc ">
                                        <p>Заявки девушек младше 18 лет не принимаются</p>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ HEIGHT }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="listing_height" class="form-control" value="{{ old('listing_height') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ WEIGHT }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" name="listing_weight" class="form-control" value="{{ old('listing_weight') }}">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ BREAST }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="listing_breast" class="form-control select2">
                                        <option value="" selected="selected">- Выбрать -</option>
                                        <option value="1">1</option>
                                        <option value="1,5">1,5</option>
                                        <option value="2">2</option>
                                        <option value="2,5">2,5</option>
                                        <option value="3">3</option>
                                        <option value="3,5">3,5</option>
                                        <option value="4">4</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ NATION }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="listing_nation" class="form-control select2">
                                        <option value="" selected="selected">- Выбрать -</option>
                                        <option value="азиатская">азиатская</option>
                                        <option value="европейская">европейская</option>
                                        <option value="экзотика">экзотика</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ EYES }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="listing_eyes" class="form-control select2">
                                        <option value="" selected="selected">- Выбрать -</option>
                                        <option value="карие">карие</option>
                                        <option value="черные">черные</option>
                                        <option value="зеленые">зеленые</option>
                                        <option value="голубые">голубые</option>
                                        <option value="серые">серые</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ HAIRS }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="listing_hairs" class="form-control select2">
                                        <option value="" selected="selected">- Выбрать -</option>
                                        <option value="брюнетка">брюнетка</option>
                                        <option value="блондинка">блондинка</option>
                                        <option value="шатенка">шатенка</option>
                                        <option value="рыжие">рыжие</option>
                                        <option value="мелированые">мелированые</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="about_me row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ LISTING_DESCRIPTION }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <textarea name="listing_description" class="form-control" cols="50" rows="10">{{ old('listing_description') }}</textarea>
                                    <div class="cck_desc ">
                                        <p>За какие услуги идет доплата, сколько стоит 1 контакт?</p>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="age row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ TYPE }} </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <fieldset id="listing_type" class="radios">
                                        <input type="radio" id="Girl" name="listing_type" value="Girl" checked="checked"  class="radio" size="1">
                                        <label for="Girl">{{ GIRL }}</label>
                                        <input type="radio" id="Massage" name="listing_type" value="Massage" class="radio" size="1">
                                        <label for="Massage">{{ MASSAGE }}</label>
                                    </fieldset>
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
                                <div class="form-group">
                                    <input type="text" name="outside_1_hour_price" class="form-control" value="{{ old('outside_1_hour_price') }}">
                                    <div class="cck_desc ">
                                        <p>Цена за 1 час в тенге.</p>
                                    </div>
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
                                <div class="form-group">
                                    <input type="text" name="outside_2_hours_price" class="form-control" value="{{ old('outside_2_hours_price') }}">
                                    <div class="cck_desc ">
                                        <p>Цена за 2 часа в тенге.</p>
                                    </div>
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
                                <div class="form-group">
                                    <input type="text" name="outside_night_price" class="form-control" value="{{ old('outside_night_price') }}">
                                    <div class="cck_desc ">
                                        <p>Цена за ночь в тенге.</p>
                                    </div>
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
                                <div class="form-group">
                                    <input type="text" name="appart_1_hour_price" class="form-control" value="{{ old('appart_1_hour_price') }}">
                                    <div class="cck_desc ">
                                        <p>Цена за 1 час в тенге.</p>
                                    </div>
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
                                <div class="form-group">
                                    <input type="text" name="appart_2_hours_price" class="form-control" value="{{ old('appart_2_hours_price') }}">
                                    <div class="cck_desc ">
                                        <p>Цена за 2 часа в тенге.</p>
                                    </div>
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
                                <div class="form-group">
                                    <input type="text" name="appart_night_price" class="form-control" value="{{ old('appart_night_price') }}">
                                    <div class="cck_desc ">
                                        <p>Цена за ночь в тенге.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ LOCATION }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <select name="listing_location_id" class="form-control select2">
                                        @foreach($listing_location as $row)
                                        <option value="{{ $row->id }}">{{ $row->listing_location_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">{{ ADDRESS }} <span class="star"> *</span></label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <textarea name="listing_address" class="form-control h-70" cols="30" rows="10">{{ old('listing_address') }}</textarea>
                                    <div class="cck_desc ">
                                        <p>Укажите ваш район например: мега, цум и т.д.</p>
                                    </div>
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
                                <div class="form-group">
                                    <div>
                                        <input type="file" name="listing_featured_photo">
                                    </div>
                                    <div class="cck_desc ">
                                        <p>Укажите ваш район например: мега, цум и т.д.</p>
                                    </div>
                                </div>
                            </div>
                        </div>




                        <h4 class="mt_30">{{ OPENING_HOUR }}</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ MONDAY }}</label>
                                    <input type="text" name="listing_oh_monday" class="form-control" value="{{ old('listing_oh_monday') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ TUESDAY }}</label>
                                    <input type="text" name="listing_oh_tuesday" class="form-control" value="{{ old('listing_oh_tuesday') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ WEDNESDAY }}</label>
                                    <input type="text" name="listing_oh_wednesday" class="form-control" value="{{ old('listing_oh_wednesday') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ THURSDAY }}</label>
                                    <input type="text" name="listing_oh_thursday" class="form-control" value="{{ old('listing_oh_thursday') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ FRIDAY }}</label>
                                    <input type="text" name="listing_oh_friday" class="form-control" value="{{ old('listing_oh_friday') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ SATURDAY }}</label>
                                    <input type="text" name="listing_oh_saturday" class="form-control" value="{{ old('listing_oh_saturday') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="">{{ SUNDAY }}</label>
                                    <input type="text" name="listing_oh_sunday" class="form-control" value="{{ old('listing_oh_sunday') }}">
                                </div>
                                <div class="cck_desc ">
                                    <p>пример: с 11:00 до 23:00 или только днем</p>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <h4 class="mt_30">{{ SOCIAL_MEDIA }}
                                        <div class="limit">(Allowed={{ $total_social_items }})</div>
                                    </h4>

                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="social_item">
                                    <div class="row social_for_count">
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <select name="social_icon[]" class="form-control">
                                                    <option value="Facebook">{{ FACEBOOK }}</option>
                                                    <option value="Twitter">{{ TWITTER }}</option>
                                                    <option value="LinkedIn">{{ LINKEDIN }}</option>
                                                    <option value="YouTube">{{ YOUTUBE }}</option>
                                                    <option value="Pinterest">{{ PINTEREST }}</option>
                                                    <option value="GooglePlus">{{ GOOGLE_PLUS }}</option>
                                                    <option value="Instagram">{{ INSTAGRAM }}</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input type="text" name="social_url[]" class="form-control" placeholder="{{ URL }}">
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <span class="btn btn-success add_social_more"><i class="fas fa-plus"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <h4 class="mt_30">{{ AMENITIES }}
                            <div class="limit">({{ ALLOWED_EQUAL }}{{ $total_amenities }})</div>
                        </h4>
                        <div class="row">
                            @php $i=0; @endphp
                            @foreach($amenity as $row)
                            @php $i++; @endphp
                            <div class="col-md-12">
                                <div class="form-check mb_10">
                                    <input class="form-check-input amenity_check" name="amenity[]" type="checkbox" value="{{ $row->id }}" id="amenities{{ $i }}">
                                    <label class="form-check-label" for="amenities{{ $i }}">
                                        {{ $row->amenity_name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <h4 class="mt_30">{{ DOPS }}
                            <div class="limit">({{ ALLOWED_EQUAL }}{{ $total_dops }})</div>
                        </h4>
                        <div class="row">
                            @php $i=0; @endphp
                            @foreach($dop as $row)
                            @php $i++; @endphp
                            <div class="col-md-12">
                                <div class="form-check mb_10">
                                    <input class="form-check-input dop_check" name="dop[]" type="checkbox" value="{{ $row->id }}" id="dops{{ $i }}">
                                    <label class="form-check-label" for="dops{{ $i }}">
                                        {{ $row->dop_name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <h4 class="mt_30">{{ MASSAGES }}
                            <div class="limit">({{ ALLOWED_EQUAL }}{{ $total_massages }})</div>
                        </h4>
                        <div class="row">
                            @php $i=0; @endphp
                            @foreach($massage as $row)
                            @php $i++; @endphp
                            <div class="col-md-12">
                                <div class="form-check mb_10">
                                    <input class="form-check-input massage_check" name="massage[]" type="checkbox" value="{{ $row->id }}" id="massages{{ $i }}">
                                    <label class="form-check-label" for="massages{{ $i }}">
                                        {{ $row->massage_name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <h4 class="mt_30">{{ STRIPTIZES }}
                            <div class="limit">({{ ALLOWED_EQUAL }}{{ $total_striptises }})</div>
                        </h4>
                        <div class="row">
                            @php $i=0; @endphp
                            @foreach($striptise as $row)
                            @php $i++; @endphp
                            <div class="col-md-12">
                                <div class="form-check mb_10">
                                    <input class="form-check-input strip_check" name="striptise[]" type="checkbox" value="{{ $row->id }}" id="striptises{{ $i }}">
                                    <label class="form-check-label" for="striptises{{ $i }}">
                                        {{ $row->striptise_name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <h4 class="mt_30">{{ BDSMS }}
                            <div class="limit">({{ ALLOWED_EQUAL }}{{ $total_bdsms }})</div>
                        </h4>
                        <div class="row">
                            @php $i=0; @endphp
                            @foreach($bdsm as $row)
                            @php $i++; @endphp
                            <div class="col-md-12">
                                <div class="form-check mb_10">
                                    <input class="form-check-input bdsm_check" name="bdsm[]" type="checkbox" value="{{ $row->id }}" id="bdsms{{ $i }}">
                                    <label class="form-check-label" for="bdsms{{ $i }}">
                                        {{ $row->bdsm_name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <h4 class="mt_30">{{ EXTRIMES }}
                            <div class="limit">({{ ALLOWED_EQUAL }}{{ $total_extrimes }})</div>
                        </h4>
                        <div class="row">
                            @php $i=0; @endphp
                            @foreach($extrime as $row)
                            @php $i++; @endphp
                            <div class="col-md-12">
                                <div class="form-check mb_10">
                                    <input class="form-check-input extrime_check" name="extrime[]" type="checkbox" value="{{ $row->id }}" id="extrimes{{ $i }}">
                                    <label class="form-check-label" for="extrimes{{ $i }}">
                                        {{ $row->extrime_name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <h4 class="mt_30">{{ PHOTOS }}
                            <div class="limit">({{ ALLOWED_EQUAL }}{{ $total_photos }})</div>
                        </h4>
                        <div class="photo_item">
                            <div class="row photo_for_count">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <input type="file" name="photo_list[]">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <span class="btn btn-success add_photo_more"><i class="fas fa-plus"></i></span>
                                </div>
                            </div>
                        </div>


                        @if($allow_featured == 'Yes')
                        <h4 class="mt_30">{{ QUESTION_FEATURED }}</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <select name="is_featured" class="form-control">
                                        <option value="Yes">{{ YES }}</option>
                                        <option value="No">{{ NO }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($allow_vip == 'Yes')
                        <h4 class="mt_30">{{ QUESTION_VIP }}</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <select name="is_vip" class="form-control">
                                        <option value="Yes">{{ YES }}</option>
                                        <option value="No">{{ NO }}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">{{ SUBMIT }}</button>
                            </div>
                        </div>
                    </form>

                    @endif
                </div>


			</div>
		</div>
	</div>
</div>


<div class="d_n">
	<div id="add_social">
		<div class="delete_social">
			<div class="row social_for_count">
				<div class="col-md-5">
					<div class="form-group">
						<select name="social_icon[]" class="form-control">
							<option value="Facebook">{{ FACEBOOK }}</option>
							<option value="Twitter">{{ TWITTER }}</option>
							<option value="LinkedIn">{{ LINKEDIN }}</option>
							<option value="YouTube">{{ YOUTUBE }}</option>
							<option value="Pinterest">{{ PINTEREST }}</option>
							<option value="GooglePlus">{{ GOOGLE_PLUS }}</option>
							<option value="Instagram">{{ INSTAGRAM }}</option>
						</select>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<input type="text" name="social_url[]" class="form-control" placeholder="{{ URL }}">
					</div>
				</div>
				<div class="col-md-1">
					<span class="btn btn-danger remove_social_more"><i class="fas fa-minus"></i></span>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="d_n">
	<div id="add_photo">
		<div class="delete_photo">
			<div class="row photo_for_count">
				<div class="col-md-5">
					<div class="form-group">
						<input type="file" name="photo_list[]">
					</div>
				</div>
				<div class="col-md-1">
					<span class="btn btn-danger remove_photo_more"><i class="fas fa-minus"></i></span>
				</div>
			</div>
		</div>
	</div>
</div>






<script>
function countElements(class_name) {
    var numItems = $('.'+class_name).length
    return numItems;
}

// Social Item Check
$(document).on("click",".add_social_more",function() {
	if(countElements('social_for_count') > {{ $total_social_items }}) {
		toastr.error('{{ MAX_ALLOWED_SOCIAL_ITEMS_FOR_YOU }} {{ $total_social_items }}')
	} else {
		var add_social = $("#add_social").html();
  		$(this).closest(".social_item").append(add_social);
	}
});
$(document).on("click",".remove_social_more",function(event){
	$(this).closest(".delete_social").remove();
});


// Photo Check
$(document).on("click",".add_photo_more",function() {
	if(countElements('photo_for_count') > {{ $total_photos }}) {
		toastr.error('{{ MAX_ALLOWED_PHOTOS_FOR_YOU }} {{ $total_photos }}')
	} else {
		var add_photo = $("#add_photo").html();
  		$(this).closest(".photo_item").append(add_photo);
	}
});
$(document).on("click",".remove_photo_more",function(event){
	$(this).closest(".delete_photo").remove();
});


// Amenities
$('.amenity_check').on('click',function() {
  	if(this.checked) {
    	var total = $("input[name='amenity[]']:checked").length;
    	if(total > {{ $total_amenities }})
    	{
    		$(this).prop("checked", false);
    		toastr.error('{{ MAX_ALLOWED_AMENITIES_FOR_YOU }} {{ $total_amenities }}')
    	}
  	}
});

// Dop uslugi
$('.dop_check').on('click',function() {
  	if(this.checked) {
    	var total = $("input[name='dop[]']:checked").length;
    	if(total > {{ $total_dops }})
    	{
    		$(this).prop("checked", false);
    		toastr.error('{{ MAX_ALLOWED_DOPS_FOR_YOU }} {{ $total_dops }}')
    	}
  	}
});

// Massage uslugi
$('.massage_check').on('click',function() {
  	if(this.checked) {
    	var total = $("input[name='massage[]']:checked").length;
    	if(total > {{ $total_massages }})
    	{
    		$(this).prop("checked", false);
    		toastr.error('{{ MAX_ALLOWED_MASSAGES_FOR_YOU }} {{ $total_massages }}')
    	}
  	}
});


// Striptise uslugi
$('.strip_check').on('click',function() {
  	if(this.checked) {
    	var total = $("input[name='strip[]']:checked").length;
    	if(total > {{ $total_striptises }})
    	{
    		$(this).prop("checked", false);
    		toastr.error('{{ MAX_ALLOWED_STRIPTISES_FOR_YOU }} {{ $total_striptises }}')
    	}
  	}
});

// BDSM uslugi
$('.bdsm_check').on('click',function() {
  	if(this.checked) {
    	var total = $("input[name='bdsm[]']:checked").length;
    	if(total > {{ $total_bdsms }})
    	{
    		$(this).prop("checked", false);
    		toastr.error('{{ MAX_ALLOWED_BDSMS_FOR_YOU }} {{ $total_bdsms }}')
    	}
  	}
});


// EXTRIME uslugi
$('.extrime_check').on('click',function() {
  	if(this.checked) {
    	var total = $("input[name='extrime[]']:checked").length;
    	if(total > {{ $total_extrimes }})
    	{
    		$(this).prop("checked", false);
    		toastr.error('{{ MAX_ALLOWED_EXTRIMES_FOR_YOU }} {{ $total_extrimes }}')
    	}
  	}
});



</script>

@endsection
