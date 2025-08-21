@extends('front.app_page')

@section('content')

<div class="page-banner" >
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ HOME }}</a></li>
            <li class="breadcrumb-item active">{{ $listing_page_data->name }}</li>
        </ol>
    </nav>
</div>

<div class="">
    <div class="container">
        <div class="row listing pt_0 pb_0">
            <div class="col-lg-3 col-md-6 col-sm-12">
                <form id="searchFormId">
                    <div class="listing-filter">
                        <div class="lf-heading">
                            {{ FILTERS }}
                        </div>
                        <div class="lf-widget">
                            <input type="text" id="text" name="text" class="form-control " placeholder="{{ FIND_ANYTHING }}" value="{{ request()->has('text') ? request()->get('text') : '' }}">
                        </div>
                        <div class="lf-widget">
                            <h2>{{ TYPE }}</h2>
                            <select name="listing_type" class="form-control select2" id="listing_type">
								<option value="" >{{ ALL }}</option>
                                @if (request()->has('listing_type'))
                                    <option {{ request()->get('listing_type') ==  'Girl' ? 'selected' : ''  }}  value="Girl" >{{ GIRL }}</option>
								    <option {{ request()->get('listing_type') ==  'Massage' ? 'selected' : ''  }} value="Body" >{{ MASSAGE }}</option>
                                @else
                                <option value="Girl">{{ GIRL }}</option>
						        <option value="Massage">{{ MASSAGE }}</option>
                                @endif
							</select>
                        </div>
                        @php
                            $sort_cat = [];
                            if(request()->has('age')){
                                foreach(request()->get('age') as $cat){
                                    array_push($sort_cat,(int)$cat);
                                }
                            }
                        @endphp
                        <div class="lf-widget">
                            <h2>{{ AGES }}</h2>
                            @php $ii=0; @endphp

                            <select name="age[]" class="form-control select2" id="listing_age">
								<option value="" >{{ ALL }}</option>
								@foreach($listing_ages as $row)
									<option value="{{ $row->id }}">{{ $row->listing_age_name }}</option>
								@endforeach
							</select>
                        </div>
                        @php
                            $sort_aminity = [];
                            if(request()->has('amenity')){
                                foreach(request()->get('amenity') as $cat){
                                    array_push($sort_aminity,(int)$cat);
                                }
                            }
                        @endphp
                        <div class="lf-widget">
                            <h2>{{ AMENITIES }}</h2>
                            @foreach($amenities as $index => $row)
                                <div class="form-check">
                                    <input {{ in_array($row->id ,$sort_aminity) ? 'checked' : '' }} name="amenity[]" class="form-check-input" type="checkbox" value="{{ $row->id }}" id="amn{{ $index }}" >
                                    <label class="form-check-label" for="amn{{ $index }}">
                                        {{ $row->amenity_name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @php
                        $sort_dop = [];
                            if(request()->has('dop')){
                                foreach(request()->get('dop') as $cat){
                                    array_push($sort_dop,(int)$cat);
                                }
                            }
                        @endphp
                        <div class="lf-widget">
                            <h2>{{ DOP }}</h2>
                            @foreach($dops as $index => $row)
                                <div class="form-check">
                                    <input {{ in_array($row->id ,$sort_dop) ? 'checked' : '' }} name="dop[]" class="form-check-input" type="checkbox" value="{{ $row->id }}" id="do{{ $index }}" >
                                    <label class="form-check-label" for="do{{ $index }}">
                                        {{ $row->dop_name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @php
                        $sort_massage = [];
                            if(request()->has('massage')){
                                foreach(request()->get('massage') as $cat){
                                    array_push($sort_massage,(int)$cat);
                                }
                            }
                        @endphp
                        <div class="lf-widget">
                            <h2>{{ MASSAGES }}</h2>
                            @foreach($massages as $index => $row)
                                <div class="form-check">
                                    <input {{ in_array($row->id ,$sort_massage) ? 'checked' : '' }} name="massage[]" class="form-check-input" type="checkbox" value="{{ $row->id }}" id="mas{{ $index }}" >
                                    <label class="form-check-label" for="mas{{ $index }}">
                                        {{ $row->massage_name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @php
                            $sort_loc = [];
                            if(request()->has('location')){
                                foreach(request()->get('location') as $cat){
                                    array_push($sort_loc,(int)$cat);
                                }
                            }
                        @endphp
                        <div class="lf-widget">
                            <h2>{{ LOCATIONS }}</h2>
                            @foreach($listing_locations as $index => $row)
                                <div class="form-check">
                                    <input {{ in_array($row->id ,$sort_loc) ? 'checked' : '' }} name="location[]" class="form-check-input" type="checkbox" value="{{ $row->id }}" id="loc{{ $index }}">
                                    <label class="form-check-label" for="loc{{ $index }}">
                                        {{ $row->listing_location_name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>


                        <div class="form-group">
                            <input type="submit" class="form-control filter-button" value="{{ FILTER }}">
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-9 col-md-6 col-sm-12">
                <div class="right-area">
                    <div class="row d-none" id="loader-area">
                        <div class="col-12 text-center mt-5">
                            <div>
                                <img src="{{ asset('loader.gif') }}" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="row" id="content-area">
                        <div class="col-12 text-center mt-5">
                            <div>
                                <img src="{{ asset('loader.gif') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let loaderHtml = $("#loader-area").html();
    (function($) {
        "use strict";
        $(document).ready(function () {
            loadListingUsingAjax();
            $("#searchFormId").on('submit', function(e){
                e.preventDefault();
                submitSearchForm()
            })
            $("#listing_type").on('change', function(){
                submitSearchForm()
            })
            $("#listing_age").on('change', function(){
                submitSearchForm()
            })
            $(".form-check-input").on('click', function(){
                submitSearchForm()
            })
            $("#text").on('keyup', function(e){
                if(e.target.keyCode === '13'){
                    submitSearchForm()
                }
            })
        });
    })(jQuery);

    function loadListingUsingAjax(){
        submitSearchForm()
    }

    function submitSearchForm(){
        $('#content-area').html(loaderHtml);

        $.ajax({
            type: 'get',
            data: $('#searchFormId').serialize(),
            url: "{{ route('search-front_listing_result') }}",
            success: function (response) {
                $('#content-area').html(response);
            },
            error: function(err) {}
        });
    }

    function loadAjaxListing(url){
        $('#content-area').html(loaderHtml);
        $.ajax({
            type: 'get',
            url: url,
            success: function (response) {
                $('#content-area').html(response);
            },
            error: function(err) {}
        });
    }
</script>
@endsection
